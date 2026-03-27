<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PhotoAnalysisService
{
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.api_key') ?? '';
    }

    /**
     * Analyze a batch of estate photos using Claude Vision.
     *
     * @param array $photos Array of photo objects with 'id', 'url', 'name', 'order'
     * @return array<string, array{score: int, issues: string[], suggestion: string}>
     */
    public function analyzePhotos(array $photos): array
    {
        if (empty($this->apiKey)) {
            Log::warning('PhotoAnalysisService: ANTHROPIC_API_KEY not configured');
            return [];
        }

        $results = [];

        foreach ($photos as $photo) {
            try {
                $result = $this->analyzeSinglePhoto($photo);
                $results[$photo['id']] = $result;
            } catch (\Exception $e) {
                Log::error('Photo analysis failed for ' . $photo['id'] . ': ' . $e->getMessage());
                $results[$photo['id']] = [
                    'score' => 0,
                    'issues' => [],
                    'suggestion' => 'Az elemzés nem sikerült.',
                    'error' => true,
                ];
            }
        }

        return $results;
    }

    /**
     * Analyze a single photo.
     */
    private function analyzeSinglePhoto(array $photo): array
    {
        $imageUrl = $this->resolvePhotoUrl($photo['url']);
        $isCover = ($photo['order'] ?? 0) === 0;

        $imageData = $this->fetchImageAsBase64($imageUrl);
        if (!$imageData) {
            return [
                'score' => 0,
                'issues' => ['A kép nem elérhető.'],
                'suggestion' => 'A kép nem tölthető be az elemzéshez.',
                'error' => true,
            ];
        }

        $coverContext = $isCover
            ? 'Ez a BORÍTÓKÉP, ami az első benyomást kelti a hirdetésben. Különösen fontos, hogy ez legyen a legjobb minőségű, leglátványosabb kép.'
            : '';

        $prompt = <<<PROMPT
Te egy ingatlan fotó minőségi elemző AI vagy. Elemezd ezt az ingatlan hirdetési képet és értékeld az alábbi szempontok szerint.

{$coverContext}

Szempontok:
1. **Világítás**: Megfelelő-e a fényviszony? Túl sötét, túl világos, vagy természetes?
2. **Kompozíció**: Jó szögből van fotózva? Látszik-e a tér mérete?
3. **Tisztaság/rend**: Rendezett-e a kép? Van-e zavaró rendetlenség, személyes tárgy?
4. **Élesség**: Éles-e a kép, vagy homályos/bemozdult?
5. **Relevancia**: Ingatlan hirdetéshez releváns-e a kép?
6. **Összbenyomás**: Vonzóvá teszi-e az ingatlant egy potenciális vevő/bérlő számára?

Válaszolj KIZÁRÓLAG az alábbi JSON formátumban, semmi mást ne írj:
{
  "score": <1-5 közötti egész szám, ahol 5 a legjobb>,
  "issues": [<problémák listája rövid magyar nyelvű mondatokban, üres tömb ha nincs probléma>],
  "suggestion": "<egy rövid, segítőkész magyar nyelvű javaslat a kép javítására, vagy dicséret ha jó>"
}
PROMPT;

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
        ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
            'model' => 'claude-haiku-4-5-20251001',
            'max_tokens' => 512,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'image',
                            'source' => [
                                'type' => 'base64',
                                'media_type' => $imageData['media_type'],
                                'data' => $imageData['data'],
                            ],
                        ],
                        [
                            'type' => 'text',
                            'text' => $prompt,
                        ],
                    ],
                ],
            ],
        ]);

        if (!$response->successful()) {
            Log::error('Anthropic API error: ' . $response->status() . ' - ' . $response->body());
            throw new \RuntimeException('Anthropic API request failed: ' . $response->status());
        }

        $body = $response->json();
        $text = $body['content'][0]['text'] ?? '';

        // Extract JSON from response
        $jsonMatch = [];
        if (preg_match('/\{[\s\S]*\}/', $text, $jsonMatch)) {
            $parsed = json_decode($jsonMatch[0], true);
            if ($parsed && isset($parsed['score'])) {
                return [
                    'score' => max(1, min(5, (int) $parsed['score'])),
                    'issues' => $parsed['issues'] ?? [],
                    'suggestion' => $parsed['suggestion'] ?? '',
                ];
            }
        }

        Log::warning('PhotoAnalysisService: Could not parse response: ' . $text);
        return [
            'score' => 0,
            'issues' => [],
            'suggestion' => 'Az elemzés eredménye nem értelmezhető.',
            'error' => true,
        ];
    }

    /**
     * Resolve photo URL to a full URL.
     */
    private function resolvePhotoUrl(string $url): string
    {
        if (str_starts_with($url, 'http')) {
            return $url;
        }

        // Local storage path - construct full URL
        $storageUrl = config('app.url') . $url;
        return $storageUrl;
    }

    /**
     * Fetch image and convert to base64.
     */
    private function fetchImageAsBase64(string $url): ?array
    {
        try {
            // If it's a local storage path, read directly from disk
            if (str_contains($url, '/storage/')) {
                $relativePath = preg_replace('#.*/storage/#', '', $url);
                $disk = Storage::disk('public');
                if ($disk->exists($relativePath)) {
                    $content = $disk->get($relativePath);
                    $mimeType = $disk->mimeType($relativePath) ?: 'image/jpeg';
                    return [
                        'data' => base64_encode($content),
                        'media_type' => $mimeType,
                    ];
                }
            }

            // Fetch from URL (DO Spaces, S3, etc.)
            $response = Http::timeout(15)->get($url);
            if (!$response->successful()) {
                return null;
            }

            $contentType = $response->header('Content-Type') ?: 'image/jpeg';

            return [
                'data' => base64_encode($response->body()),
                'media_type' => $contentType,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch image: ' . $url . ' - ' . $e->getMessage());
            return null;
        }
    }
}
