<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SlackNotificationService
{
    protected string $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = config('services.slack.webhook_url');
    }

    /**
     * Send a notification to Slack
     */
    public function notify(string $message, array $blocks = []): bool
    {
        if (empty($this->webhookUrl)) {
            Log::warning('Slack webhook URL not configured');
            return false;
        }

        try {
            $payload = [
                'text' => $message,
            ];

            if (!empty($blocks)) {
                $payload['blocks'] = $blocks;
            }

            $response = Http::post($this->webhookUrl, $payload);

            if ($response->successful()) {
                Log::info('Slack notification sent successfully');
                return true;
            }

            Log::error('Slack notification failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Slack notification exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send estate submitted notification
     */
    public function notifyEstateSubmitted($estate, $user): bool
    {
        $adminUrl = config('app.admin_url');
        $estateUrl = "{$adminUrl}/ingatlan/{$estate->id}";

        $price = $estate->price ? number_format($estate->price, 0, ',', ' ') . ' ' . $estate->currency : 'N/A';

        // Get all photo URLs
        $photos = [];
        if (!empty($estate->photos) && is_array($estate->photos)) {
            foreach ($estate->photos as $photoData) {
                if (is_array($photoData) && isset($photoData['url'])) {
                    $photos[] = $photoData['url'];
                } else if (is_string($photoData)) {
                    $photos[] = $photoData;
                }
            }
        }

        // Get location name
        $location = $estate->location ? $estate->location->name : 'Nincs megadva';

        // Get category name
        $category = $estate->category ? $estate->category->name : 'Nincs megadva';

        // Format date
        $createdAt = $estate->created_at ? $estate->created_at->format('Y-m-d H:i') : 'N/A';

        // Full description (Slack can handle up to 3000 chars in a text block)
        $description = $estate->description ?: 'Nincs leírás';

        // User phone
        $userPhone = $user->phone ?: 'Nincs megadva';

        $message = "🏠 Új ingatlan felülvizsgálatra vár!";

        $blocks = [
            [
                'type' => 'header',
                'text' => [
                    'type' => 'plain_text',
                    'text' => '🏠 Új ingatlan felülvizsgálatra',
                    'emoji' => true,
                ],
            ],
            [
                'type' => 'section',
                'fields' => [
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Ingatlan:*\n{$estate->name}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*ID:*\n#{$estate->id}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Ár:*\n{$price}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Típus:*\n" . ($estate->listing_type === 'sale' ? '🏷️ Eladó' : '🔑 Kiadó'),
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Lokáció:*\n📍 {$location}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Kategória:*\n🏷️ {$category}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Feltöltve:*\n📅 {$createdAt}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Képek száma:*\n📸 " . count($photos),
                    ],
                ],
            ],
            [
                'type' => 'divider',
            ],
            [
                'type' => 'section',
                'fields' => [
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Felhasználó neve:*\n👤 {$user->name}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*User ID:*\n#{$user->id}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Email:*\n📧 {$user->email}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Telefon:*\n📱 {$userPhone}",
                    ],
                ],
            ],
            [
                'type' => 'divider',
            ],
        ];

        // Add first image only
        if (!empty($photos)) {
            $blocks[] = [
                'type' => 'image',
                'image_url' => $photos[0],
                'alt_text' => $estate->name,
            ];
        }

        // Add full description (if it exists)
        if ($description && $description !== 'Nincs leírás') {
            $blocks[] = [
                'type' => 'divider',
            ];
            $blocks[] = [
                'type' => 'section',
                'text' => [
                    'type' => 'mrkdwn',
                    'text' => "*📝 Teljes leírás:*\n{$description}",
                ],
            ];
        }

        // Add action button
        $blocks[] = [
            'type' => 'divider',
        ];
        $blocks[] = [
            'type' => 'actions',
            'elements' => [
                [
                    'type' => 'button',
                    'text' => [
                        'type' => 'plain_text',
                        'text' => '👁️ Részletes nézet az adminon',
                        'emoji' => true,
                    ],
                    'style' => 'primary',
                    'url' => $estateUrl,
                ],
            ],
        ];

        // Send with @channel mention to notify everyone
        $mentionMessage = "<!channel> {$message}";

        return $this->notify($mentionMessage, $blocks);
    }

    /**
     * Send estate published notification (automatically went live)
     */
    public function notifyEstatePublished($estate, $user): bool
    {
        $adminUrl = config('app.admin_url');
        $estateUrl = "{$adminUrl}/ingatlan/{$estate->id}";

        $price = $estate->price ? number_format($estate->price, 0, ',', ' ') . ' ' . $estate->currency : 'N/A';

        // Get all photo URLs
        $photos = [];
        if (!empty($estate->photos) && is_array($estate->photos)) {
            foreach ($estate->photos as $photoData) {
                if (is_array($photoData) && isset($photoData['url'])) {
                    $photos[] = $photoData['url'];
                } else if (is_string($photoData)) {
                    $photos[] = $photoData;
                }
            }
        }

        // Get location name
        $location = $estate->location ? $estate->location->name : 'Nincs megadva';

        // Get category name
        $category = $estate->category ? $estate->category->name : 'Nincs megadva';

        // Format date
        $publishedAt = $estate->published_at ? $estate->published_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i');

        // Full description (Slack can handle up to 3000 chars in a text block)
        $description = $estate->description ?: 'Nincs leírás';

        // User phone
        $userPhone = $user->phone ?: 'Nincs megadva';

        $message = "🎉 Új ingatlan élőben!";

        $blocks = [
            [
                'type' => 'header',
                'text' => [
                    'type' => 'plain_text',
                    'text' => '🎉 Új ingatlan automatikusan élőbe került',
                    'emoji' => true,
                ],
            ],
            [
                'type' => 'section',
                'fields' => [
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Ingatlan:*\n{$estate->name}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*ID:*\n#{$estate->id}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Ár:*\n{$price}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Típus:*\n" . ($estate->listing_type === 'sale' ? '🏷️ Eladó' : '🔑 Kiadó'),
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Lokáció:*\n📍 {$location}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Kategória:*\n🏷️ {$category}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Élőbe került:*\n📅 {$publishedAt}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Státusz:*\n✅ Élőben",
                    ],
                ],
            ],
            [
                'type' => 'divider',
            ],
            [
                'type' => 'section',
                'fields' => [
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Felhasználó neve:*\n👤 {$user->name}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*User ID:*\n#{$user->id}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Email:*\n📧 {$user->email}",
                    ],
                    [
                        'type' => 'mrkdwn',
                        'text' => "*Telefon:*\n📱 {$userPhone}",
                    ],
                ],
            ],
            [
                'type' => 'divider',
            ],
        ];

        // Add first image only
        if (!empty($photos)) {
            $blocks[] = [
                'type' => 'image',
                'image_url' => $photos[0],
                'alt_text' => $estate->name,
            ];
        }

        // Add full description (if it exists)
        if ($description && $description !== 'Nincs leírás') {
            $blocks[] = [
                'type' => 'divider',
            ];
            $blocks[] = [
                'type' => 'section',
                'text' => [
                    'type' => 'mrkdwn',
                    'text' => "*📝 Teljes leírás:*\n{$description}",
                ],
            ];
        }

        // Add action button
        $blocks[] = [
            'type' => 'divider',
        ];
        $blocks[] = [
            'type' => 'actions',
            'elements' => [
                [
                    'type' => 'button',
                    'text' => [
                        'type' => 'plain_text',
                        'text' => '👁️ Megtekintés az adminon',
                        'emoji' => true,
                    ],
                    'style' => 'primary',
                    'url' => $estateUrl,
                ],
            ],
        ];

        // Send with @channel mention to notify everyone
        $mentionMessage = "<!channel> {$message}";

        return $this->notify($mentionMessage, $blocks);
    }
}
