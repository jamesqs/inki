<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContentSanitizerService
{
    protected ?string $openaiApiKey;

    public function __construct()
    {
        $this->openaiApiKey = config('services.openai.api_key');
    }

    /**
     * Sanitize text content to remove contact information
     *
     * @param string $text The text to sanitize
     * @return array{
     *     success: bool,
     *     had_contact_info: bool,
     *     removed_items: array<string>,
     *     cleaned_text: string,
     *     original_text: string
     * }
     */
    public function sanitize(string $text): array
    {
        $result = [
            'success' => true,
            'had_contact_info' => false,
            'removed_items' => [],
            'cleaned_text' => $text,
            'original_text' => $text,
        ];

        // Skip very short texts
        if (strlen(trim($text)) < 10) {
            return $result;
        }

        // If API key is not configured, fall back to regex-based sanitization
        if (empty($this->openaiApiKey)) {
            Log::warning('OpenAI API key not configured, using regex fallback');
            return $this->sanitizeWithRegex($text);
        }

        try {
            $aiResult = $this->sanitizeWithAI($text);
            return $aiResult;
        } catch (\Exception $e) {
            Log::error('AI sanitization failed, falling back to regex', [
                'error' => $e->getMessage()
            ]);
            return $this->sanitizeWithRegex($text);
        }
    }

    /**
     * Sanitize using OpenAI API
     */
    protected function sanitizeWithAI(string $text): array
    {
        $systemPrompt = <<<PROMPT
Te egy magyar ingatlan hirdetési platform tartalommoderátora vagy.
A feladatod, hogy megtaláld és eltávolítsd az összes kapcsolattartási információt a hirdetés szövegéből.

KERESENDŐ ELEMEK:
- Telefonszámok (bármilyen formátumban: +36, 06, 30, 20, 70, kötőjellel, szóközzel, zárójelben stb.)
- Email címek
- Weboldal URL-ek (http, https, www)
- Közösségi média profilok/linkek (Facebook, Instagram, stb.)
- Messenger, WhatsApp, Viber azonosítók
- Bármilyen más közvetlen elérhetőség

SZABÁLYOK:
1. Ha találsz ilyen elemet, távolítsd el úgy, hogy a mondat értelmes maradjon
2. Ha egy egész mondat csak elérhetőségről szól, töröld az egész mondatot
3. Ne változtass a szöveg többi részén
4. Őrizd meg az eredeti formázást (sortörések, bekezdések)
5. Ha nem találsz semmi eltávolítandót, add vissza az eredeti szöveget változatlanul

VÁLASZ FORMÁTUM (szigorúan JSON):
{
  "had_contact_info": true/false,
  "removed_items": ["eltávolított elem 1", "eltávolított elem 2"],
  "cleaned_text": "a megtisztított szöveg"
}

FONTOS: Csak érvényes JSON-t adj vissza, semmi mást!
PROMPT;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->openaiApiKey,
            'Content-Type' => 'application/json',
        ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
                [
                    'role' => 'user',
                    'content' => "Ellenőrizd és tisztítsd meg az alábbi hirdetés szöveget:\n\n" . $text,
                ],
            ],
            'temperature' => 0.1,
            'max_tokens' => 4000,
            'response_format' => ['type' => 'json_object'],
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API error: ' . $response->body());
        }

        $data = $response->json();
        $content = $data['choices'][0]['message']['content'] ?? null;

        if (!$content) {
            throw new \Exception('No content in AI response');
        }

        $aiResult = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Failed to parse AI response: ' . json_last_error_msg());
        }

        if ($aiResult['had_contact_info'] ?? false) {
            Log::info('Contact info removed from content', [
                'removed_items' => $aiResult['removed_items'] ?? [],
            ]);
        }

        return [
            'success' => true,
            'had_contact_info' => $aiResult['had_contact_info'] ?? false,
            'removed_items' => $aiResult['removed_items'] ?? [],
            'cleaned_text' => $aiResult['cleaned_text'] ?? $text,
            'original_text' => $text,
        ];
    }

    /**
     * Fallback regex-based sanitization (less accurate but faster)
     */
    protected function sanitizeWithRegex(string $text): array
    {
        $removedItems = [];
        $cleanedText = $text;

        // Phone number patterns (Hungarian formats)
        $phonePatterns = [
            '/\+36[\s\-\.]?\d{1,2}[\s\-\.]?\d{3}[\s\-\.]?\d{3,4}/u',
            '/06[\s\-\.]?\d{1,2}[\s\-\.]?\d{3}[\s\-\.]?\d{3,4}/u',
            '/\b(20|30|31|50|70)[\s\-\/]?\d{3}[\s\-]?\d{4}\b/u',
            '/\b\d{2}[\s\-\/]\d{3}[\s\-]?\d{4}\b/u',
        ];

        foreach ($phonePatterns as $pattern) {
            if (preg_match_all($pattern, $cleanedText, $matches)) {
                $removedItems = array_merge($removedItems, $matches[0]);
            }
            $cleanedText = preg_replace($pattern, '', $cleanedText);
        }

        // Email pattern
        $emailPattern = '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/u';
        if (preg_match_all($emailPattern, $cleanedText, $matches)) {
            $removedItems = array_merge($removedItems, $matches[0]);
        }
        $cleanedText = preg_replace($emailPattern, '', $cleanedText);

        // URL pattern
        $urlPattern = '/(https?:\/\/|www\.)[^\s<>\[\]]+/ui';
        if (preg_match_all($urlPattern, $cleanedText, $matches)) {
            $removedItems = array_merge($removedItems, $matches[0]);
        }
        $cleanedText = preg_replace($urlPattern, '', $cleanedText);

        // Clean up multiple spaces and empty lines
        $cleanedText = preg_replace('/[ \t]+/', ' ', $cleanedText);
        $cleanedText = preg_replace('/\n\s*\n\s*\n/', "\n\n", $cleanedText);
        $cleanedText = trim($cleanedText);

        $hadContactInfo = count($removedItems) > 0;

        if ($hadContactInfo) {
            Log::info('Contact info removed via regex', [
                'removed_items' => $removedItems,
            ]);
        }

        return [
            'success' => true,
            'had_contact_info' => $hadContactInfo,
            'removed_items' => array_unique($removedItems),
            'cleaned_text' => $cleanedText,
            'original_text' => $text,
        ];
    }
}
