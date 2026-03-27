# Landing Page Builder - Implementáció összefoglalója

## Áttekintés

Egy teljes landing page builder rendszert hoztam létre az admin panelhez, amely lehetővé teszi kampány oldalak létrehozását, szerkesztését és menedzsmentjét. Az adatok JSON fájlokban tárolódnak, és a publikus frontenden egy AI agent fogja renderelni őket.

## Létrehozott fájlok

### 1. TypeScript Típusok
**Fájl:** `/app/types/landing-page.ts`

Definiálja a landing page adatstruktúráját:
- `LandingPage` - fő interfész
- `LandingPageTheme` - színek, betűtípusok
- `LandingPageHero` - hero szekció konfigurációja
- `LandingPageCTA` - CTA gombok dinamikus targetálással
- `LandingPageForm` - lead capture űrlap
- `LandingPageSection` - egyedi szekciók
- `LandingPageMeta` - SEO metaadatok

### 2. Backend - JSON Storage
**Fájl:** `/server/utils/landing-page-storage.ts`

Utility funkciók a JSON fájlok kezeléséhez:
- `listLandingPages()` - összes landing page listázása
- `getLandingPage(id)` - egyedi landing page betöltése
- `getLandingPageBySlug(slug)` - slug alapú keresés
- `createLandingPage(input)` - új landing page létrehozása
- `updateLandingPage(id, input)` - meglévő frissítése
- `deleteLandingPage(id)` - törlés
- `duplicateLandingPage(id, name)` - duplikálás

**Tárolás:** `/data/landing-pages/` könyvtárban JSON fájlok

### 3. Backend - API Routes
**Fájlok:**
- `/server/api/landing-pages/index.get.ts` - összes landing page lekérése
- `/server/api/landing-pages/index.post.ts` - új landing page létrehozása
- `/server/api/landing-pages/[id].get.ts` - egy landing page lekérése ID alapján
- `/server/api/landing-pages/[id].put.ts` - landing page frissítése
- `/server/api/landing-pages/[id].delete.ts` - landing page törlése
- `/server/api/landing-pages/[id]/duplicate.post.ts` - landing page duplikálása
- `/server/api/landing-pages/slug/[slug].get.ts` - landing page lekérése slug alapján

### 4. Frontend - Composable
**Fájl:** `/app/composables/useLandingPages.ts`

Vue composable az API hívásokhoz:
- `fetchLandingPages()` - összes landing page
- `fetchLandingPage(id)` - egy landing page
- `fetchLandingPageBySlug(slug)` - slug alapú
- `createLandingPage(input)` - létrehozás
- `updateLandingPage(id, input)` - frissítés
- `deleteLandingPage(id)` - törlés
- `duplicateLandingPage(id, name)` - duplikálás
- `publishLandingPage(id)` - publikálás
- `unpublishLandingPage(id)` - visszavonás
- `archiveLandingPage(id)` - archiválás

### 5. Frontend - Landing Pages Listing
**Fájl:** `/app/pages/landing-pages/index.vue`

Landing page-ek listája grid nézetben:
- Kártya alapú megjelenítés (campaign név, slug, státusz)
- Szűrés státusz szerint
- Műveletek: szerkesztés, előnézet, publikálás, duplikálás, törlés
- Új landing page létrehozása modal-ban
- Duplikálás funkció külön modal-ban

### 6. Frontend - Landing Page Editor
**Fájl:** `/app/pages/landing-pages/[id]/edit.vue`

**Form-alapú szerkesztő** tabulátorokkal:

#### Tab 1: Alapadatok
- Kampány neve
- URL slug

#### Tab 2: Hero szakasz
- Főcím és alcím
- Háttér típusa (gradient/kép/egyszínű)
- Gradient színek választása
- Szöveg igazítás (bal/közép/jobb)

#### Tab 3: Színek/Téma
- Elsődleges szín
- Másodlagos szín
- Háttérszín
- Szöveg szín
- Kiemelő szín
- Betűtípus

#### Tab 4: CTA Gombok
- Több CTA gomb hozzáadása/eltávolítása
- Minden gombhoz:
  - Szöveg és URL
  - Stílus (elsődleges/másodlagos/körvonalazott)
  - Méret (kicsi/közepes/nagy)
  - Pozíció (hero/szakasz/lábléc)
  - **Dinamikus targetálás:**
    - UTM Source
    - UTM Campaign
    - User Segment
    - Custom Param

#### Tab 5: Lead Capture Form
- Form engedélyezése/letiltása
- Form cím és leírás
- Dinamikus mezők hozzáadása/eltávolítása
- Mezőtípusok: szöveg, email, telefon, textarea, legördülő
- Küldés gomb szövege
- Webhook URL (form submission)
- Email értesítés

#### Tab 6: SEO/Meta
- Meta title
- Meta description
- Keywords
- OG Image
- Favicon

**Funkciók:**
- Mentés (draft)
- Publikálás
- Előnézet új ablakban

### 7. Frontend - Preview
**Fájl:** `/app/pages/landing-pages/[id]/preview.vue`

Élő előnézet az admin panelen belül:
- Hero szekció megjelenítése testreszabott háttérrel
- CTA gombok renderelése pozíció szerint
- Lead form megjelenítése (ha engedélyezett)
- Téma színek alkalmazása
- Előnézet banner zárás gombbal

### 8. Navigáció
**Módosított fájl:** `/app/components/Navbar.vue`

Landing Pages menüpont hozzáadva a CMS dropdown-hoz:
- Desktop navigációban
- Mobile navigációban
- Zöld ikon a megkülönböztetéshez

### 9. Frontend Implementációs Prompt
**Fájl:** `/LANDING_PAGE_FRONTEND_PROMPT.md`

**Részletes prompt az AI agentnek** a publikus frontend implementálásához:
- URL routing (`/l/[slug]`)
- SEO meta tagek
- Hero szekció renderelése
- CTA gombok stílusa és pozícionálása
- **Dinamikus CTA targetálás** URL paraméterek alapján
- Lead form renderelése és submission
- Egyedi szekciók
- Téma alkalmazása
- Responsive design
- Analytics tracking
- Performance optimalizáció

## Főbb Funkciók

### 1. Form-alapú Builder
Nem drag-drop, hanem űrlapos konfigurátor tabulátorokkal:
- Egyszerűbb használat
- Gyorsabb fejlesztés
- Strukturált adatbevitel

### 2. JSON Storage
Adatok JSON fájlokban tárolva:
- Könnyű backup és verziókezelés
- Nincs szükség adatbázis migrációra
- Gyors olvasás/írás
- Fájl útvonal: `/data/landing-pages/{id}.json`

### 3. Dinamikus CTA Targetálás
**Intelligens URL-alapú targetálás:**

```javascript
// Példa URL: /l/summer-campaign?utm_source=google&utm_campaign=summer2025

CTA példa:
{
  text: "Google-ről jöttél? Kattints ide!",
  url: "https://special-offer.com",
  targetingRules: {
    utmSource: "google",
    utmCampaign: "summer2025"
  }
}

// Ez a CTA csak akkor jelenik meg, ha:
// - URL-ben van ?utm_source=google
// - ÉS ?utm_campaign=summer2025
```

**Használati esetek:**
- Különböző CTA-k különböző traffic source-okhoz
- Személyre szabott ajánlatok user szegmensek szerint
- A/B tesztelés kampányonként
- Retargeting kampányok

### 4. Lead Capture Form
Testreszabható űrlap lead generáláshoz:
- Dinamikus mezők (név, email, telefon, stb.)
- Kötelező/opcionális mezők
- Webhook integráció form submission-höz
- Email értesítés

### 5. Publikálási Workflow
Státuszok:
- **draft** - vázlat, még nem publikus
- **published** - élő, publikusan elérhető
- **archived** - archivált, nem látható

Műveletek:
- Mentés draft-ként
- Publikálás
- Visszavonás (draft-ba)
- Archiválás

### 6. Theme Customization
Teljes testreszabhatóság:
- 5 szín (primary, secondary, background, text, accent)
- Betűtípus választása
- Hero háttér (gradient/kép/egyszínű)
- Szöveg igazítás

## API Végpontok

### Admin API (belső)
```
GET    /api/landing-pages              # Összes landing page
POST   /api/landing-pages              # Új landing page
GET    /api/landing-pages/:id          # Egy landing page
PUT    /api/landing-pages/:id          # Frissítés
DELETE /api/landing-pages/:id          # Törlés
POST   /api/landing-pages/:id/duplicate # Duplikálás
GET    /api/landing-pages/slug/:slug   # Slug alapú lekérés
```

### Publikus API (frontend használja)
```
GET    /api/landing-pages/slug/:slug   # Landing page lekérése slug-ból
```

Csak `status === 'published'` oldalak érhetők el a publikus API-n keresztül.

## Használati Útmutató

### 1. Új Landing Page Létrehozása
1. Navigálj a **CMS > Landing Page-ek** menüpontra
2. Kattints az **"Új Landing Page"** gombra
3. Add meg a kampány nevét (pl. "Nyári kampány 2025")
4. (Opcionális) Adj meg egyedi slug-ot
5. Kattints **"Létrehozás"**

### 2. Landing Page Szerkesztése
1. A listából kattints a **"Szerkesztés"** gombra
2. Használd a tabulátorokat a különböző szekciók konfigurálásához:
   - **Alapadatok:** Név, slug
   - **Hero:** Cím, alcím, háttér
   - **Színek:** Teljes téma testreszabása
   - **CTA:** Gombok hozzáadása targetálással
   - **Form:** Lead capture űrlap konfigurálása
   - **SEO:** Meta tagek
3. Kattints **"Mentés"** a változtatások mentéséhez

### 3. CTA Gomb Targetálása
**Példa: Google Ads kampány specifikus CTA**

```
Gomb szöveg: "Különleges ajánlat Google-ről!"
URL: https://promo.example.com/google-special
Targetálás:
  - UTM Source: google
  - UTM Campaign: spring2025
```

Ez a gomb csak akkor jelenik meg, ha:
`/l/landing-page?utm_source=google&utm_campaign=spring2025`

### 4. Publikálás
1. Szerkesztés után kattints a **"Publikálás"** gombra
2. A landing page státusza **"Vázlat"** → **"Publikált"**
3. A landing page elérhető lesz a publikus oldalon: `/l/{slug}`

### 5. Előnézet
Kattints az **"Előnézet"** gombra bármikor a szerkesztés alatt, hogy lássad az élő megjelenítést új ablakban.

## Frontend Implementáció (AI Agent)

A `LANDING_PAGE_FRONTEND_PROMPT.md` fájl tartalmazza a teljes promptot, amit a publikus oldal AI agentnek kell átadni.

**Fő feladatok:**
1. Dinamikus route létrehozása: `/l/[slug]`
2. Landing page betöltése API-ból
3. SEO meta tagek beállítása
4. Hero szekció renderelése
5. CTA gombok megjelenítése dinamikus targetálással
6. Form submission kezelése
7. Webhook integráció
8. Analytics tracking

## Következő Lépések

1. **Tesztelés:**
   - Hozz létre egy teszt landing page-t
   - Konfiguráld a hero szakaszt, CTA-kat, formot
   - Publikáld és ellenőrizd az előnézetet

2. **Frontend Implementáció:**
   - Add át a `LANDING_PAGE_FRONTEND_PROMPT.md` fájlt az AI agentnek
   - Implementálja a publikus landing page renderert

3. **Opcionális fejlesztések:**
   - Custom sections kezelése (szöveg, kép, galériák)
   - Analytics dashboard a landing page teljesítményhez
   - A/B tesztelés funkció
   - Sablon rendszer (előre definiált design-ok)

## Technikai Stack

- **Framework:** Nuxt 4 + Vue 3
- **UI:** Nuxt UI Pro + Tailwind CSS
- **State:** Pinia
- **Storage:** JSON fájlok (lokális file system)
- **API:** Nuxt server routes
- **TypeScript:** Teljes típusbiztonság

## Megjegyzések

- Az összes landing page JSON fájl a `/data/landing-pages/` könyvtárban található
- A `data` mappa nem része a git repository-nak (hozzáadható `.gitignore`-hoz)
- A dinamikus targetálás a publikus frontend-en történik client-side
- Form submission webhook-on keresztül külső rendszerekhez továbbítható
- SEO optimalizált: meta tagek, OG tagek, schema.org support lehetséges

---

**Készítette:** Claude Code
**Dátum:** 2025-01-18
