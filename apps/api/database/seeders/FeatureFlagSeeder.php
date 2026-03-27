<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class FeatureFlagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $flags = [
            // Ingatlan hirdetés
            [
                'key' => 'path_selector_modal',
                'label' => 'Hirdetési útvonal választó',
                'description' => 'Maga adja fel vagy segítséget kér modal az ingatlan feladásnál',
                'group' => 'Ingatlan hirdetés',
                'enabled' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'photo_upload',
                'label' => 'Képfeltöltés',
                'description' => 'Ingatlan képek feltöltése a hirdetéshez',
                'group' => 'Ingatlan hirdetés',
                'enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'floor_plan_drawing',
                'label' => 'Alaprajz rajzolás',
                'description' => 'Interaktív alaprajz rajzoló eszköz',
                'group' => 'Ingatlan hirdetés',
                'enabled' => true,
                'sort_order' => 3,
            ],

            // Ingatlan részletes nézet
            [
                'key' => 'map_on_detail_page',
                'label' => 'Térkép az ingatlan oldalon',
                'description' => 'Térkép megjelenítése az ingatlan részletes nézetben',
                'group' => 'Ingatlan nézet',
                'enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'image_gallery',
                'label' => 'Képgaléria',
                'description' => 'Képgaléria megjelenítése az ingatlan részletes nézetben',
                'group' => 'Ingatlan nézet',
                'enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'facebook_share',
                'label' => 'Facebook megosztás',
                'description' => 'Facebook megosztás gomb az ingatlan oldalon',
                'group' => 'Ingatlan nézet',
                'enabled' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'contact_form',
                'label' => 'Kapcsolatfelvételi űrlap',
                'description' => 'Üzenetküldő űrlap az ingatlan részletes nézetben',
                'group' => 'Ingatlan nézet',
                'enabled' => true,
                'sort_order' => 4,
            ],

            // Kommunikáció
            [
                'key' => 'internal_messaging',
                'label' => 'Belső üzenetküldés',
                'description' => 'Felhasználók közötti belső üzenetküldő rendszer',
                'group' => 'Kommunikáció',
                'enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'email_notifications',
                'label' => 'Email értesítések',
                'description' => 'Értesítő emailek küldése új üzenetről, kedvencekről stb.',
                'group' => 'Kommunikáció',
                'enabled' => true,
                'sort_order' => 2,
            ],

            // AI funkciók
            [
                'key' => 'voice_chat',
                'label' => 'Hangalapú keresés',
                'description' => 'Hangalapú ingatlan kereső funkció',
                'group' => 'AI funkciók',
                'enabled' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'ai_description_generator',
                'label' => 'AI leírás generátor',
                'description' => 'Automatikus ingatlan leírás generálás mesterséges intelligenciával',
                'group' => 'AI funkciók',
                'enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'ai_title_generator',
                'label' => 'AI cím generátor',
                'description' => 'Automatikus hirdetés cím generálás mesterséges intelligenciával',
                'group' => 'AI funkciók',
                'enabled' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'photo_enhancement',
                'label' => 'AI fotó javítás',
                'description' => 'AI-alapú ingatlan fotó javítás és szépítés',
                'group' => 'AI funkciók',
                'enabled' => false,
                'sort_order' => 4,
            ],

            // Tartalom
            [
                'key' => 'blog_section',
                'label' => 'Blog szekció',
                'description' => 'Blog megjelenítése a nyitólapon és a blog oldalon',
                'group' => 'Tartalom',
                'enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'news_section',
                'label' => 'Hírek szekció',
                'description' => 'Hírek megjelenítése a nyitólapon és a hírek oldalon',
                'group' => 'Tartalom',
                'enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'newsletter_signup',
                'label' => 'Hírlevél feliratkozás',
                'description' => 'Hírlevél feliratkozási lehetőség a láblécben és a nyitólapon',
                'group' => 'Tartalom',
                'enabled' => true,
                'sort_order' => 3,
            ],

            // Felhasználói funkciók
            [
                'key' => 'google_login',
                'label' => 'Google bejelentkezés',
                'description' => 'Bejelentkezés és regisztráció Google fiókkal',
                'group' => 'Felhasználói funkciók',
                'enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'facebook_login',
                'label' => 'Facebook bejelentkezés',
                'description' => 'Bejelentkezés és regisztráció Facebook fiókkal',
                'group' => 'Felhasználói funkciók',
                'enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'forgot_password',
                'label' => 'Elfelejtett jelszó',
                'description' => 'Jelszó visszaállítás emailben küldött linkkel',
                'group' => 'Felhasználói funkciók',
                'enabled' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'user_registration',
                'label' => 'Felhasználó regisztráció',
                'description' => 'Új felhasználók regisztrációja',
                'group' => 'Felhasználói funkciók',
                'enabled' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'favorites',
                'label' => 'Kedvencek',
                'description' => 'Ingatlanok kedvencekhez adása és kedvencek lista',
                'group' => 'Felhasználói funkciók',
                'enabled' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($flags as $flag) {
            FeatureFlag::updateOrCreate(
                ['key' => $flag['key']],
                $flag
            );
        }
    }
}
