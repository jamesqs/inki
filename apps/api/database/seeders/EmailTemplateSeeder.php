<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baseStyle = '<style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #4CAF50; color: white; padding: 30px 20px; text-align: center; }
            .content { background-color: #f9f9f9; padding: 30px 20px; }
            .info-box { background-color: white; padding: 20px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #4CAF50; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            h1 { margin: 0; font-size: 24px; }
            h2 { color: #333; font-size: 20px; margin-top: 0; }
            p { margin: 10px 0; }
            strong { color: #333; }
        </style>';

        $templates = [
            [
                'key' => 'welcome',
                'name' => 'Üdvözlő email',
                'subject' => 'Üdvözlünk az Inki platformon!',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header">
            <h1>🎉 Üdvözlünk az Inki-n!</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Üdvözlünk az Inki ingatlan platformon! Örülünk, hogy csatlakoztál hozzánk.</p>
            <div class="info-box">
                <h2>Mit tehetsz most?</h2>
                <p>✓ Adj fel ingatlanokat gyorsan és egyszerűen</p>
                <p>✓ Böngészd a többi ingatlan hirdetést</p>
                <p>✓ Lépj kapcsolatba hirdetőkkel közvetlenül</p>
            </div>
            <p>Ha bármilyen kérdésed van, keress minket bizalommal!</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'user.first_name', 'user.last_name'],
                'description' => 'Ez az email kerül kiküldésre új felhasználó regisztrációjakor.',
                'is_active' => true,
            ],
            [
                'key' => 'estate_approved',
                'name' => 'Ingatlan jóváhagyva',
                'subject' => 'Ingatlan jóváhagyva: {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header">
            <h1>🎉 Gratulálunk!</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Örömmel értesítjük, hogy az ingatlana sikeresen jóváhagyásra került és most már látható a weboldalunkon!</p>
            <div class="info-box">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
            </div>
            <p>Az ingatlan mostantól elérhető a nyilvános keresési találatok között, és az érdeklődők kapcsolatba léphetnek Önnel.</p>
            <p>Köszönjük, hogy az Inki platformot választotta!</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'estate.price', 'estate.formatted_price', 'estate.description'],
                'description' => 'Ez az email kerül kiküldésre, amikor egy ingatlan jóváhagyásra kerül az admin által.',
                'is_active' => true,
            ],
            [
                'key' => 'estate_rejected',
                'name' => 'Ingatlan elutasítva',
                'subject' => 'Ingatlan elutasítva: {{estate.name}}',
                'content' => '<html><head><style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #f44336; color: white; padding: 30px 20px; text-align: center; }
            .content { background-color: #f9f9f9; padding: 30px 20px; }
            .info-box { background-color: white; padding: 20px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #f44336; }
            .reason-box { background-color: #fff3cd; border-left: 4px solid #ff9800; padding: 15px; margin: 20px 0; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            h1 { margin: 0; font-size: 24px; }
            h2 { color: #333; font-size: 20px; margin-top: 0; }
            h3 { color: #ff9800; margin-top: 0; }
            p { margin: 10px 0; }
            strong { color: #333; }
        </style></head><body>
    <div class="container">
        <div class="header">
            <h1>Ingatlan elutasítva</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Sajnálattal értesítjük, hogy az alábbi ingatlana elutasításra került:</p>
            <div class="info-box">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
            </div>
            <div class="reason-box">
                <h3>Elutasítás oka:</h3>
                <p>{{reason}}</p>
            </div>
            <p>Kérjük, módosítsa az ingatlant a visszajelzés alapján, és küldje be újra jóváhagyásra.</p>
            <p>Ha bármilyen kérdése van, keressen minket bizalommal!</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'estate.price', 'estate.formatted_price', 'reason'],
                'description' => 'Ez az email kerül kiküldésre, amikor egy ingatlan elutasításra kerül az admin által.',
                'is_active' => true,
            ],
            [
                'key' => 'estate_uploaded',
                'name' => 'Ingatlan feltöltve',
                'subject' => 'Ingatlan feltöltése sikeres: {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #2196F3;">
            <h1>✅ Sikeres feltöltés!</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Sikeresen feltöltötte az ingatlant a rendszerünkbe!</p>
            <div class="info-box" style="border-left-color: #2196F3;">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
            </div>
            <p>Az ingatlan most felülvizsgálatra vár. Miután adminisztrátoraink ellenőrizték, értesítjük Önt az eredményről.</p>
            <p>Ez általában 24-48 órát vesz igénybe.</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.id', 'estate.name', 'estate.price', 'estate.formatted_price'],
                'description' => 'Ez az email kerül kiküldésre, amikor egy felhasználó feltölt egy új ingatlant.',
                'is_active' => true,
            ],
            [
                'key' => 'estate_returned_to_draft',
                'name' => 'Ingatlan visszaküldve piszkozatba',
                'subject' => 'Ingatlan piszkozatba visszaküldve: {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #FF9800;">
            <h1>📝 Módosítás szükséges</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Az alábbi ingatlana piszkozat állapotba került visszaküldésre módosításra:</p>
            <div class="info-box" style="border-left-color: #FF9800;">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
            </div>
            <div class="reason-box">
                <h3>Visszaküldés oka:</h3>
                <p>{{reason}}</p>
            </div>
            <p>Kérjük, módosítsa az ingatlant, majd küldje be újra jóváhagyásra.</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'estate.price', 'estate.formatted_price', 'reason'],
                'description' => 'Ez az email kerül kiküldésre, amikor egy ingatlan visszakerül piszkozat állapotba.',
                'is_active' => true,
            ],
            [
                'key' => 'admin_estate_submitted',
                'name' => 'Admin - Új ingatlan felülvizsgálatra vár',
                'subject' => 'Új ingatlan felülvizsgálatra vár: {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #9C27B0;">
            <h1>🔔 Új ingatlan beküldve!</h1>
        </div>
        <div class="content">
            <p>Egy új ingatlan került beküldésre felülvizsgálatra:</p>
            <div class="info-box" style="border-left-color: #9C27B0;">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
                <p><strong>Felhasználó:</strong> {{user.name}} ({{user.email}})</p>
            </div>
            <p>Kérjük, tekintsd át az ingatlant az admin felületen.</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált admin értesítés.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'estate.price', 'estate.formatted_price'],
                'description' => 'Ez az email kerül kiküldésre az adminoknak, amikor új ingatlan érkezik felülvizsgálatra.',
                'is_active' => true,
            ],
            [
                'key' => 'admin_new_estate_published',
                'name' => 'Admin - Új ingatlan publikálva',
                'subject' => 'Új ingatlan publikálva: {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header">
            <h1>🏠 Új ingatlan a platformon!</h1>
        </div>
        <div class="content">
            <p>Egy új ingatlan került publikálásra a platformon:</p>
            <div class="info-box">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
                <p><strong>Felhasználó:</strong> {{user.name}}</p>
            </div>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált admin értesítés.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'estate.price', 'estate.formatted_price'],
                'description' => 'Ez az email kerül kiküldésre az adminoknak, amikor egy új ingatlan publikálásra kerül.',
                'is_active' => true,
            ],
            [
                'key' => 'password_reset',
                'name' => 'Jelszó visszaállítás',
                'subject' => 'Jelszó visszaállítási kérelem',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #607D8B;">
            <h1>🔒 Jelszó visszaállítás</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Jelszó visszaállítási kérelmet kaptunk a fiókodhoz. Ha nem te voltál, kérjük hagyd figyelmen kívül ezt az emailt.</p>
            <p>A jelszavad visszaállításához kattints az alábbi gombra:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{reset_url}}" style="display: inline-block; background: #607D8B; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">Jelszó visszaállítása</a>
            </div>
            <div class="info-box" style="border-left-color: #607D8B;">
                <p><strong>Biztonsági információk:</strong></p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Ez a link 60 percig érvényes</li>
                    <li>Ha nem te kezdeményezted a jelszó visszaállítást, figyelmen kívül hagyhatod ezt az emailt</li>
                    <li>Soha ne oszd meg a jelszavadat senkivel</li>
                </ul>
            </div>
            <p style="color: #777; font-size: 12px;">Ha a gomb nem működik, másold be ezt a linket a böngésződbe:<br>{{reset_url}}</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'reset_url'],
                'description' => 'Ez az email kerül kiküldésre, amikor egy felhasználó jelszó visszaállítást kér.',
                'is_active' => true,
            ],
            [
                'key' => 'photos_flagged',
                'name' => 'Fotók megjelölve',
                'subject' => 'Fotók megjelölve az ingatlanán: {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #FF5722;">
            <h1>⚠️ Figyelem - Fotó probléma!</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Az alábbi ingatlan néhány fotója megjelölésre került problémásként:</p>
            <div class="info-box" style="border-left-color: #FF5722;">
                <h2>{{estate.name}}</h2>
                <p><strong>Megjelölt fotók száma:</strong> {{flagged_photos}}</p>
            </div>
            <p>Kérjük, tekintsd át a fotókat és cseréld le őket megfelelő minőségű képekre.</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'flagged_photos'],
                'description' => 'Ez az email kerül kiküldésre, amikor fotók problémásként lesznek megjelölve.',
                'is_active' => true,
            ],
            [
                'key' => 'new_message_notification',
                'name' => 'Új üzenet értesítés',
                'subject' => 'Új üzeneted érkezett - {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #00BCD4;">
            <h1>💬 Új üzeneted érkezett!</h1>
        </div>
        <div class="content">
            <p>Kedves {{receiver.name}}!</p>
            <p><strong>{{sender.name}}</strong> üzenetet küldött neked az alábbi ingatlannal kapcsolatban:</p>
            <div class="info-box" style="border-left-color: #00BCD4;">
                <h2>{{estate.name}}</h2>
                <p><strong>Üzenet:</strong></p>
                <p style="background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0;">{{message_content}}</p>
            </div>
            <p><a href="{{message_url}}" style="display: inline-block; background: #00BCD4; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0;">Válaszolj az üzenetre</a></p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['receiver.name', 'receiver.email', 'sender.name', 'sender.email', 'estate.name', 'message_content', 'message_url'],
                'description' => 'Ez az email kerül kiküldésre, amikor valaki új üzenetet kap.',
                'is_active' => true,
            ],
            [
                'key' => 'estate_suggestions',
                'name' => 'Javaslatok a hirdetéshez',
                'subject' => 'Javaslatok a hirdetésedhez - {{estate.name}}',
                'content' => '<html><head>' . $baseStyle . '</head><body>
    <div class="container">
        <div class="header" style="background-color: #FF9800;">
            <h1>💡 Javaslatok a hirdetésedhez</h1>
        </div>
        <div class="content">
            <p>Kedves {{user.name}}!</p>
            <p>Megvizsgáltuk a hirdetésedet, és van néhány javaslatunk, amivel még jobbá teheted:</p>
            <div class="info-box" style="border-left-color: #FF9800;">
                <h2>{{estate.name}}</h2>
                <p><strong>Ár:</strong> {{estate.formatted_price}}</p>
            </div>
            <div style="background: #fff3e0; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #FF9800;">
                <h3 style="margin-top: 0; color: #E65100;">Javaslatunk:</h3>
                <p style="white-space: pre-wrap;">{{suggestions}}</p>
            </div>
            <p><strong>Fontos:</strong> A hirdetésed <strong>élő maradt</strong> és látható a platformon. Ezek csak javaslatok, hogy még jobb eredményt érj el!</p>
            <p>Ha kérdésed van, keress minket bizalommal!</p>
            <p>Üdvözlettel,<br>Az Inki Csapata</p>
        </div>
        <div class="footer">
            <p>Ez egy automatikusan generált email.</p>
        </div>
    </div>
</body></html>',
                'variables' => ['user.name', 'user.email', 'estate.name', 'estate.formatted_price', 'suggestions'],
                'description' => 'Ez az email kerül kiküldésre, amikor az admin javaslatokat küld a hirdetőnek (a hirdetés élő marad).',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::updateOrCreate(
                ['key' => $template['key']],
                $template
            );
        }

        $this->command->info('All ' . count($templates) . ' email templates seeded successfully!');
    }
}
