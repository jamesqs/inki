<?php

namespace App\Console\Commands;

use App\Modules\Counties\Models\County;
use App\Modules\Locations\Models\Location;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixLocationCounties extends Command
{
    protected $signature = 'locations:fix-counties {--dry-run : Show changes without applying them}';
    protected $description = 'Fix county assignments for locations based on known city-county mappings';

    // Hungarian cities/towns mapped to their correct county names
    private array $cityToCounty = [
        // Budapest -> Pest
        'Budapest' => 'Pest',

        // Baranya megye
        'Pécs' => 'Baranya',
        'Mohács' => 'Baranya',
        'Komló' => 'Baranya',
        'Szigetvár' => 'Baranya',
        'Siklós' => 'Baranya',
        'Harkány' => 'Baranya',
        'Pellérd' => 'Baranya',
        'Kozármisleny' => 'Baranya',
        'Bóly' => 'Baranya',
        'Villány' => 'Baranya',
        'Szentlőrinc' => 'Baranya',
        'Cserkút' => 'Baranya',
        'Orfű' => 'Baranya',
        'Abaliget' => 'Baranya',
        'Szőke' => 'Baranya',
        'Mecseknádasd' => 'Baranya',
        'Belvárdgyula' => 'Baranya',
        'Kővágószőlős' => 'Baranya',
        'Bükkösd' => 'Baranya',
        'Kisasszonyfa' => 'Baranya',
        'Mánfa' => 'Baranya',
        'Palotabozsok' => 'Baranya',
        'Szajk' => 'Baranya',
        'Apátvarasd' => 'Baranya',
        'Dunaszekcső' => 'Baranya',

        // Somogy megye (Balaton dél)
        'Kaposvár' => 'Somogy',
        'Siófok' => 'Somogy',
        'Zamárdi' => 'Somogy',
        'Balatonföldvár' => 'Somogy',
        'Balatonszárszó' => 'Somogy',
        'Balatonlelle' => 'Somogy',
        'Balatonboglár' => 'Somogy',
        'Fonyód' => 'Somogy',
        'Marcali' => 'Somogy',
        'Nagyatád' => 'Somogy',
        'Barcs' => 'Somogy',
        'Tab' => 'Somogy',
        'Balatonszemes' => 'Somogy',
        'Szántód' => 'Somogy',
        'Balatonszabadi' => 'Somogy',
        'Kéthely' => 'Somogy',
        'Balatonberény' => 'Somogy',
        'Csombárd' => 'Somogy',
        'Darány' => 'Somogy',
        'Csömend' => 'Somogy',
        'Lad' => 'Somogy',
        'Balatonmáriafürdő' => 'Somogy',
        'Szőlősgyörök' => 'Somogy',
        'Homokszentgyörgy' => 'Somogy',
        'Potony' => 'Somogy',
        'Igal' => 'Somogy',
        'Somogyszentpál' => 'Somogy',

        // Veszprém megye (Balaton észak)
        'Veszprém' => 'Veszprém',
        'Balatonfüred' => 'Veszprém',
        'Balatonalmádi' => 'Veszprém',
        'Tihany' => 'Veszprém',
        'Csopak' => 'Veszprém',
        'Alsóörs' => 'Veszprém',
        'Balatonkenese' => 'Veszprém',
        'Révfülöp' => 'Veszprém',
        'Badacsonytomaj' => 'Veszprém',
        'Badacsony' => 'Veszprém',
        'Tapolca' => 'Veszprém',
        'Pápa' => 'Veszprém',
        'Ajka' => 'Veszprém',
        'Várpalota' => 'Veszprém',
        'Zirc' => 'Veszprém',
        'Herend' => 'Veszprém',
        'Balaton­fűzfő' => 'Veszprém',
        'Balatonfűzfő' => 'Veszprém',
        'Pápasalamon' => 'Veszprém',
        'Csetény' => 'Veszprém',
        'Nagyvázsony' => 'Veszprém',
        'Bakonybél' => 'Veszprém',
        'Balatonakali' => 'Veszprém',
        'Szentkirályszabadja' => 'Veszprém',
        'Eplény' => 'Veszprém',
        'Balatonvilágos' => 'Veszprém',
        'Béb' => 'Veszprém',
        'Vaszar' => 'Veszprém',

        // Zala megye (Balaton nyugat)
        'Zalaegerszeg' => 'Zala',
        'Nagykanizsa' => 'Zala',
        'Keszthely' => 'Zala',
        'Hévíz' => 'Zala',
        'Zalakaros' => 'Zala',
        'Lenti' => 'Zala',
        'Letenye' => 'Zala',
        'Zalaszentgrót' => 'Zala',
        'Gyenesdiás' => 'Zala',
        'Vonyarcvashegy' => 'Zala',
        'Balatongyörök' => 'Zala',
        'Cserszegtomaj' => 'Zala',
        'Miháld' => 'Zala',
        'Bázakerettye' => 'Zala',
        'Egervár' => 'Zala',
        'Molnári' => 'Zala',
        'Zalavár' => 'Zala',
        'Bánokszentgyörgy' => 'Zala',
        'Alsópáhok' => 'Zala',
        'Nagykapornak' => 'Zala',
        'Csömödér' => 'Zala',
        'Felsőrajk' => 'Zala',
        'Alsórajk' => 'Zala',
        'Gosztola' => 'Zala',
        'Galambok' => 'Zala',
        'Páka' => 'Zala',
        'Hahót' => 'Zala',
        'Orosztony' => 'Zala',

        // Pest megye
        'Érd' => 'Pest',
        'Budaörs' => 'Pest',
        'Dunakeszi' => 'Pest',
        'Szentendre' => 'Pest',
        'Gödöllő' => 'Pest',
        'Vác' => 'Pest',
        'Szigetszentmiklós' => 'Pest',
        'Gyál' => 'Pest',
        'Vecsés' => 'Pest',
        'Fót' => 'Pest',
        'Törökbálint' => 'Pest',
        'Pomáz' => 'Pest',
        'Százhalombatta' => 'Pest',
        'Budakeszi' => 'Pest',
        'Nagykőrös' => 'Pest',
        'Cegléd' => 'Pest',
        'Monor' => 'Pest',
        'Ócsa' => 'Pest',
        'Dabas' => 'Pest',
        'Pilis' => 'Pest',
        'Albertirsa' => 'Pest',
        'Üllő' => 'Pest',
        'Maglód' => 'Pest',
        'Ecser' => 'Pest',
        'Nagytarcsa' => 'Pest',
        'Kistarcsa' => 'Pest',
        'Isaszeg' => 'Pest',
        'Pécel' => 'Pest',
        'Dunaharaszti' => 'Pest',
        'Taksony' => 'Pest',
        'Halásztelek' => 'Pest',
        'Diósd' => 'Pest',
        'Tárnok' => 'Pest',
        'Sóskút' => 'Pest',
        'Pusztazámor' => 'Pest',
        'Biatorbágy' => 'Pest',
        'Zsámbék' => 'Pest',
        'Piliscsaba' => 'Pest',
        'Pilisvörösvár' => 'Pest',
        'Solymár' => 'Pest',
        'Nagykovácsi' => 'Pest',
        'Telki' => 'Pest',
        'Páty' => 'Pest',
        'Leányfalu' => 'Pest',
        'Tahitótfalu' => 'Pest',
        'Visegrád' => 'Pest',
        'Göd' => 'Pest',
        'Sződ' => 'Pest',
        'Csömör' => 'Pest',
        'Kerepes' => 'Pest',
        'Szada' => 'Pest',
        'Vácrátót' => 'Pest',
        'Veresegyház' => 'Pest',
        'Tököl' => 'Pest',
        'Erdőkertes' => 'Pest',
        'Szigethalom' => 'Pest',
        'Rákeve' => 'Pest',
        'Rákóczifalva' => 'Pest',
        'Pócsmegyer' => 'Pest',
        'Gyömrő' => 'Pest',
        'Dunavarsány' => 'Pest',
        'Újlengyel' => 'Pest',
        'Kóka' => 'Pest',
        'Délegyháza' => 'Pest',
        'Perbál' => 'Pest',
        'Tápióság' => 'Pest',
        'Tóalmás' => 'Pest',
        'Budakalász' => 'Pest',
        'Tápiógyörgye' => 'Pest',
        'Gomba' => 'Pest',
        'Bugyi' => 'Pest',
        'Nagykáta' => 'Pest',
        'Őrbottyán' => 'Pest',
        'Herceghalom' => 'Pest',
        'Csemő' => 'Pest',
        'Tápiószentmárton' => 'Pest',
        'Sülysáp' => 'Pest',
        'Jászkarajenő' => 'Pest',
        'Kisoroszi' => 'Pest',
        'Táborfalva' => 'Pest',
        'Csévharaszt' => 'Pest',
        'Kiskunlacháza' => 'Pest',
        'Abony' => 'Pest',
        'Makád' => 'Pest',
        'Kosd' => 'Pest',
        'Farmos' => 'Pest',
        'Tápiószele' => 'Pest',
        'Alsópetény' => 'Pest',
        'Ráckeve' => 'Pest',
        'Tatárszentgyörgy' => 'Pest',

        // Fejér megye
        'Székesfehérvár' => 'Fejér',
        'Dunaújváros' => 'Fejér',
        'Mór' => 'Fejér',
        'Bicske' => 'Fejér',
        'Gárdony' => 'Fejér',
        'Velence' => 'Fejér',
        'Agárd' => 'Fejér',
        'Martonvásár' => 'Fejér',
        'Pusztaszabolcs' => 'Fejér',
        'Sárbogárd' => 'Fejér',
        'Enying' => 'Fejér',
        'Vértésboglár' => 'Fejér',
        'Iszkaszentgyörgy' => 'Fejér',
        'Bodajk' => 'Fejér',
        'Iváncsa' => 'Fejér',
        'Tordas' => 'Fejér',
        'Perkáta' => 'Fejér',
        'Kulcs' => 'Fejér',
        'Polgárdi' => 'Fejér',
        'Fehérvárcsurgó' => 'Fejér',
        'Etyek' => 'Fejér',

        // Tolna megye
        'Szekszárd' => 'Tolna',
        'Paks' => 'Tolna',
        'Dombóvár' => 'Tolna',
        'Bonyhád' => 'Tolna',
        'Tamási' => 'Tolna',
        'Tolna' => 'Tolna',
        'Bedegkér' => 'Tolna',
        'Alsónyék' => 'Tolna',
        'Fácánkert' => 'Tolna',
        'Miszla' => 'Tolna',
        'Pusztahencse' => 'Tolna',
        'Dunaföldvár' => 'Tolna',

        // Győr-Moson-Sopron megye
        'Győr' => 'Győr-Moson-Sopron',
        'Sopron' => 'Győr-Moson-Sopron',
        'Mosonmagyaróvár' => 'Győr-Moson-Sopron',
        'Kapuvár' => 'Győr-Moson-Sopron',
        'Csorna' => 'Győr-Moson-Sopron',
        'Fertőd' => 'Győr-Moson-Sopron',
        'Fertőrákos' => 'Győr-Moson-Sopron',
        'Pannonhalma' => 'Győr-Moson-Sopron',
        'Győrújbarát' => 'Győr-Moson-Sopron',
        'Harka' => 'Győr-Moson-Sopron',
        'Dör' => 'Győr-Moson-Sopron',
        'Kópháza' => 'Győr-Moson-Sopron',
        'Kóny' => 'Győr-Moson-Sopron',
        'Mezőörs' => 'Győr-Moson-Sopron',
        'Tét' => 'Győr-Moson-Sopron',
        'Hegyeshalom' => 'Győr-Moson-Sopron',
        'Sarród' => 'Győr-Moson-Sopron',
        'Győrság' => 'Győr-Moson-Sopron',

        // Komárom-Esztergom megye
        'Tatabánya' => 'Komárom-Esztergom',
        'Esztergom' => 'Komárom-Esztergom',
        'Komárom' => 'Komárom-Esztergom',
        'Oroszlány' => 'Komárom-Esztergom',
        'Tata' => 'Komárom-Esztergom',
        'Dorog' => 'Komárom-Esztergom',
        'Kisbér' => 'Komárom-Esztergom',
        'Nyergesújfalu' => 'Komárom-Esztergom',
        'Lábatlan' => 'Komárom-Esztergom',
        'Kesztölc' => 'Komárom-Esztergom',
        'Vértesszőlős' => 'Komárom-Esztergom',
        'Mogyorósbánya' => 'Komárom-Esztergom',
        'Süttő' => 'Komárom-Esztergom',
        'Annavölgy' => 'Komárom-Esztergom',
        'Tát' => 'Komárom-Esztergom',
        'Dunaalmás' => 'Komárom-Esztergom',
        'Áts' => 'Komárom-Esztergom',
        'Ács' => 'Komárom-Esztergom',

        // Vas megye
        'Szombathely' => 'Vas',
        'Körmend' => 'Vas',
        'Sárvár' => 'Vas',
        'Szentgotthárd' => 'Vas',
        'Kőszeg' => 'Vas',
        'Celldömölk' => 'Vas',
        'Vasvár' => 'Vas',
        'Vashosszúfalu' => 'Vas',
        'Borgáta' => 'Vas',
        'Bük' => 'Vas',
        'Kőszegpaty' => 'Vas',
        'Jék' => 'Vas',
        'Felsőszölnök' => 'Vas',
        'Apátistvánfalva' => 'Vas',
        'Csákánydoroszló' => 'Vas',
        'Kemenessömjén' => 'Vas',
        'Ják' => 'Vas',

        // Borsod-Abaúj-Zemplén megye
        'Miskolc' => 'Borsod-Abaúj-Zemplén',
        'Kazincbarcika' => 'Borsod-Abaúj-Zemplén',
        'Ózd' => 'Borsod-Abaúj-Zemplén',
        'Tiszaújváros' => 'Borsod-Abaúj-Zemplén',
        'Mezőkövesd' => 'Borsod-Abaúj-Zemplén',
        'Sátoraljaújhely' => 'Borsod-Abaúj-Zemplén',
        'Szerencs' => 'Borsod-Abaúj-Zemplén',
        'Tokaj' => 'Borsod-Abaúj-Zemplén',
        'Sárospatak' => 'Borsod-Abaúj-Zemplén',
        'Lillafüred' => 'Borsod-Abaúj-Zemplén',
        'Sajóbábony' => 'Borsod-Abaúj-Zemplén',
        'Felsőzsolca' => 'Borsod-Abaúj-Zemplén',
        'Borsodnádasd' => 'Borsod-Abaúj-Zemplén',
        'Forró' => 'Borsod-Abaúj-Zemplén',
        'Szentistván' => 'Borsod-Abaúj-Zemplén',
        'Dédestapolcsány' => 'Borsod-Abaúj-Zemplén',
        'Múcsony' => 'Borsod-Abaúj-Zemplén',
        'Nyékládháza' => 'Borsod-Abaúj-Zemplén',
        'Felsőnyárád' => 'Borsod-Abaúj-Zemplén',
        'Vadna' => 'Borsod-Abaúj-Zemplén',
        'Rakacaszend' => 'Borsod-Abaúj-Zemplén',
        'Sajóvelezd' => 'Borsod-Abaúj-Zemplén',
        'Tarcal' => 'Borsod-Abaúj-Zemplén',
        'Sárazsadány' => 'Borsod-Abaúj-Zemplén',
        'Bodrogkisfalud' => 'Borsod-Abaúj-Zemplén',
        'Ragály' => 'Borsod-Abaúj-Zemplén',
        'Újcsanálos' => 'Borsod-Abaúj-Zemplén',
        'Szirmabesenyő' => 'Borsod-Abaúj-Zemplén',
        'Edelény' => 'Borsod-Abaúj-Zemplén',
        'Hernádkak' => 'Borsod-Abaúj-Zemplén',
        'Nagybarca' => 'Borsod-Abaúj-Zemplén',
        'Sajóivánka' => 'Borsod-Abaúj-Zemplén',
        'Izsófalva' => 'Borsod-Abaúj-Zemplén',
        'Szendrő' => 'Borsod-Abaúj-Zemplén',
        'Szuhakálló' => 'Borsod-Abaúj-Zemplén',
        'Berente' => 'Borsod-Abaúj-Zemplén',
        'Parasznya' => 'Borsod-Abaúj-Zemplén',
        'Kurityán' => 'Borsod-Abaúj-Zemplén',
        'Mezőcsát' => 'Borsod-Abaúj-Zemplén',
        'Rudolftelep' => 'Borsod-Abaúj-Zemplén',
        'Felsőkelecsény' => 'Borsod-Abaúj-Zemplén',
        'Kistokaj' => 'Borsod-Abaúj-Zemplén',
        'Tardona' => 'Borsod-Abaúj-Zemplén',
        'Emőd' => 'Borsod-Abaúj-Zemplén',
        'Meszes' => 'Borsod-Abaúj-Zemplén',
        'Abaújszántó' => 'Borsod-Abaúj-Zemplén',

        // Heves megye
        'Eger' => 'Heves',
        'Gyöngyös' => 'Heves',
        'Hatvan' => 'Heves',
        'Heves' => 'Heves',
        'Füzesabony' => 'Heves',
        'Mátraderecske' => 'Heves',
        'Parádfürdő' => 'Heves',
        'Parád' => 'Heves',
        'Sirok' => 'Heves',
        'Verpelét' => 'Heves',
        'Hort' => 'Heves',
        'Tarnaszentmária' => 'Heves',
        'Feldebrő' => 'Heves',
        'Ecséd' => 'Heves',
        'Besnyő' => 'Heves',
        'Hevesvezekény' => 'Heves',
        'Mátraballa' => 'Heves',
        'Tófalu' => 'Heves',
        'Mátraszentimre' => 'Heves',
        'Sarud' => 'Heves',
        'Erdőtelek' => 'Heves',
        'Maklár' => 'Heves',
        'Demjén' => 'Heves',
        'Ludas' => 'Heves',
        'Abasár' => 'Heves',
        'Vécs' => 'Heves',
        'Markaz' => 'Heves',
        'Pétervására' => 'Heves',
        'Felsőtárkány' => 'Heves',
        'Aldebrő' => 'Heves',
        'Tarnaméra' => 'Heves',
        'Bekölce' => 'Heves',
        'Visznek' => 'Heves',

        // Nógrád megye
        'Salgótarján' => 'Nógrád',
        'Balassagyarmat' => 'Nógrád',
        'Pásztó' => 'Nógrád',
        'Bátonyterenye' => 'Nógrád',
        'Rétság' => 'Nógrád',
        'Szécsény' => 'Nógrád',
        'Hollókő' => 'Nógrád',
        'Endrefalva' => 'Nógrád',
        'Mátranovák' => 'Nógrád',
        'Berkenye' => 'Nógrád',
        'Csesztve' => 'Nógrád',

        // Hajdú-Bihar megye
        'Debrecen' => 'Hajdú-Bihar',
        'Hajdúszoboszló' => 'Hajdú-Bihar',
        'Hajdúböszörmény' => 'Hajdú-Bihar',
        'Balmazújváros' => 'Hajdú-Bihar',
        'Berettyóújfalu' => 'Hajdú-Bihar',
        'Hajdúnánás' => 'Hajdú-Bihar',
        'Püspökladány' => 'Hajdú-Bihar',
        'Nádudvar' => 'Hajdú-Bihar',
        'Hajdúhadház' => 'Hajdú-Bihar',
        'Hajdúsámson' => 'Hajdú-Bihar',
        'Derecske' => 'Hajdú-Bihar',
        'Tiszacsege' => 'Hajdú-Bihar',
        'Kaba' => 'Hajdú-Bihar',
        'Hosszúpályi' => 'Hajdú-Bihar',
        'Nagyhegyes' => 'Hajdú-Bihar',

        // Szabolcs-Szatmár-Bereg megye
        'Nyíregyháza' => 'Szabolcs-Szatmár-Bereg',
        'Kisvárda' => 'Szabolcs-Szatmár-Bereg',
        'Mátészalka' => 'Szabolcs-Szatmár-Bereg',
        'Nyírbátor' => 'Szabolcs-Szatmár-Bereg',
        'Fehérgyarmat' => 'Szabolcs-Szatmár-Bereg',
        'Vásárosnamény' => 'Szabolcs-Szatmár-Bereg',
        'Tiszavasvári' => 'Szabolcs-Szatmár-Bereg',
        'Csenger' => 'Szabolcs-Szatmár-Bereg',
        'Záhony' => 'Szabolcs-Szatmár-Bereg',
        'Nyírtelek' => 'Szabolcs-Szatmár-Bereg',
        'Buj' => 'Szabolcs-Szatmár-Bereg',
        'Máriapócs' => 'Szabolcs-Szatmár-Bereg',
        'Tyukod' => 'Szabolcs-Szatmár-Bereg',
        'Balsa' => 'Szabolcs-Szatmár-Bereg',
        'Nyírbogdány' => 'Szabolcs-Szatmár-Bereg',
        'Kállósemjén' => 'Szabolcs-Szatmár-Bereg',
        'Hodász' => 'Szabolcs-Szatmár-Bereg',

        // Jász-Nagykun-Szolnok megye
        'Szolnok' => 'Jász-Nagykun-Szolnok',
        'Jászberény' => 'Jász-Nagykun-Szolnok',
        'Karcag' => 'Jász-Nagykun-Szolnok',
        'Mezőtúr' => 'Jász-Nagykun-Szolnok',
        'Törökszentmiklós' => 'Jász-Nagykun-Szolnok',
        'Kisújszállás' => 'Jász-Nagykun-Szolnok',
        'Tiszafüred' => 'Jász-Nagykun-Szolnok',
        'Kunszentmárton' => 'Jász-Nagykun-Szolnok',
        'Túrkeve' => 'Jász-Nagykun-Szolnok',
        'Abádszalók' => 'Jász-Nagykun-Szolnok',
        'Tiszaföldvár' => 'Jász-Nagykun-Szolnok',
        'Tószeg' => 'Jász-Nagykun-Szolnok',
        'Tiszaderzs' => 'Jász-Nagykun-Szolnok',
        'Újszász' => 'Jász-Nagykun-Szolnok',
        'Kunhegyes' => 'Jász-Nagykun-Szolnok',
        'Tiszaszentimre' => 'Jász-Nagykun-Szolnok',
        'Tiszaroff' => 'Jász-Nagykun-Szolnok',
        'Tiszajenő' => 'Jász-Nagykun-Szolnok',
        'Rákóczifalva' => 'Jász-Nagykun-Szolnok',
        'Kunmadaras' => 'Jász-Nagykun-Szolnok',

        // Békés megye
        'Békéscsaba' => 'Békés',
        'Gyula' => 'Békés',
        'Orosháza' => 'Békés',
        'Békés' => 'Békés',
        'Szarvas' => 'Békés',
        'Gyomaendrőd' => 'Békés',
        'Mezőkovácsháza' => 'Békés',
        'Szeghalom' => 'Békés',
        'Battonya' => 'Békés',
        'Mezőhegyes' => 'Békés',
        'Szabadkígyós' => 'Békés',
        'Ecsegfalva' => 'Békés',
        'Végegyháza' => 'Békés',
        'Csanádapáca' => 'Békés',
        'Mezőberény' => 'Békés',
        'Sarkad' => 'Békés',
        'Vésztő' => 'Békés',

        // Csongrád-Csanád megye
        'Szeged' => 'Csongrád-Csanád',
        'Hódmezővásárhely' => 'Csongrád-Csanád',
        'Szentes' => 'Csongrád-Csanád',
        'Makó' => 'Csongrád-Csanád',
        'Csongrád' => 'Csongrád-Csanád',
        'Mórahalom' => 'Csongrád-Csanád',
        'Kistelek' => 'Csongrád-Csanád',
        'Mindszent' => 'Csongrád-Csanád',
        'Maroslele' => 'Csongrád-Csanád',
        'Kiszombor' => 'Csongrád-Csanád',
        'Szatymaz' => 'Csongrád-Csanád',
        'Csanádpalota' => 'Csongrád-Csanád',
        'Domaszék' => 'Csongrád-Csanád',

        // Bács-Kiskun megye (the real ones)
        'Kecskemét' => 'Bács-Kiskun',
        'Baja' => 'Bács-Kiskun',
        'Kiskunfélegyháza' => 'Bács-Kiskun',
        'Kalocsa' => 'Bács-Kiskun',
        'Kiskunhalas' => 'Bács-Kiskun',
        'Kiskunmajsa' => 'Bács-Kiskun',
        'Lajosmizse' => 'Bács-Kiskun',
        'Tiszakécske' => 'Bács-Kiskun',
        'Bácsalmás' => 'Bács-Kiskun',
        'Kiskőrös' => 'Bács-Kiskun',
        'Soltvadkert' => 'Bács-Kiskun',
        'Kecel' => 'Bács-Kiskun',
        'Kunszentmiklós' => 'Bács-Kiskun',
        'Szabadszállás' => 'Bács-Kiskun',
        'Dunavecse' => 'Bács-Kiskun',
        'Apostag' => 'Bács-Kiskun',
        'Ágasegyháza' => 'Bács-Kiskun',
        'Akasztó' => 'Bács-Kiskun',
    ];

    // Prefix patterns for county matching
    private array $prefixToCounty = [
        // Borsod-Abaúj-Zemplén patterns
        'Abaúj' => 'Borsod-Abaúj-Zemplén',
        'Sajó' => 'Borsod-Abaúj-Zemplén',
        'Hernád' => 'Borsod-Abaúj-Zemplén',
        'Borsod' => 'Borsod-Abaúj-Zemplén',
        'Bodrog' => 'Borsod-Abaúj-Zemplén',

        // Szabolcs-Szatmár-Bereg patterns
        'Nyír' => 'Szabolcs-Szatmár-Bereg',
        'Szatmár' => 'Szabolcs-Szatmár-Bereg',
        'Bereg' => 'Szabolcs-Szatmár-Bereg',

        // Hajdú-Bihar patterns
        'Hajdú' => 'Hajdú-Bihar',
        'Bihar' => 'Hajdú-Bihar',
        'Berettyó' => 'Hajdú-Bihar',

        // Jász-Nagykun-Szolnok patterns
        'Jász' => 'Jász-Nagykun-Szolnok',
        'Kun' => 'Jász-Nagykun-Szolnok',

        // Pest patterns
        'Pilis' => 'Pest',
        'Tápi' => 'Pest',

        // Somogy patterns
        'Somogy' => 'Somogy',

        // Tolna patterns
        'Tolna' => 'Tolna',

        // Baranya patterns
        'Mecsek' => 'Baranya',

        // Zala patterns
        'Zala' => 'Zala',

        // Vas patterns
        'Vas' => 'Vas',
        'Kemencs' => 'Vas',

        // Veszprém patterns
        'Bakony' => 'Veszprém',

        // Győr-Moson-Sopron patterns
        'Győr' => 'Győr-Moson-Sopron',
        'Fertő' => 'Győr-Moson-Sopron',

        // Heves patterns
        'Mátra' => 'Heves',
        'Tarna' => 'Heves',

        // Nógrád patterns
        'Nógrád' => 'Nógrád',

        // Békés patterns
        'Békés' => 'Békés',

        // Csongrád patterns
        'Csongrád' => 'Csongrád-Csanád',
        'Csanád' => 'Csongrád-Csanád',

        // Bács-Kiskun patterns
        'Bács' => 'Bács-Kiskun',
        'Kiskun' => 'Bács-Kiskun',

        // Komárom-Esztergom patterns
        'Vértes' => 'Komárom-Esztergom',

        // Fejér patterns
        'Fehérvár' => 'Fejér',
    ];

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('🔍 DRY RUN MODE - No changes will be made');
        }

        // Load all counties
        $counties = County::pluck('id', 'name')->toArray();
        $this->info('Loaded ' . count($counties) . ' counties');

        $updated = 0;
        $skipped = 0;
        $notFound = 0;

        // Fix Budapest districts first
        $this->info("\n📍 Fixing Budapest districts...");
        $pestCountyId = $counties['Pest'] ?? null;

        if ($pestCountyId) {
            $budapestLocations = Location::where('name', 'like', 'Budapest%')
                ->where('county_id', '!=', $pestCountyId)
                ->get();

            foreach ($budapestLocations as $location) {
                if (!$dryRun) {
                    $location->update(['county_id' => $pestCountyId]);
                }
                $this->line("  ✓ {$location->name} -> Pest (ID: {$pestCountyId})");
                $updated++;
            }
        }

        // Fix other cities
        $this->info("\n📍 Fixing other cities...");

        foreach ($this->cityToCounty as $cityName => $countyName) {
            $countyId = $counties[$countyName] ?? null;

            if (!$countyId) {
                $this->warn("  ⚠ County not found: {$countyName}");
                $notFound++;
                continue;
            }

            // Find locations that match this city name
            $locations = Location::where(function ($query) use ($cityName) {
                    $query->where('name', $cityName)
                          ->orWhere('name', 'like', $cityName . ' %'); // For districts like "Pécs 1. ker."
                })
                ->where('county_id', '!=', $countyId)
                ->get();

            foreach ($locations as $location) {
                if (!$dryRun) {
                    $location->update(['county_id' => $countyId]);
                }
                $this->line("  ✓ {$location->name} -> {$countyName} (ID: {$countyId})");
                $updated++;
            }
        }

        // Fix locations using prefix patterns
        $this->info("\n📍 Fixing locations by prefix patterns...");
        $bacsKiskunId = $counties['Bács-Kiskun'] ?? 1;

        foreach ($this->prefixToCounty as $prefix => $countyName) {
            $countyId = $counties[$countyName] ?? null;

            if (!$countyId) {
                $this->warn("  ⚠ County not found: {$countyName}");
                continue;
            }

            // Find locations that start with this prefix and are wrongly assigned to Bács-Kiskun
            $locations = Location::where('name', 'like', $prefix . '%')
                ->where('county_id', $bacsKiskunId)
                ->where('county_id', '!=', $countyId)
                ->get();

            foreach ($locations as $location) {
                if (!$dryRun) {
                    $location->update(['county_id' => $countyId]);
                }
                $this->line("  ✓ {$location->name} -> {$countyName} (prefix: {$prefix})");
                $updated++;
            }
        }

        // Summary
        $this->info("\n" . str_repeat('=', 50));
        $this->info("📊 Summary:");
        $this->info("  Updated: {$updated}");
        $this->info("  Counties not found: {$notFound}");

        if ($dryRun) {
            $this->warn("\n⚠ This was a DRY RUN. Run without --dry-run to apply changes.");
        }

        // Show current distribution
        $this->info("\n📈 Current county distribution:");
        $distribution = Location::select('county_id', DB::raw('COUNT(*) as count'))
            ->groupBy('county_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        foreach ($distribution as $d) {
            $county = County::find($d->county_id);
            $this->line("  {$county->name}: {$d->count}");
        }

        return self::SUCCESS;
    }
}
