<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Locations\Models\Location;
use App\Modules\Locations\Models\ZipCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VoiceAssistantController extends Controller
{
    /**
     * Convert speech to text using Whisper API (OpenAI)
     */
    public function speechToText(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:webm,ogg,mp3,wav,m4a|max:25000', // Max 25MB
            'language' => 'nullable|string'
        ]);

        $audioFile = $request->file('audio');
        $language = $request->input('language', 'hu'); // Default to Hungarian

        $openaiApiKey = config('services.openai.api_key');
        if (!$openaiApiKey) {
            Log::error('OpenAI API key not configured');
            return response()->json(['error' => 'Speech recognition service not configured'], 500);
        }

        try {
            // Prepare multipart form data for Whisper API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $openaiApiKey,
            ])->asMultipart()->attach(
                'file',
                file_get_contents($audioFile->getRealPath()),
                $audioFile->getClientOriginalName()
            )->post('https://api.openai.com/v1/audio/transcriptions', [
                ['name' => 'model', 'contents' => 'whisper-1'],
                ['name' => 'language', 'contents' => $language],
                ['name' => 'response_format', 'contents' => 'json']
            ]);

            if ($response->failed()) {
                Log::error('Whisper API error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json(['error' => 'Speech recognition failed'], 500);
            }

            $result = $response->json();

            return response()->json([
                'text' => $result['text'] ?? '',
                'success' => true
            ]);

        } catch (\Exception $e) {
            Log::error('Speech to text error: ' . $e->getMessage());
            return response()->json(['error' => 'Speech recognition failed'], 500);
        }
    }

    /**
     * Convert text to speech using ElevenLabs API
     */
    public function textToSpeech(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:5000',
            'language' => 'nullable|string'
        ]);

        $text = $request->input('text');
        $voiceId = config('services.elevenlabs.voice_id');
        $apiKey = config('services.elevenlabs.api_key');

        if (!$apiKey) {
            Log::error('ElevenLabs API key not configured');
            return response()->json(['error' => 'TTS service not configured'], 500);
        }

        try {
            // Call ElevenLabs API
            // Using turbo_v2_5 with optimized settings for natural Hungarian speech
            $response = Http::withHeaders([
                'xi-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
                'text' => $text,
                'model_id' => 'eleven_turbo_v2_5',
                'voice_settings' => [
                    'stability' => 0.4,           // Lower = more natural variation
                    'similarity_boost' => 0.75,    // Balance between natural and clear
                    'style' => 0.5,                // More expressive
                    'use_speaker_boost' => true
                ]
            ]);

            if ($response->failed()) {
                Log::error('ElevenLabs API error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json(['error' => 'TTS generation failed'], 500);
            }

            // Return the audio directly
            return response($response->body(), 200)
                ->header('Content-Type', 'audio/mpeg')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate');

        } catch (\Exception $e) {
            Log::error('TTS error: ' . $e->getMessage());
            return response()->json(['error' => 'TTS generation failed'], 500);
        }
    }

    /**
     * Process voice assistant conversation
     */
    public function processConversation(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'conversation_history' => 'nullable|array',
            'current_form_data' => 'nullable|array',
            'detected_address' => 'nullable|array'
        ]);

        $userMessage = $request->input('message');
        $history = $request->input('conversation_history', []);
        $formData = $request->input('current_form_data', []);
        $detectedAddress = $request->input('detected_address', null);

        // Get OpenAI API key
        $openaiApiKey = config('services.openai.api_key');
        if (!$openaiApiKey) {
            Log::error('OpenAI API key not configured');
            return response()->json([
                'assistant_message' => 'Sajnálom, jelenleg nem tudlak segíteni. Próbáld újra később.',
                'extracted_data' => []
            ]);
        }

        try {
            // Build conversation context for AI
            $messages = $this->buildConversationMessages($history, $userMessage, $formData, $detectedAddress);

            Log::info('Voice Assistant Request:', [
                'user_message' => $userMessage,
                'form_data' => $formData,
                'detected_address' => $detectedAddress,
                'history_count' => count($history)
            ]);

            // Call OpenAI API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $openaiApiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4',
                'messages' => $messages,
                'temperature' => 0.1,  // Very low for consistent function calling
                'max_tokens' => 300,   // Shorter responses
                'function_call' => 'auto', // Encourage function calling
                'functions' => [
                    [
                        'name' => 'update_property_form',
                        'description' => 'Updates property form with extracted data',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'listingType' => [
                                    'type' => 'string',
                                    'enum' => ['sale', 'rent'],
                                    'description' => 'Sale or rent'
                                ],
                                'type' => [
                                    'type' => 'integer',
                                    'enum' => [18, 19],
                                    'description' => '19=house, 18=apartment'
                                ],
                                'subcategory' => [
                                    'type' => 'integer',
                                    'enum' => [5, 6, 7, 8, 20, 21],
                                    'description' => 'House: 5=családi, 6=iker, 7=sor, 8=házrész. Apartment: 20=tégla, 21=panel'
                                ],
                                'locationName' => [
                                    'type' => 'string',
                                    'description' => 'City/town name (e.g., "Pécs", "Budapest", "Szeged")'
                                ],
                                'zip' => [
                                    'type' => 'string',
                                    'description' => 'Postal code (4 digits, optional)'
                                ],
                                'street' => [
                                    'type' => 'string',
                                    'description' => 'Street name'
                                ],
                                'houseNumber' => [
                                    'type' => 'string',
                                    'description' => 'House number'
                                ],
                                'price' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'amount' => ['type' => 'string'],
                                        'currency' => ['type' => 'string', 'enum' => ['HUF']]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->failed()) {
                Log::error('OpenAI API error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new \Exception('AI processing failed');
            }

            $result = $response->json();
            $assistantMessage = '';
            $extractedData = [];

            Log::info('GPT-4 Response:', ['result' => $result]);

            // Check if AI called the function
            if (isset($result['choices'][0]['message']['function_call'])) {
                $functionCall = $result['choices'][0]['message']['function_call'];
                $extractedData = json_decode($functionCall['arguments'], true);

                Log::info('Function called with data:', ['extracted' => $extractedData]);

                // Generate a follow-up message based on what was extracted
                $assistantMessage = $this->generateFollowUpMessage($extractedData, $formData, $detectedAddress);
            } else {
                // AI responded with a regular message - use fallback extraction
                Log::warning('⚠️ GPT-4 did not call function, using fallback extraction');

                // FALLBACK: Extract data directly from user message based on context
                $extractedData = $this->fallbackExtraction($userMessage, $formData);
                Log::info('Fallback extracted data:', ['extracted' => $extractedData]);

                // Generate proper follow-up message based on extracted data
                $assistantMessage = $this->generateFollowUpMessage($extractedData, $formData, $detectedAddress);
            }

            $formattedData = $this->formatExtractedData($extractedData);
            Log::info('Formatted data:', ['formatted' => $formattedData]);

            // Generate title if all required fields are present
            $merged = array_merge($formData, $formattedData);
            if ($this->isFormComplete($merged)) {
                $title = $this->generatePropertyTitle($merged);
                $formattedData['title'] = $title;
                Log::info('Generated title:', ['title' => $title]);
            }

            return response()->json([
                'assistant_message' => $assistantMessage,
                'extracted_data' => $formattedData
            ]);

        } catch (\Exception $e) {
            Log::error('Voice assistant error: ' . $e->getMessage());
            return response()->json([
                'assistant_message' => 'Sajnálom, nem értettem teljesen. Kérlek, mondd el újra!',
                'extracted_data' => []
            ]);
        }
    }

    /**
     * Build conversation messages for OpenAI
     */
    private function buildConversationMessages($history, $userMessage, $formData, $detectedAddress = null)
    {
        $detectedAddressInfo = '';
        if ($detectedAddress && isset($detectedAddress['city']) && isset($detectedAddress['street'])) {
            $detectedAddressInfo = "\n\nELÉRHETŐ GPS CÍM: " . json_encode($detectedAddress, JSON_UNESCAPED_UNICODE) .
                "\n- Ha még nincs cím kitöltve, KÖTELEZŐ felajánlani ezt: 'Úgy látom most " . $detectedAddress['city'] .
                ", " . $detectedAddress['street'] .
                ($detectedAddress['houseNumber'] ? ' ' . $detectedAddress['houseNumber'] : '') .
                " szám alatt vagy. Ezt az ingatlant hirdeted?'" .
                "\n- Ha user 'igen/igaz/jó/az/aha' válaszol, használd a GPS címet!" .
                "\n- Ha user 'nem/más' válaszol, kérdezd meg az irányítószámot!";
        }

        $messages = [
            [
                'role' => 'system',
                'content' => 'Te egy ingatlan hirdetési asszisztens vagy. Rövid kérdéseket teszel fel.

⚠️ KRITIKUS SZABÁLY: MINDEN user válaszkor KÖTELEZŐ az update_property_form funkció hívása!
- NE válaszolj közvetlenül szöveggel!
- MINDIG használd a funkciót, még ha csak 1 mezőt is kinyersz!
- A funkció argumentumában add meg az összes releváns adatot!

HA A USER VÁLASZOL:
1. AZONNAL hívd meg az update_property_form funkciót a kinyert adattal!
2. SOHA ne adj közvetlenül szöveges választ!

KÉRDÉSEK SORRENDJE:
1. "Eladni vagy kiadni?" → listingType: "sale" vagy "rent"
2. "Ház vagy lakás?" → type: 19=ház, 18=lakás
3. ALKATEGÓRIA:
   - Ha ház: "Családi ház, ikerház, sorház vagy házrész?" → subcategory: 5=családi, 6=iker, 7=sor, 8=házrész
   - Ha lakás: "Tégla vagy panel?" → subcategory: 20=tégla, 21=panel
4. "Melyik városban van?" → locationName (pl. "Pécs", "Budapest")
5. "Mi az irányítószám?" → zip (4 számjegy, OPCIONÁLIS)
6. "Mi az utca és házszám?" → street, houseNumber
7. "Mennyiért?" → price (HUF)

PÉLDÁK:
User: "Eladni szeretném"
→ update_property_form({listingType: "sale"})

User: "Ház"
→ update_property_form({type: 19})

User: "Családi ház"
→ update_property_form({type: 19, subcategory: 5})

User: "Ikerház"
→ update_property_form({type: 19, subcategory: 6})

User: "Sorház"
→ update_property_form({type: 19, subcategory: 7})

User: "Házrész"
→ update_property_form({type: 19, subcategory: 8})

User: "Lakás"
→ update_property_form({type: 18})

User: "Tégla"
→ update_property_form({type: 18, subcategory: 20})

User: "Panel"
→ update_property_form({type: 18, subcategory: 21})

User: "Pécs" vagy "Budapest" vagy "Szeged"
→ update_property_form({locationName: "Pécs"}) vagy update_property_form({locationName: "Budapest"})

User: "1011" vagy "hét nulla harminc" vagy "7627"
→ update_property_form({zip: "1011"}) vagy update_property_form({zip: "7030"}) vagy update_property_form({zip: "7627"})

User: "Fő utca 12" vagy "sarló utca 40" vagy "Kossuth Lajos utca 5"
→ update_property_form({street: "Fő utca", houseNumber: "12"})
→ update_property_form({street: "sarló utca", houseNumber: "40"})
→ update_property_form({street: "Kossuth Lajos utca", houseNumber: "5"})

User: "50 millió" vagy "39 millió forint" vagy "85000000"
→ update_property_form({price: {amount: "50000000", currency: "HUF"}})
→ update_property_form({price: {amount: "39000000", currency: "HUF"}})
→ update_property_form({price: {amount: "85000000", currency: "HUF"}})

⚠️ FONTOS: "millió" = 000000 (6 nulla), "ezer" = 000 (3 nulla)
Példa: "39 millió" = "39000000", "500 ezer" = "500000"

KÖTELEZŐ: MINDEN válaszkor hívd az update_property_form funkciót!' .
                $detectedAddressInfo . '

Kitöltött: ' . json_encode($formData, JSON_UNESCAPED_UNICODE)
            ]
        ];

        // Add conversation history
        foreach ($history as $msg) {
            $messages[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }

        // Add current user message
        $messages[] = [
            'role' => 'user',
            'content' => $userMessage
        ];

        return $messages;
    }

    /**
     * Generate follow-up message based on extracted data
     */
    private function generateFollowUpMessage($extractedData, $currentFormData, $detectedAddress = null)
    {
        $merged = array_merge($currentFormData, $extractedData);

        // Check what's still missing and ask for next item
        if (empty($merged['listingType'])) {
            return "Eladni vagy kiadni szeretnéd?";
        }

        if (empty($merged['type'])) {
            return "Rendben! Ház vagy lakás?";
        }

        // Ask for subcategory based on type
        if (empty($merged['subcategory'])) {
            if ($merged['type'] == 19) {
                // House subcategories
                return "Rendben! Családi ház, ikerház, sorház vagy házrész?";
            } elseif ($merged['type'] == 18) {
                // Apartment subcategories
                return "Rendben! Tégla vagy panel?";
            }
        }

        // Ask for city/location first (NOT zip code)
        if (empty($merged['address']['locationName']) && empty($merged['address']['location'])) {
            // If we have detected GPS address, offer it
            if ($detectedAddress && isset($detectedAddress['city'])) {
                return "Rendben! Úgy látom most " .
                    $detectedAddress['city'] .
                    ($detectedAddress['street'] ? ", " . $detectedAddress['street'] : '') .
                    ($detectedAddress['houseNumber'] ? ' ' . $detectedAddress['houseNumber'] : '') .
                    " szám alatt vagy. Ezt az ingatlant hirdeted?";
            }
            return "Rendben! Melyik városban van az ingatlan?";
        }

        // Ask for zip code after city
        if (empty($merged['address']['zip'])) {
            return "Köszönöm! Mi az irányítószám?";
        }

        if (empty($merged['address']['street']) || empty($merged['address']['houseNumber'])) {
            return "Köszönöm! Mi az utca és a házszám?";
        }

        if (empty($merged['price']['amount'])) {
            $action = ($merged['listingType'] === 'sale') ? 'eladni' : 'kiadni';
            $type = ($merged['type'] == 19) ? 'házat' : 'lakást';
            return "Rendben! Mennyiért szeretnéd {$action} a {$type}?";
        }

        // All required fields are filled! Generate title and confirm completion
        return "Köszönöm! Kitöltöttem az űrlapot. Kérlek olvasd át, és ha minden adat stimmel, nyomd meg a hirdetés feladása gombot!";
    }

    /**
     * Check if form has all required fields
     */
    private function isFormComplete($formData)
    {
        return !empty($formData['listingType']) &&
               !empty($formData['type']) &&
               !empty($formData['subcategory']) &&
               !empty($formData['address']['zip'] ?? null) &&
               !empty($formData['address']['street'] ?? null) &&
               !empty($formData['address']['houseNumber'] ?? null) &&
               !empty($formData['price']['amount'] ?? null);
    }

    /**
     * Generate property title automatically using AI
     */
    private function generatePropertyTitle($formData)
    {
        $categoryNames = [
            19 => 'ház',
            18 => 'lakás'
        ];

        $subcategoryNames = [
            5 => 'családi ház',
            6 => 'ikerház',
            7 => 'sorház',
            8 => 'házrész',
            20 => 'tégla lakás',
            21 => 'panel lakás'
        ];

        $action = ($formData['listingType'] ?? 'sale') === 'sale' ? 'Eladó' : 'Kiadó';
        $type = isset($formData['subcategory'])
            ? ($subcategoryNames[$formData['subcategory']] ?? 'ingatlan')
            : ($categoryNames[$formData['type'] ?? 19] ?? 'ingatlan');
        $location = $formData['address']['locationName'] ?? $formData['address']['location'] ?? '';
        $price = isset($formData['price']['amount']) ? number_format($formData['price']['amount'], 0, '', ' ') . ' Ft' : '';

        // Try to generate AI title
        try {
            $openaiApiKey = config('services.openai.api_key');
            if (!$openaiApiKey) {
                throw new \Exception('No OpenAI key');
            }

            $prompt = "Generálj egy rövid, figyelemfelkeltő hirdetési címet (maximum 60 karakter) az alábbi ingatlanhoz:\n\n";
            $prompt .= "Típus: {$action} {$type}\n";
            $prompt .= "Helyszín: {$location}\n";
            if ($price) {
                $prompt .= "Ár: {$price}\n";
            }
            $prompt .= "\nA cím legyen:\n";
            $prompt .= "- Rövid és tömör (max 60 karakter)\n";
            $prompt .= "- Figyelemfelkeltő és eladható\n";
            $prompt .= "- Tartalmazza a típust és helyszínt\n";
            $prompt .= "- NE használj idézőjeleket\n";
            $prompt .= "- Példák: \"Napfényes családi ház Pécsett\", \"Modern lakás Budapest szívében\"";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $openaiApiKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4',
                'messages' => [
                    ['role' => 'system', 'content' => 'Te egy ingatlan hirdetési szakértő vagy. Rövid, figyelemfelkeltő címeket írsz.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.7,
                'max_tokens' => 50
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $generatedTitle = trim($result['choices'][0]['message']['content'] ?? '');

                // Remove quotes if AI added them
                $generatedTitle = trim($generatedTitle, '"\'');

                if (!empty($generatedTitle) && mb_strlen($generatedTitle) <= 80) {
                    Log::info('Generated AI title:', ['title' => $generatedTitle]);
                    return $generatedTitle;
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to generate AI title, using fallback:', ['error' => $e->getMessage()]);
        }

        // Fallback to simple title
        if ($location) {
            return "{$action} {$type} {$location}";
        }
        return "{$action} {$type}";
    }

    /**
     * Fallback extraction when GPT-4 doesn't call the function
     * Parse user message based on current form state
     */
    private function fallbackExtraction($userMessage, $formData)
    {
        $extracted = [];
        $msg = mb_strtolower(trim($userMessage));

        Log::info('🔍 Fallback extraction for:', ['message' => $msg, 'current_form' => $formData]);

        // Check what's missing and extract accordingly

        // 1. Listing type
        if (empty($formData['listingType'])) {
            if (preg_match('/(elad|eladni|eladó)/ui', $msg)) {
                $extracted['listingType'] = 'sale';
            } elseif (preg_match('/(kiad|kiadni|kiadó|bérel|bérbe)/ui', $msg)) {
                $extracted['listingType'] = 'rent';
            }
        }

        // 2. Property type (house=19, apartment=18)
        if (empty($formData['type'])) {
            if (preg_match('/(ház|családi|iker|sor|házrész)/ui', $msg)) {
                $extracted['type'] = 19;
            } elseif (preg_match('/(lakás|tégla|panel)/ui', $msg)) {
                $extracted['type'] = 18;
            }
        }

        // 3. Subcategory
        if (empty($formData['subcategory'])) {
            // House subcategories
            if (preg_match('/családi\s*ház/ui', $msg)) {
                $extracted['type'] = 19;
                $extracted['subcategory'] = 5;
            } elseif (preg_match('/iker\s*ház/ui', $msg)) {
                $extracted['type'] = 19;
                $extracted['subcategory'] = 6;
            } elseif (preg_match('/sor\s*ház/ui', $msg)) {
                $extracted['type'] = 19;
                $extracted['subcategory'] = 7;
            } elseif (preg_match('/ház\s*rész/ui', $msg)) {
                $extracted['type'] = 19;
                $extracted['subcategory'] = 8;
            }
            // Apartment subcategories
            elseif (preg_match('/tégla/ui', $msg)) {
                $extracted['type'] = 18;
                $extracted['subcategory'] = 20;
            } elseif (preg_match('/panel/ui', $msg)) {
                $extracted['type'] = 18;
                $extracted['subcategory'] = 21;
            }
        }

        // 4. Location/City name  (BEFORE zip code!)
        if (empty($formData['address']['locationName'] ?? null) && empty($formData['address']['location'] ?? null)) {
            // Remove common Hungarian suffixes first (pécsEN, pécsTT, etc.)
            $cleanMsg = preg_replace('/(en|ett|on|ön|ban|ben|ról|ről|ra|re|nak|nek|ba|be|ból|ből|tól|től|ig|ért|kor|val|vel)$/ui', '', $msg);

            // Try to extract city name - capitalize first letter of each word
            // Common Hungarian city names (WITHOUT suffixes!)
            if (preg_match('/(budapest|pécs|szeged|debrecen|miskolc|győr|nyíregyháza|kecskemét|székesfehérvár|szombathely|szolnok|tatabánya|kaposvár|veszprém|békéscsaba|zalaegerszeg|sopron|eger|nagykanizsa|dunakeszi)/ui', $cleanMsg, $matches)) {
                $extracted['locationName'] = ucfirst(mb_strtolower($matches[1]));
                Log::info('Extracted location from message:', ['original' => $msg, 'cleaned' => $cleanMsg, 'extracted' => $extracted['locationName']]);
            }
            // Or any capitalized word that might be a city name
            elseif (preg_match('/\b([A-ZÁÉÍÓÖŐÚÜŰ][a-záéíóöőúüű]+(?:\s+[A-ZÁÉÍÓÖŐÚÜŰ][a-záéíóöőúüű]+)*)\b/u', $cleanMsg, $matches)) {
                // Remove suffixes from the matched word too
                $cityName = preg_replace('/(en|ett|on|ön|ban|ben|ról|ről|ra|re|nak|nek|ba|be|ból|ből|tól|től|ig|ért|kor|val|vel)$/ui', '', $matches[1]);
                $extracted['locationName'] = $cityName;
                Log::info('Extracted capitalized word as location:', ['original' => $msg, 'extracted' => $cityName]);
            }
        }

        // 5. Zip code (4 digits, possibly with dashes/spaces)
        if (empty($formData['address']['zip'] ?? null)) {
            // Match patterns like "7627", "7-6-27", "7 6 2 7"
            $zipPatterns = [
                '/\b(\d{4})\b/' => 1,  // Simple 4 digits: "7627"
                '/\b(\d)\s*-?\s*(\d)\s*-?\s*(\d)\s*-?\s*(\d)\b/' => 'concat',  // Separated: "7-6-27" or "7 6 2 7"
            ];

            foreach ($zipPatterns as $pattern => $type) {
                if (preg_match($pattern, $msg, $matches)) {
                    if ($type === 1) {
                        $extracted['zip'] = $matches[1];
                    } elseif ($type === 'concat') {
                        $extracted['zip'] = $matches[1] . $matches[2] . $matches[3] . $matches[4];
                    }
                    break;
                }
            }
        }

        // 5. Street name and house number
        if (empty($formData['address']['street'] ?? null)) {
            // Only extract if message contains street indicators
            $hasStreetIndicator = preg_match('/(utca|út|köz|tér|sétány|fasor|dűlő|park|sor)/ui', $msg);

            if ($hasStreetIndicator) {
                // First try to extract house number (digits or spelled out small numbers)
                $houseNumber = null;
                if (preg_match('/\b(\d+[a-z]?)\b/ui', $msg, $matches)) {
                    $houseNumber = $matches[1];
                } elseif (preg_match('/(egy|kettő|két|három|négy|öt|hat|hét|nyolc|kilenc|tíz|tizenegy|tizenkettő|tizenhárom|tizennégy|tizenöt)\b/ui', $msg, $matches)) {
                    $numberMap = [
                        'egy' => '1', 'kettő' => '2', 'két' => '2', 'három' => '3',
                        'négy' => '4', 'öt' => '5', 'hat' => '6', 'hét' => '7',
                        'nyolc' => '8', 'kilenc' => '9', 'tíz' => '10',
                        'tizenegy' => '11', 'tizenkettő' => '12', 'tizenhárom' => '13',
                        'tizennégy' => '14', 'tizenöt' => '15'
                    ];
                    $houseNumber = $numberMap[mb_strtolower($matches[1])] ?? null;
                }

                // Extract street name (everything except house number)
                $street = $msg;
                if ($houseNumber) {
                    // Remove the house number from the street
                    $street = preg_replace('/\b' . preg_quote($houseNumber, '/') . '\b/ui', '', $street);
                    $street = preg_replace('/(egy|kettő|két|három|négy|öt|hat|hét|nyolc|kilenc|tíz|tizenegy|tizenkettő|tizenhárom|tizennégy|tizenöt)\b/ui', '', $street);
                }
                $street = trim($street);

                if (!empty($street)) {
                    $extracted['street'] = ucwords($street);
                }
                if ($houseNumber) {
                    $extracted['houseNumber'] = $houseNumber;
                }
            }
        }

        // 6. Price
        if (empty($formData['price']['amount'] ?? null)) {
            // Match patterns like "50 millió", "3.5 millió", "500 ezer", "80000000"

            // Try direct number (like "80000000")
            if (preg_match('/\b(\d{6,})\b/', $msg, $matches)) {
                $extracted['price'] = [
                    'amount' => $matches[1],
                    'currency' => 'HUF'
                ];
            }
            // Try "X millió" or "X.Y millió"
            elseif (preg_match('/(\d+(?:[.,]\d+)?)\s*milli[oó]/ui', $msg, $matches)) {
                $amount = str_replace(',', '.', $matches[1]);
                $extracted['price'] = [
                    'amount' => strval(floatval($amount) * 1000000),
                    'currency' => 'HUF'
                ];
            }
            // Try "X ezer"
            elseif (preg_match('/(\d+)\s*ezer/ui', $msg, $matches)) {
                $extracted['price'] = [
                    'amount' => strval($matches[1] * 1000),
                    'currency' => 'HUF'
                ];
            }
        }

        Log::info('✅ Fallback extraction result:', ['extracted' => $extracted]);
        return $extracted;
    }

    /**
     * Parse full address string into components
     */
    private function parseFullAddress($fullAddress)
    {
        $parsed = [];

        // Remove common suffixes from city names (Pécs, Pécsen, etc)
        $cityName = $fullAddress;

        // Extract ZIP code (4 digits)
        if (preg_match('/(\d{4})/', $fullAddress, $zipMatches)) {
            $parsed['zip'] = $zipMatches[1];
            $cityName = str_replace($zipMatches[1], '', $cityName);
        }

        // Extract house number (number at the end or before comma)
        if (preg_match('/\s+(\d+[a-zA-Z]?)\s*[,.]?\s*$/', $fullAddress, $houseMatches)) {
            $parsed['houseNumber'] = $houseMatches[1];
            $cityName = str_replace($houseMatches[0], '', $cityName);
        }

        // Clean up city name and extract street
        $parts = preg_split('/[,\s]+/', trim($cityName), -1, PREG_SPLIT_NO_EMPTY);

        if (count($parts) > 0) {
            // First word is usually the city (remove Hungarian suffixes)
            $city = $parts[0];
            $city = preg_replace('/(en|ett|on|ön|ban|ben|ról|ről|ra|re|nak|nek|ba|be|ból|ből|tól|től|ig|ért|kor|val|vel)$/ui', '', $city);
            $parsed['location'] = ucfirst($city);

            // Rest is street name
            if (count($parts) > 1) {
                $parsed['street'] = implode(' ', array_slice($parts, 1));
            }
        }

        return $parsed;
    }

    /**
     * Format extracted data to match frontend structure
     */
    private function formatExtractedData($extractedData)
    {
        $formatted = [];

        // Parse full address if provided
        if (isset($extractedData['fullAddress']) && !empty($extractedData['fullAddress'])) {
            $addressParts = $this->parseFullAddress($extractedData['fullAddress']);
            $extractedData = array_merge($extractedData, $addressParts);
        }

        // Clean location name (remove Hungarian suffixes)
        if (isset($extractedData['location'])) {
            $location = $extractedData['location'];
            $location = preg_replace('/(en|ett|on|ön|ban|ben|ról|ről|ra|re|nak|nek|ba|be|ból|ből|tól|től|ig|ért|kor|val|vel)$/ui', '', $location);
            $extractedData['location'] = ucfirst(trim($location));
        }

        if (isset($extractedData['listingType'])) {
            $formatted['listingType'] = $extractedData['listingType'];
        }

        // Handle both 'type' and legacy 'categoryId'
        if (isset($extractedData['type'])) {
            $formatted['type'] = $extractedData['type'];
        } elseif (isset($extractedData['categoryId'])) {
            $formatted['type'] = $extractedData['categoryId'];
        }

        // Handle subcategory
        if (isset($extractedData['subcategory'])) {
            $formatted['subcategory'] = $extractedData['subcategory'];
        }

        if (isset($extractedData['title'])) {
            $formatted['title'] = $extractedData['title'];
        }

        if (isset($extractedData['description'])) {
            $formatted['description'] = $extractedData['description'];
        }

        if (isset($extractedData['price'])) {
            $formatted['price'] = $extractedData['price'];
            // Ensure currency is always HUF
            if (!isset($formatted['price']['currency'])) {
                $formatted['price']['currency'] = 'HUF';
            }
        }

        // Handle location name separately (can come without address components)
        if (isset($extractedData['locationName'])) {
            if (!isset($formatted['address'])) {
                $formatted['address'] = [];
            }
            $formatted['address']['locationName'] = $extractedData['locationName'];
        }

        if (isset($extractedData['zip']) || isset($extractedData['street']) || isset($extractedData['houseNumber'])) {
            if (!isset($formatted['address'])) {
                $formatted['address'] = [];
            }

            if (isset($extractedData['zip'])) {
                $formatted['address']['zip'] = $extractedData['zip'];

                // Try to find location by zip code
                try {
                    $location = ZipCode::findLocationByZipCode($extractedData['zip']);
                    if ($location && !isset($formatted['address']['locationName'])) {
                        $formatted['address']['locationName'] = $location->name;
                        Log::info('Found location by zip code:', [
                            'zip' => $extractedData['zip'],
                            'location' => $location->name
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to find location by zip code:', [
                        'zip' => $extractedData['zip'],
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (isset($extractedData['street'])) {
                $formatted['address']['street'] = $extractedData['street'];
            }

            if (isset($extractedData['houseNumber'])) {
                $formatted['address']['houseNumber'] = $extractedData['houseNumber'];
            }
        }

        return $formatted;
    }
}
