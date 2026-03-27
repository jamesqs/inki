<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Seeder;

class StaticPageSeeder extends Seeder
{
    public function run(): void
    {
        StaticPage::updateOrCreate(
            ['slug' => 'aszf'],
            [
                'title' => 'Általános Szerződési Feltételek',
                'content' => $this->getAszfContent(),
                'meta_title' => 'ÁSZF - Általános Szerződési Feltételek - Inki.hu',
                'meta_description' => 'Az inki.hu Általános Szerződési Feltételei. A szolgáltatás használatának jogi keretei és feltételei.',
                'effective_date' => '2025-12-01',
            ]
        );

        StaticPage::updateOrCreate(
            ['slug' => 'adatvedelmi-tajekoztato'],
            [
                'title' => 'Adatvédelmi Tájékoztató',
                'content' => '<p>Az adatvédelmi tájékoztató tartalma hamarosan elérhető lesz.</p>',
                'meta_title' => 'Adatvédelmi Tájékoztató - Inki.hu',
                'meta_description' => 'Az inki.hu adatvédelmi tájékoztatója.',
                'effective_date' => '2025-12-01',
            ]
        );
    }

    private function getAszfContent(): string
    {
        return <<<'HTML'
<h2>Szolgáltató adatai</h2>
<p><strong>Név:</strong> inki.hu Kft.</p>
<p><strong>Székhely:</strong> 7621 Pécs, Citrom utca 2–6.</p>
<p><strong>Cégjegyzékszám:</strong> 02-09-089084</p>
<p><strong>Adószám:</strong> 32847314-2-02</p>
<p><strong>E-mail:</strong> info@inki.hu</p>
<p><strong>Weboldal:</strong> https://inki.hu</p>

<h2>1. Általános rendelkezések</h2>
<p><strong>1.1.</strong> Jelen Általános Szerződési Feltételek (továbbiakban: ÁSZF) az inki.hu internetes oldalon (a továbbiakban: Portál) keresztül elérhető ingatlanhirdetési szolgáltatás igénybevételének feltételeit tartalmazza, összhangban a 2001. évi CVIII. törvény („Eker. tv.") az elektronikus kereskedelmi szolgáltatások egyes kérdéseiről című jogszabállyal.</p>
<p><strong>1.2.</strong> A szolgáltatás igénybevétele ingyenes, de a Portál fenntartja a jogot arra, hogy a jövőben fizetős szolgáltatásokat vezessen be, az Eker. tv. 5. § (2) bekezdése szerint megfelelő előzetes tájékoztatás mellett.</p>
<p><strong>1.3.</strong> A szolgáltatás igénybevételével a Felhasználó elfogadja az ÁSZF rendelkezéseit, mely szerződés az Eker. tv. 5. § (1) bekezdése szerinti elektronikus úton megkötött szerződésnek minősül.</p>

<h2>2. A szolgáltatás tárgya</h2>
<p><strong>2.1.</strong> A Portál lehetőséget biztosít természetes és jogi személyek számára, hogy ingatlanhirdetéseket töltsenek fel, módosítsanak és töröljenek.</p>
<p><strong>2.2.</strong> Az Üzemeltető kizárólag technikai közvetítő szolgáltató (Eker. tv. 7. §), nem vesz részt az adásvételben vagy bérleti jogviszonyban, és nem vállal felelősséget a hirdetések tartalmáért vagy a felek közötti megállapodásokért.</p>

<h2>3. Felhasználói kötelezettségek</h2>
<p><strong>3.1.</strong> A Felhasználó köteles valós, pontos és jogszerű adatokat megadni.</p>
<p><strong>3.2.</strong> Tilos:</p>
<ul>
<li>hamis, megtévesztő, vagy másokat sértő tartalmat közzétenni,</li>
<li>szerzői jogot, személyiségi jogot vagy adatvédelmi szabályokat sértő képeket, szövegeket feltölteni (1999. évi LXXVI. törvény – Szjt.),</li>
<li>a szolgáltatást visszaélésre, spamre, reklámra vagy bármilyen jogellenes célra használni (2008. évi XLVIII. törvény – Gazdasági reklámtevékenységről szóló törvény).</li>
</ul>
<p><strong>3.3.</strong> A Felhasználó teljes mértékben felelősséggel tartozik az általa feltöltött tartalomért.</p>

<h2>4. Az Üzemeltető jogai és felelősségkorlátozása</h2>
<p><strong>4.1.</strong> Az Üzemeltető jogosult bármikor, indokolás nélkül:</p>
<ul>
<li>a hirdetéseket előzetes értesítés nélkül eltávolítani,</li>
<li>a felhasználói fiókot korlátozni vagy törölni, ha jogellenes vagy rosszhiszemű használatot észlel (Eker. tv. 7. § (3)).</li>
</ul>
<p><strong>4.2.</strong> Az Üzemeltető nem vállal felelősséget a hirdetések valóságtartalmáért, pontosságáért, a felek közötti jogviszonyokért, illetve az abból eredő károkért, kivéve, ha a kárt szándékos vagy súlyosan gondatlan magatartásával okozta (Polgári Törvénykönyv – 2013. évi V. törvény, 6:519. §).</p>
<p><strong>4.3.</strong> Az Üzemeltető jogosult az oldalt bármikor módosítani, szüneteltetni vagy megszüntetni.</p>

<h2>5. Adatvédelem</h2>
<p><strong>5.1.</strong> Az Üzemeltető a Felhasználók személyes adatait a hatályos (EU) 2016/679 Általános Adatvédelmi Rendelet (GDPR), valamint a 2011. évi CXII. törvény („Info tv.") rendelkezéseinek megfelelően kezeli.</p>
<p><strong>5.2.</strong> Az adatkezelés részletes feltételeit az Adatkezelési Tájékoztató tartalmazza, amely elérhető a Portálon.</p>

<h2>6. Szerzői jog</h2>
<p><strong>6.1.</strong> A Portálon található tartalom, elrendezés és grafikai elemek szerzői jogvédelem alatt állnak a 1999. évi LXXVI. törvény (Szjt.) alapján.</p>
<p><strong>6.2.</strong> A Felhasználó kizárólag saját hirdetései tartalmát használhatja újra; a Portál egyéb részei kizárólag az Üzemeltető előzetes, írásbeli engedélyével másolhatók vagy publikálhatók.</p>

<h2>7. Jogérvényesítés és felelősség</h2>
<p><strong>7.1.</strong> Az Üzemeltetőt a rosszhiszemű vagy jogellenes hirdetővel szemben megilleti a jog:</p>
<ul>
<li>a hirdetés és a felhasználói fiók törlésére,</li>
<li>a kárigény érvényesítésére (Ptk. 6:518. § és 6:519. §),</li>
<li>a hatóságok (pl. NAIH, NMHH, rendőrség) értesítésére.</li>
</ul>
<p><strong>7.2.</strong> A Felhasználó köteles megtéríteni az Üzemeltetőnek okozott minden kárt, amely a jogellenes vagy rosszhiszemű használatból ered.</p>

<h2>8. Záró rendelkezések</h2>
<p><strong>8.1.</strong> Az ÁSZF-re a magyar jog az irányadó.</p>
<p><strong>8.2.</strong> Felek jogvitáik esetén a Pécsi Járásbíróság kizárólagos illetékességét kötik ki (Pp. – 2016. évi CXXX. törvény 26. §).</p>
<p><strong>8.3.</strong> Az Üzemeltető fenntartja a jogot az ÁSZF egyoldalú módosítására; a változásokról a Felhasználókat a Portálon keresztül tájékoztatja (Eker. tv. 5. § (2)).</p>

<h2>9. A Szolgáltató és a Felhasználó kötelezettségei</h2>

<h3>9.1. A Szolgáltató kötelezettségei és garanciái</h3>
<p><strong>a)</strong> Az Üzemeltető, mint az inki.hu online ingatlanhirdetési portál szolgáltatója, garantálja, hogy a szolgáltatás igénybevétele a Felhasználók számára ingyenes, és sem a hirdetés feladásakor, sem utólag nem számít fel díjat vagy rejtett költséget.</p>
<p><strong>b)</strong> Az Üzemeltető kijelenti, hogy székhelye Pécsett található, és elérhető ügyfélszolgálattal rendelkezik, amely a Felhasználók megkereséseit elektronikus úton és szükség esetén személyesen is fogadja.</p>
<p><strong>c)</strong> Az Üzemeltető vállalja, hogy a Felhasználók személyes adatait a GDPR és az Info tv. rendelkezéseinek megfelelően kezeli. A személyes adatok harmadik fél részére kizárólag a Felhasználó előzetes hozzájárulásával, kizárólag fejlesztési vagy szolgáltatásfejlesztési célra adhatók át.</p>
<p><strong>d)</strong> Az Üzemeltető 2025-ben indította el a inki.hu portált kifejezetten ingatlanhirdetők számára, és fenntartja azt ingyenes szolgáltatásként.</p>

<h3>9.2. A Felhasználó kötelezettségei</h3>
<p><strong>a)</strong> A Felhasználó köteles kizárólag valós ingatlant, valós áron hirdetni. A hirdetésben szereplő adatok, képek és információk valódiságáért, valamint jogszerűségéért teljes felelősséggel tartozik (Ptk. 6:519. §).</p>
<p><strong>b)</strong> A Felhasználó több, egymástól különböző ingatlant is hirdethet a Portálon. Ugyanazon ingatlanról azonban egyszerre csak egy aktív hirdetés lehet elérhető. Azonos ingatlanra vonatkozó párhuzamos hirdetések közzététele nem megengedett; új hirdetés csak az előző törlését követően tehető közzé.</p>
<p><strong>c)</strong> A hirdetéshez feltöltött képeknek kizárólag az adott ingatlant kell ábrázolniuk.</p>
<p>Tilos olyan képeket feltölteni, amelyek:</p>
<ul>
<li>nem az adott ingatlant mutatják,</li>
<li>fotómontázst, logót, linket, vízjelet vagy bármilyen kapcsolatfelvételi információt tartalmaznak,</li>
<li>harmadik személy szerzői jogait (Szjt. 16. §), személyiségi vagy adatvédelmi jogait sértik (Ptk. 2:43. § és GDPR).</li>
</ul>
<p><strong>d)</strong> A Felhasználó köteles tartózkodni minden olyan magatartástól, amely a Portál működését akadályozza, sérti az Üzemeltető jogait, vagy más Felhasználók érdekeit veszélyezteti.</p>
<p><strong>e)</strong> Az Üzemeltető fenntartja a jogot, hogy az ÁSZF megsértése esetén a Felhasználó hirdetését előzetes figyelmeztetés nélkül törölje, fiókját ideiglenesen vagy véglegesen letiltsa, illetve jogsértés esetén hatósági eljárást kezdeményezzen vagy kártérítési igényt érvényesítsen (Ptk. 6:518–6:520. §).</p>

<h3>9.3. Felelősség kizárása</h3>
<p><strong>a)</strong> Az Üzemeltető nem vállal felelősséget a hirdetések valóságtartalmáért, pontosságáért, valamint a Felhasználók közötti megállapodásokból eredő károkért vagy vitákért.</p>
<p><strong>b)</strong> Az Üzemeltető kizárólag technikai közvetítő szerepet tölt be az Eker. tv. 7. § (1) bekezdése alapján, és nem válik szerződő félként az adásvételi, bérleti vagy egyéb jogviszonyok részévé.</p>
<p><strong>c)</strong> A Portál használatából eredő bármilyen kárért a Felhasználó kizárólag maga felel, kivéve, ha az Üzemeltető szándékos vagy súlyosan gondatlan magatartásával okozta azt (Ptk. 6:519. §).</p>

<p><strong>Fontos tudnivaló:</strong> Az ÁSZF elfogadásával Ön tudomásul veszi, hogy a szolgáltatás igénybevétele során kötelező a valós adatok megadása, és teljes felelősséggel tartozik a feltöltött tartalmakért. Jogsértés esetén az Üzemeltető jogosult a hirdetés azonnali törlésére és jogi lépések megtételére.</p>
HTML;
    }
}
