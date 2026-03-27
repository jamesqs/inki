# Javítások - Tesztelési jegyek

## I_001: Regisztrációs mezők validációja

**Probléma:** Nincs validáció a mezőkre a regisztráció során.

**Javítások:**
- **Név:** min 2, max 100 karakter, csak betűk/szóköz/kötőjel/aposztróf engedélyezett (unicode támogatás magyar karakterekhez)
- **Email:** regex alapú validáció (`user@domain.tld` formátum)
- **Telefon:** magyar formátum validáció (+36/06), minimum 9 számjegy
- **Jelszó:** min 8 karakter + legalább 1 nagybetű + 1 kisbetű + 1 szám
- **Bugfix:** `confirmPassword` watcher rossz kulcsot figyelt

**Érintett fájl:** `app/pages/register.vue`

---

## I_002: Regisztrációs gombok stílusa

**Probléma:** A regisztrációs gomb és vissza gomb szövege nem középre zárt. A regisztrációs gomb feketén inaktívnak tűnik.

**Javítások:**
- `InkiButton` komponenshez hozzáadva `items-center justify-center` a szöveg középre zárásához
- Regisztrációs gomb `variant="primary"` → `variant="brand"` (fekete helyett primary szín)

**Érintett fájlok:**
- `app/components/Inki/Button.vue`
- `app/pages/register.vue`

---

## I_003 & I_006: ÁSZF és validációs hibaüzenetek

**Probléma:**
- ÁSZF checkbox bepipálása nélkül nem jön hibaüzenet (gomb csak disabled volt)
- Telefonszám mezőbe betűk is beírhatók
- Jelszó validáció nem fut le ha ÁSZF nincs bepipálva
- Hiányzó hibaüzenetek különböző validációs esetekben

**Javítások:**
- Regisztrációs gomb `disabled` feltételéből kivéve az ÁSZF ellenőrzés → validáció mindig lefut
- ÁSZF validáció hozzáadva `validateStep2()`-höz hibaüzenettel
- ÁSZF checkbox vizuális hiba jelzés (piros keret + szöveg)
- ÁSZF watcher hozzáadva a hiba törléshez
- Telefonszám mező: `@input` filter hozzáadva - csak számok, +, -, szóköz engedélyezett

**Érintett fájl:** `app/pages/register.vue`

---

## I_008: "Emlékezz rám" checkbox hiba

**Probléma:** Állítólag hibaüzenet jelenik meg az "Emlékezz rám" checkbox pipálásakor.

**Státusz:** Nem sikerült reprodukálni. A checkbox standard működésű, nincs hozzá validáció. A hibaüzenet valószínűleg hibás jelszó miatt jelent meg.

**Kapcsolódó javítás (login oldal):**
- Bejelentkezés gomb `variant="primary"` → `variant="brand"` (konzisztencia)
- Hozzáadva `w-full` class a teljes szélességhez

**Érintett fájl:** `app/pages/login.vue`

---

## I_009, I_010, I_011: Jelszó visszaállítás problémák

**Problémák:**
- I_009: Email-ben csak token érkezik, nem kattintható link
- I_010: Token manuális bemásolása URL-be nem működik
- I_011: "The provided credentials are incorrect" angolul van

**Backend javítások:**
- Email template seeder javítva: token helyett kattintható link (`{{reset_url}}`)
- `PasswordResetEmail.php`: `reset_url` generálás hozzáadva a `getTemplateData()`-hoz
- Login hibaüzenet magyarra: "A megadott bejelentkezési adatok helytelenek."

**Frontend javítások (kapcsolódó):**
- `forgot-password.vue` gomb: `variant="brand"` + `w-full`
- `reset-password.vue` gomb: `variant="brand"` + `w-full`

**FONTOS:** Az adatbázisban lévő email template frissítéséhez futtatni kell:
```bash
php artisan db:seed --class=EmailTemplateSeeder
```

**Érintett fájlok:**
- `api/database/seeders/EmailTemplateSeeder.php`
- `api/app/Mail/PasswordResetEmail.php`
- `api/app/Http/Controllers/Api/AuthController.php`
- `app/pages/forgot-password.vue`
- `app/pages/reset-password.vue`

---

## I_012: Footer gyors hivatkozások rossz URL formátum

**Probléma:** A láblécben a gyors hivatkozások (Lakások, Házak) nem tartalmazták a keresési paramétert helyesen. Minden ingatlant mutattak kategória szűrés nélkül.

**Ok:** Rossz URL formátum - `/ingatlanok/osszes/lakas` helyett `/ingatlanok/osszes+lakas` kell (+ jellel, nem /-vel).

**Javítás:**
- Lakások: `/ingatlanok/osszes/lakas` → `/ingatlanok/osszes+lakas`
- Házak: `/ingatlanok/osszes/haz` → `/ingatlanok/osszes+haz`

**Érintett fájl:** `app/components/AppFooter.vue`

---

## EXTRA: Találati lista header layout

**Probléma:** Asztali felbontáson a találati lista címsora és a rendezési dropdown nem volt egy sorban.

**Javítás:**
- Asztali nézet (lg:): cím és rendezés egy sorban (flex-row, justify-between)
- Mobil nézet: cím felül, alatta szűrők gomb + rendezés

**Érintett fájl:** `app/pages/[...search].vue`

---

## I_013 & I_014: Beállítások oldal javítások

**I_013 - Probléma:** A beállításoknál a Vezetéknév és Keresztnév kötelező volt, pedig a regisztrációnál csak "Teljes név" mező volt.

**Javítás:** Eltávolítva a `required` attribútum a `first_name` és `last_name` mezőkről.

---

**I_014 - Probléma:** Ha nincs megadva telefonszám, de bekapcsolják a "Telefonszám megjelenítése" csúszkát, akkor is success message jött warning nélkül.

**Javítás:**
- Hozzáadva `showPhoneWarning` computed - figyelmeztetés jelenik meg ha nincs telefonszám de be van kapcsolva a megjelenítés
- Sárga warning box a toggle alatt ha nincs phone megadva
- **Mentés validáció:** Ha `show_phone` be van kapcsolva de nincs telefonszám → hibaüzenet, nem engedi menteni

**Érintett fájl:** `app/pages/dashboard/settings.vue`

---

## I_015: Profilkép törlés rossz success üzenet

**Probléma:** Profilkép törlése után "Profilkép sikeresen feltöltve!" üzenet jelent meg.

**Javítás:**
- `pictureSuccess` (boolean) → `pictureSuccessMessage` (string) - dinamikus üzenet
- Feltöltéskor: "Profilkép sikeresen feltöltve!"
- Törléskor: "Profilkép sikeresen törölve!"

**Érintett fájl:** `app/pages/dashboard/settings.vue`

---

## EXTRA: Rendezés változtatás nem reseteli az oldalt

**Probléma:** Ha a 2. (vagy bármely) oldalon állunk és módosítjuk a rendezést, nem ugrott vissza az 1. oldalra.

**Javítás:**
- Új `handleSortChange()` függvény: reseteli `currentPage`-t 1-re, majd hívja `buildURLAndNavigate()`-ot (URL is frissül)
- Sort dropdown `@change` esemény átírva `performSearch` → `handleSortChange`

**Érintett fájl:** `app/pages/[...search].vue`

---

## EXTRA: Helyszín badge-ek stílusa

**Problémák:**
- X gomb pozíciója nem a badge szélén volt
- X ikon nem középen volt a körben
- X gomb stílusa nem megfelelő (fekete kör + fehér X kellett)
- "+X további" szövegre nem lehetett kattintani

**Javítások:**
- Badge: `pl-3 pr-1` padding (X gomb jobban a szélén)
- X gomb: `flex items-center justify-center w-5 h-5 bg-black rounded-full` + `text-white`
- "+X további": `<span>` → `<button>` + `@click.stop="showLocationModal = true"` (kattintható, megnyitja a modalt)

**Érintett fájl:** `app/components/LocationSelector.vue`

---

## I_020 & I_021: Gyorskereső adatok nem kerülnek át a részletes keresőbe

**Problémák:**
- Főoldalon kitöltött gyorskereső adatai (lokáció, eladás módja) nem kerültek át a részletes keresőbe
- Több helyszín megadása után csak az első került átadásra

**Javítások:**

**SearchBar.vue:**
- Hozzáadva `advancedSearchInitialFilters` computed property
- Átadja: `listing_type`, `location_slugs`, `category_slug`, `attributes`

**AdvancedSearchModal.vue:**
- Watch-hoz hozzáadva `immediate: true` - modal megnyitásakor is szinkronizálja az értékeket
- Javítva a location_slugs ellenőrzés (length > 0)

**Érintett fájlok:**
- `app/components/Homepage/Blocks/SearchBar.vue`
- `app/components/AdvancedSearchModal.vue`

---

## EXTRA: LocationModal badge stílus és helyszín nevek

**Problémák:**
- A LocationModal-ban a kiválasztott helyszínek X gombjának stílusa eltért a többi helyszín badge-től
- Ha a főoldali gyorskeresőn választunk városokat, majd megnyitjuk a részletes keresőt, a slug-ok jelentek meg (pl. "pecs") a helyes nevek helyett (pl. "Pécs")

**Javítások:**

**LocationModal.vue:**
- Badge stílus egységesítve: `bg-primary text-white` háttér, fekete kör fehér X gombbal
- Eltávolítva a MapPinIcon a badge-ekből (konzisztencia)

**SearchBar.vue + AdvancedSearchModal.vue:**
- `location_slugs` (string[]) → `locations` (Array<{label, value}>) - teljes objektumok átadása
- A watch és inicializálás frissítve, hogy a teljes objektumokat használja

**Érintett fájlok:**
- `app/components/LocationModal.vue`
- `app/components/Homepage/Blocks/SearchBar.vue`
- `app/components/AdvancedSearchModal.vue`

---

## FEATURE: Kategória választó slide animációval

**Leírás:** Új `CategorySelector` komponens a gyorskeresőhöz, ami kétszintű hierarchikus választást tesz lehetővé animált slide effektussal.

**Működés:**
1. Alapból a fő kategóriák jelennek meg (Lakás, Ház, Telek, stb.)
2. Kategória választásakor balra csúszik és megjelennek az alkategóriák
3. "Összes [kategória]" opció minden kategóriánál
4. Vissza gombbal visszamehetünk a fő kategóriákhoz

**Technikai részletek:**
- CSS `translateX` és `transition` az animációhoz
- Alkategóriák lazy loading - csak választáskor töltődnek be
- v-model támogatás: `{ categorySlug, subcategorySlug }` objektum

**Új fájl:**
- `app/components/CategorySelector.vue`

**Módosított fájlok:**
- `app/components/Homepage/Blocks/SearchBar.vue` - InkiSelect cserélve CategorySelector-ra
- `app/pages/[...search].vue` - Bal oldali szűrőben is CategorySelector

---

## EXTRA: CategorySelector "Minden" opció

**Probléma:** A felhasználók nem tudják, hogy mit kell csinálni ha nincs kiválasztva kategória.

**Javítás:**
- "Minden" opció hozzáadva a kategóriák tetejére
- Alapértelmezetten "Minden" van kiválasztva (a szöveg mindig sötét, nincs placeholder állapot)
- Elválasztó vonal a "Minden" és a kategóriák között

**Érintett fájl:** `app/components/CategorySelector.vue`

---

## EXTRA: PropertyCard szív ikon középre igazítás

**Probléma:** A szív ikon nem volt középen a körben.

**Javítás:**
- `p-2` → `w-9 h-9 flex items-center justify-center`
- Fix méretű gomb explicit flexbox igazítással

**Érintett fájl:** `app/components/PropertyCard.vue`

---

## I_025: Névmódosítás nem működik rendesen

**Probléma:** A beállításokban módosított név nem jelenik meg a hirdetésfeladásnál - a régi név látszott.

**Ok:** A backend `updateProfile` nem frissítette a `name` mezőt, amikor a `first_name`/`last_name` módosult.

**Javítások:**

**Backend (AuthController.php):**
- `updateProfile` most automatikusan frissíti a `name` mezőt: `first_name + ' ' + last_name`

**Frontend (sell.vue):**
- Új `userDisplayName` computed property
- Kombinálja: `first_name + last_name`, fallback: `name`

**Érintett fájlok:**
- `api/app/Http/Controllers/Api/AuthController.php`
- `app/pages/property/sell.vue`

---

## I_027: Ingatlan részletes oldal - felesleges nyíl gomb

**Probléma:** A képek bal felső sarkában volt egy nyíl gomb ami nem működött / értelmetlen volt.

**Javítás:**
- Eltávolítva a "Back Button" (vissza gomb) a képgaléria tetejéről
- `ChevronLeftIcon` import is eltávolítva

**Érintett fájl:** `app/pages/ingatlan/[id].vue`

---

## EXTRA: PropertyGallery modal újratervezés

**Probléma:** A "View all photos" modalban a kis képek rálógtak a fő képre, és a blur-ös háttér nem illett a többi modalhoz.

**Javítások:**
- Új modal design: fehér kerekített panel (mint a többi modal)
- Sötét háttér (`bg-black/80`) blur helyett
- Thumbnail-ek jobb oldali sidebarban (nem lóg rá a képre)
- Header: cím + kép számláló + bezárás gomb
- Teleport + Transition animáció
- Jobb navigációs nyilak (fehér körben)

**Érintett fájl:** `app/components/PropertyGallery.vue`

---

## EXTRA: Breadcrumb linkek javítása

**Probléma:** Az ingatlan részletes oldalán a breadcrumb linkek rosszak voltak (főoldalra mutattak query paraméterekkel).

**Javítás:**
- "Eladó" → `/ingatlanok/elado` (volt: `/?listing_type=sale`)
- "Kiadó" → `/ingatlanok/kiado` (volt: `/?listing_type=rent`)
- Kategória → `/ingatlanok/elado+lakas` (volt: `/?category=1`)
- Label-ek: "Eladó ingatlanok" / "Kiadó ingatlanok" (informatívabb)

**Érintett fájl:** `app/pages/ingatlan/[id].vue`
