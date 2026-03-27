<?php

namespace App\Http\Controllers;

use App\Models\HomepageBlock;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class HomepageBlockController extends Controller
{
    /**
     * Get current homepage blocks configuration (Admin)
     */
    public function getAdminConfig(Request $request): JsonResponse
    {
        $config = HomepageBlock::getLatest();

        if (!$config) {
            return response()->json([
                'success' => false,
                'message' => 'Nincs konfiguráció',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $config,
        ]);
    }

    /**
     * Save homepage blocks configuration (Admin)
     */
    public function saveConfig(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blocks' => 'required|array',
            'blocks.*.id' => 'required|string',
            'blocks.*.type' => 'required|string',
            'blocks.*.order' => 'required|integer',
            'blocks.*.visible' => 'required|boolean',
            'blocks.*.settings' => 'sometimes|array',
            'save_as_draft' => 'sometimes|boolean',
        ]);

        // Create new configuration
        $config = HomepageBlock::create([
            'blocks' => $validated['blocks'],
            'status' => $request->boolean('save_as_draft') ? 'draft' : 'published',
            'updated_by' => auth()->id(),
            'published_at' => $request->boolean('save_as_draft') ? null : now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->boolean('save_as_draft') ? 'Mentve vázlatként' : 'Sikeresen közzétéve',
            'data' => $config,
        ]);
    }

    /**
     * Publish draft configuration (Admin)
     */
    public function publish(Request $request): JsonResponse
    {
        $config = HomepageBlock::getLatest();

        if (!$config) {
            return response()->json([
                'success' => false,
                'message' => 'Nincs konfiguráció',
            ], 404);
        }

        $config->publish();

        return response()->json([
            'success' => true,
            'message' => 'Sikeresen közzétéve',
            'data' => $config,
        ]);
    }

    /**
     * Reset to default configuration (Admin)
     */
    public function resetToDefault(Request $request): JsonResponse
    {
        $defaultBlocks = [
            [
                'id' => 'hero-' . Str::random(8),
                'type' => 'hero-search',
                'order' => 0,
                'visible' => true,
                'settings' => [
                    'title' => 'Találd meg álmaid otthonát',
                    'subtitle' => '5000+ ingatlan országszerte'
                ]
            ],
            [
                'id' => 'featured-' . Str::random(8),
                'type' => 'featured-properties',
                'order' => 1,
                'visible' => true,
                'settings' => [
                    'count' => 6,
                    'type' => 'random'
                ]
            ],
            [
                'id' => 'stats-' . Str::random(8),
                'type' => 'stats-counter',
                'order' => 2,
                'visible' => true,
                'settings' => [
                    'stats' => [
                        ['value' => '5000+', 'label' => 'Ingatlan', 'icon' => 'building'],
                        ['value' => '1200+', 'label' => 'Eladott', 'icon' => 'check-circle'],
                        ['value' => '500+', 'label' => 'Ügyfél', 'icon' => 'users'],
                        ['value' => '50+', 'label' => 'Város', 'icon' => 'map-pin']
                    ]
                ]
            ],
            [
                'id' => 'blog-' . Str::random(8),
                'type' => 'latest-blog',
                'order' => 3,
                'visible' => true,
                'settings' => [
                    'count' => 3
                ]
            ]
        ];

        $config = HomepageBlock::create([
            'blocks' => $defaultBlocks,
            'status' => 'draft',
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Alapértelmezett beállítások visszaállítva',
            'data' => $config,
        ]);
    }

    /**
     * Get published homepage blocks configuration (Public)
     */
    public function getPublicConfig(Request $request): JsonResponse
    {
        $config = HomepageBlock::getPublished();

        if (!$config) {
            return response()->json([
                'success' => false,
                'message' => 'Nincs közzétett konfiguráció',
            ], 404);
        }

        // Return only visible and sorted blocks
        $blocks = $config->getVisibleBlocks();
        $blocks = array_values($blocks); // Re-index
        usort($blocks, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));

        return response()->json([
            'success' => true,
            'data' => [
                'blocks' => $blocks,
                'published_at' => $config->published_at,
            ],
        ]);
    }

    /**
     * Get available block types (Admin)
     */
    public function getBlockTypes(Request $request): JsonResponse
    {
        $blockTypes = [
            [
                'type' => 'hero-search',
                'name' => 'Hero Kereső',
                'icon' => 'search',
                'category' => 'hero',
                'description' => 'Főcím ingatlan keresővel',
            ],
            [
                'type' => 'featured-properties',
                'name' => 'Kiemelt Ingatlanok',
                'icon' => 'star',
                'category' => 'properties',
                'description' => 'Kiemelt ingatlanok listája',
            ],
            [
                'type' => 'latest-blog',
                'name' => 'Blog Bejegyzések',
                'icon' => 'newspaper',
                'category' => 'content',
                'description' => 'Legfrissebb blog cikkek',
            ],
            [
                'type' => 'stats-counter',
                'name' => 'Statisztikák',
                'icon' => 'chart-bar',
                'category' => 'info',
                'description' => 'Számok és statisztikák',
            ],
            [
                'type' => 'categories-grid',
                'name' => 'Kategória Rács',
                'icon' => 'grid',
                'category' => 'properties',
                'description' => 'Ingatlan kategóriák képekkel',
            ],
            [
                'type' => 'how-it-works',
                'name' => 'Hogyan Működik',
                'icon' => 'lightbulb',
                'category' => 'info',
                'description' => 'Lépésről-lépésre útmutató',
            ],
            [
                'type' => 'cta-banner',
                'name' => 'CTA Banner',
                'icon' => 'megaphone',
                'category' => 'marketing',
                'description' => 'Cselekvésre ösztönző banner',
            ],
            [
                'type' => 'testimonials',
                'name' => 'Vélemények',
                'icon' => 'message-square',
                'category' => 'social',
                'description' => 'Ügyfél vélemények',
            ],
            [
                'type' => 'location-highlights',
                'name' => 'Kiemelt Helyszínek',
                'icon' => 'map-pin',
                'category' => 'properties',
                'description' => 'Népszerű városok/területek',
            ],
            [
                'type' => 'newsletter',
                'name' => 'Hírlevél',
                'icon' => 'mail',
                'category' => 'marketing',
                'description' => 'Email feliratkozás',
            ],
            [
                'type' => 'trust-badges',
                'name' => 'Bizalmi Jelvények',
                'icon' => 'shield-check',
                'category' => 'social',
                'description' => 'Garancia és biztonság ikonok',
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $blockTypes,
        ]);
    }
}
