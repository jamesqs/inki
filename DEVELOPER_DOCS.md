# Inki.hu - Fejlesztői Dokumentáció

## Projekt Áttekintés

Az Inki.hu egy magyar ingatlan hirdetési platform. A rendszer három fő alkalmazásból áll, pnpm monorepo struktúrában, közös csomagokkal.

**Domain:** ingatlan hirdetés, keresés, eladás/kiadás
**Nyelv:** Magyar (hu) + Angol (en)
**Pénznem:** HUF (alapértelmezett)

---

## Monorepo Struktúra

```
Inki/
├── apps/
│   ├── admin/          # Admin dashboard (Nuxt 4, belső használat)
│   ├── public/         # Publikus oldal (Nuxt 4, SSR, SEO)
│   ├── api/            # Backend REST API (Laravel 12, PHP 8.2+)
│   └── business/       # [TERVEZETT] Üzleti felület (admin+public keverék)
│
├── packages/
│   ├── types/          # @inki/types - közös TypeScript típusdefiníciók
│   ├── utils/          # @inki/utils - string, format, validation segédfüggvények
│   ├── composables/    # @inki/composables - useTurnstile, közös Vue composable-ök
│   ├── ui/             # @inki/ui - 11 közös Vue UI komponens (Tailwind alapú)
│   └── config/         # @inki/config - tsconfig, prettier közös konfiguráció
│
├── package.json        # Root scripts: dev:admin, dev:public, build:admin, build:public
├── pnpm-workspace.yaml # Workspace: apps/*, packages/*
└── .npmrc              # shamefully-hoist=true, strict-peer-dependencies=false
```

---

## Alkalmazások

### Admin (`apps/admin/`)

**Cél:** Belső admin felület az ingatlanok, felhasználók, tartalmak kezeléséhez
**Framework:** Nuxt 4.0, Vue 3, Tailwind CSS
**State management:** Pinia
**Auth:** Sanctum token (localStorage), globális auth middleware
**i18n:** @nuxtjs/i18n, csak `hu` nyelv
**Port:** `nuxt dev` alapértelmezett
**Package name:** `@inki/admin`

#### Főbb oldalak (47 route):
- `/` - Dashboard (metrikák, review queue, chartok)
- `/ingatlan` - Ingatlanok listája, szűrés, keresés
- `/ingatlan/create` - Új ingatlan létrehozása
- `/ingatlan/edit/[id]` - Ingatlan szerkesztése
- `/ingatlan/felulvizsgalat` - Felülvizsgálatra váró ingatlanok
- `/ingatlan/kiemelt` - Kiemelt ingatlanok kezelése
- `/users` - Felhasználók kezelése
- `/companies` - Cégek kezelése
- `/listings/settings/*` - Kategóriák, alkategóriák, attribútumok, helyszínek
- `/cms/blog`, `/cms/news`, `/cms/oldalak` - Tartalomkezelés
- `/hirlevelek` - Hírlevél rendszer (küldés, automatizáció, statisztika)
- `/projektek` - Projekt (lakópark) kezelés
- `/landing-pages` - Landing oldalak
- `/email-sablonok` - Email sablonok
- `/nyitolap-szerkeszto` - Homepage blokk szerkesztő
- `/riportok` - Riportok és statisztikák
- `/beallitasok/feature-flags` - Feature flag-ek

#### API proxy minta:
```
Frontend → /api/* (Nuxt server route) → Laravel API (runtimeConfig.laravelApiBaseUrl)
```

A `server/utils/laravel-proxy.ts` kezeli az auth és public proxy hívásokat.

#### Auth store (`stores/auth.ts`):
```typescript
// State: user, token, isLoggedIn
// Login: POST /api/auth/login → token mentés localStorage-ba
// Logout: POST /api/auth/logout → token törlés
// checkAuth: token visszaállítás localStorage-ból + GET /api/auth/user
```

---

### Public (`apps/public/`)

**Cél:** Publikus, SEO-optimalizált ingatlan kereső és hirdető oldal
**Framework:** Nuxt 4.1, Vue 3, Tailwind CSS 4
**Auth:** Cookie-alapú token (7 nap, SameSite=Lax)
**i18n:** nuxt-i18n-micro, `hu` + `en`
**SSR:** Szelektív - `/` és `/ingatlan/**` SSR, `/dashboard/**` CSR
**Port:** `nuxt dev` alapértelmezett
**Package name:** `@inki/public`

#### Főbb oldalak (37+ route):
- `/` - Főoldal (dinamikus CMS blokkok: hero, featured, blog, stb.)
- `/ingatlan/[id]` - Ingatlan részletek (SSR)
- `[...search]` - Haladó keresés (catch-all route, 50+ szűrő)
- `/property/sell` - Ingatlan hirdetés feladás (multi-step form)
- `/login`, `/register` - Auth (Google/Facebook OAuth + email/jelszó)
- `/dashboard/*` - Felhasználói dashboard (kedvencek, hirdetések, üzenetek, beállítások)
- `/blog`, `/news` - Tartalom
- `/seller/[slug]` - Eladói profil

#### Közvetlen API hívások:
A public app közvetlenül is hívja a Laravel API-t (nem csak Nuxt server proxy-n keresztül):
```typescript
const apiUrl = config.public.apiUrl // pl. http://inki.api.test/api
$fetch(`${apiUrl}/public/v1/estate`)
```

#### Auth composable (`composables/useAuth.ts`):
```typescript
// Cookie-alapú token (7 nap)
// register(userData) - Turnstile CAPTCHA-val
// login(credentials) - email/jelszó
// Google/Facebook OAuth callback kezelés
// fetchUser() - token validálás + user frissítés
```

---

### API Backend (`apps/api/`)

**Framework:** Laravel 12, PHP 8.2+
**Auth:** Laravel Sanctum (API token)
**DB:** MySQL/PostgreSQL (SQLite dev-ben)
**Storage:** DigitalOcean Spaces (S3-kompatibilis)
**Email:** Mailgun
**Queue:** Database driver

#### Moduláris architektúra:
```
app/Modules/
├── Attributes/    # Ingatlan attribútumok (terület, szobaszám, stb.)
├── Blog/          # Blog bejegyzések
├── Categories/    # Kategóriák + alkategóriák
├── Companies/     # Ingatlan irodák
├── Counties/      # Megyék
├── Estates/       # Ingatlanok (a fő modul)
├── Locations/     # Települések, kerületek
├── Media/         # Fájlkezelés (polimorf)
├── Messages/      # Felhasználók közötti üzenetküldés
├── News/          # Hírek
├── Statistics/    # Piaci statisztikák
└── Users/         # Felhasználók, eladói profilok
```

#### API route struktúra:
```
/api/register, /api/login, /api/logout        # Auth (rate-limited + Turnstile)
/api/auth/google, /api/auth/facebook           # Social auth

/api/public/v1/                                # Publikus endpoint-ok
  estate, estate/featured, estate/heatmap      # Ingatlanok
  category, subcategory, attribute             # Katalógus
  location, district, county                   # Földrajz
  blog, news                                   # Tartalom
  statistics/*                                 # Piaci elemzések
  homepage/blocks, feature-flags               # CMS

/api/private/v1/user/                          # Auth-olt user endpoint-ok
  estate (CRUD, submit, photos, floor-plan)    # Ingatlan kezelés
  messages/*                                   # Üzenetek
  favorites/*                                  # Kedvencek
  saved-searches/*                             # Mentett keresések

/api/private/v1/admin/                         # Admin endpoint-ok (role:admin)
  estate/* (approve, reject, feature, highlight, bulk-delete)
  category, subcategory, attribute (CRUD)
  company, user, blog, news, media (CRUD)
  newsletters/*, newsletter-automations/*
  landing-pages/*, email-templates/*
  projects/*, homepage/blocks, feature-flags
```

#### Ingatlan státusz workflow:
```
draft → pending_review → pending_admin_review → approved
                       ↘ rejected
                       ↘ returned_to_draft
approved → archived
```

#### Főbb modellek:
- **Estate** - 40+ mező, JSON photos/floor_plan_data/custom_attributes
- **Category** → hasMany Subcategory → belongsToMany Attribute
- **Location** → belongsTo County, coordinates JSON
- **User** - role: user | company-user | admin
- **Media** - polimorf (Estate, BlogPost, User)
- **Message** - sender_id, receiver_id, estate_id

---

## Közös csomagok (packages/)

### @inki/types (`packages/types/`)

```typescript
// API válasz típusok
ApiResponse<T>, PaginatedResponse<T>, PaginationMeta, PaginationLinks

// Katalógus
Category, Subcategory, Attribute, AttributePivot, GroupedAttributes
Location, County, District

// Ingatlan
Estate, EstateStatus, EstateUser, EstateCategory, EstateSubcategory
EstateAttribute, EstateLocation, FeaturedBy, PropertyStatusInfo
```

**Használat:**
```typescript
import type { Estate, Category, ApiResponse } from '@inki/types'
```

### @inki/utils (`packages/utils/`)

```typescript
// String
slugify(text)              // Magyar ékezetes karakterek kezelésével
truncate(text, length)
capitalize(text), titleCase(text)
getFilename(path), getFileExtension(filename)
randomString(length), kebabToCamel(str), camelToKebab(str)
stripHtml(html), escapeHtml(text)

// Format
formatCurrency(amount, 'HUF', 'hu-HU')  // "1 234 567 Ft"
formatFileSize(bytes)                      // "2.5 MB"
formatNumber(value)                        // "1.2M" / "3.4K"
formatPrice(value)                         // "12.5 M Ft"
formatChange(value)                        // "+3.2%"

// Validation
isValidEmail(email), isValidUrl(url)
parseQueryString(qs), objectToQueryString(params)
```

**Használat:**
```typescript
import { slugify, formatCurrency, isValidEmail } from '@inki/utils'
```

### @inki/composables (`packages/composables/`)

```typescript
// Cloudflare Turnstile CAPTCHA
useTurnstile(siteKey, action?, options?)
// Visszatér: { token, isReady, render, reset, getToken }
// Dev módban automatikus bypass ('dev-bypass' token)
```

**Használat:**
```typescript
import { useTurnstile } from '@inki/composables'

const siteKey = useRuntimeConfig().public.turnstileSiteKey
const { token, render, reset } = useTurnstile(siteKey, 'login')
```

### @inki/ui (`packages/ui/`)

11 Tailwind-alapú, framework-agnosztikus Vue 3 komponens:

| Komponens | Props | Megjegyzés |
|-----------|-------|------------|
| Badge | color, size, rounded | 11 szín variáns |
| Button | variant, size, loading, fullWidth, disabled | 7 variáns, spinner animáció |
| Card | title, subtitle, noPadding | Header, footer slot |
| DataTable | columns, data, rowKey, pagination, emptyText | Slot: cell-{key}, empty, actions, footer |
| Input | v-model, label, type, error, hint, size | Prefix/suffix slot |
| Modal | v-model, title, size, showClose | Teleport, ESC close, backdrop |
| PageHeader | title, subtitle, breadcrumbs | Actions slot, navigate emit |
| Select | v-model, options, label, error | String és object options |
| StatsCard | label, value, change, color, format | Currency/percent formázás |
| Tabs | v-model, tabs | Icon, count badge |
| Textarea | v-model, label, rows, monospace, error | Hint, error, disabled |

**Használat:**
```vue
<script setup>
import Button from '@inki/ui/components/Button.vue'
import Input from '@inki/ui/components/Input.vue'
</script>
```

Vagy Nuxt-ban globálisan regisztrálhatók plugin-nal.

### @inki/config (`packages/config/`)

- `tsconfig.base.json` - ESNext, strict, bundler moduleResolution
- `prettier.config.mjs` - no semi, single quote, 120 printWidth

---

## Külső szolgáltatások

| Szolgáltatás | Cél | Konfiguráció |
|-------------|-----|-------------|
| **Mailgun** | Email küldés | MAILGUN_DOMAIN, MAILGUN_SECRET |
| **DigitalOcean Spaces** | Fájl tárolás (S3) | DO_SPACES_KEY, DO_SPACES_SECRET |
| **Mapbox** | Térkép, geocoding, heatmap | NUXT_PUBLIC_MAPBOX_TOKEN |
| **Cloudflare Turnstile** | Bot védelem (CAPTCHA) | NUXT_PUBLIC_TURNSTILE_SITE_KEY |
| **Google OAuth** | Social login | GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET |
| **Facebook OAuth** | Social login | FACEBOOK_CLIENT_ID, FACEBOOK_CLIENT_SECRET |
| **OpenAI** | AI leírás generálás, keresés | OPENAI_API_KEY |
| **Replicate** | AI fotó javítás | REPLICATE_API_TOKEN |
| **Deepgram** | Speech-to-text | DEEPGRAM_API_KEY |
| **ElevenLabs** | Text-to-speech | ELEVENLABS_API_KEY |
| **Sentry** | Error tracking (admin) | SENTRY_DSN |
| **Google Tag Manager** | Analytics (public) | GTM-TC7N8GPL |
| **Slack** | Rendszer értesítések | SLACK_WEBHOOK_URL |

---

## Fejlesztési Irányelvek

### Kód standardok (CLAUDE.md-ből)

1. **Async/await** - MINDIG használj await-et: `await router.push()`, `await store.fetchData()`
2. **Unused vars** - `_` prefix: `(_event, index) => {}`
3. **Exception handling** - Validáció a try ELŐTT, early return throw helyett
4. **Deprecated** - `slice()` a `substr()` helyett
5. **Vue script** - MINDIG `lang="ts"` ha TypeScript szintaxis van
6. **Lint** - Minden módosítás után: `npm run lint:fix`

### Form/API error handling minta:
```typescript
const submitForm = async () => {
  // 1. Validáció
  if (!validateForm()) return

  // 2. Auth check try ELŐTT
  const token = authStore.token
  if (!token) { toast.add({ title: 'Hiba', color: 'danger' }); return }

  isSubmitting.value = true
  try {
    const response = await fetch(...)
    if (!response.ok) { /* early return, NE throw */ return }
    // Siker
  } catch (err) {
    // Csak hálózati hibák
  } finally {
    isSubmitting.value = false
  }
}
```

### Server API handler minta:
```typescript
export default defineEventHandler(async (event) => {
  const body = await readBody(event)
  if (!body.field) throw createError({ statusCode: 400, statusMessage: 'Required' })

  try {
    const result = await doSomething(body)
    return { success: true, data: result }
  } catch (error: any) {
    throw createError({ statusCode: error.statusCode || 500 })
  }
})
```

---

## Parancsok

```bash
# Root szintű
pnpm install                    # Minden dependency telepítése
pnpm dev:admin                  # Admin dev szerver
pnpm dev:public                 # Public dev szerver
pnpm build:admin                # Admin production build
pnpm build:public               # Public production build
pnpm lint                       # Lint minden app-ban
pnpm typecheck                  # TypeScript check minden app-ban

# App szintű (pnpm --filter @inki/admin ...)
pnpm --filter @inki/admin dev
pnpm --filter @inki/public build
pnpm --filter @inki/admin test:e2e

# API (Laravel)
cd apps/api
php artisan serve
php artisan migrate
php artisan queue:listen --tries=1
```

---

## Adatbázis

71 migráció, főbb táblák:

- `users` - Felhasználók (role: user/company-user/admin)
- `estates` - Ingatlan hirdetések (a központi tábla)
- `categories`, `subcategories` - Kategória fa
- `attributes`, `attribute_category`, `attribute_subcategory` - Dinamikus attribútumok
- `locations`, `districts`, `counties` - Földrajzi adatok
- `messages` - Üzenetek (estate_id, sender_id, receiver_id)
- `user_favorites` - Kedvencek (unique: user_id + estate_id)
- `saved_searches` - Mentett keresések (filters JSON, ai_query)
- `media` - Polimorf fájl tárolás (mediable_type, mediable_id)
- `newsletters`, `newsletter_analytics`, `newsletter_automations` - Hírlevél rendszer
- `blog_posts`, `news_articles` - Tartalom
- `projects`, `project_estates`, `project_images` - Lakópark projektek
- `estate_revisions` - Ingatlan szerkesztési előzmények
- `estate_highlights`, `highlight_types` - Kiemelés rendszer
- `homepage_blocks` - Homepage CMS
- `static_pages` - Statikus oldalak (ÁSZF, adatkezelési, stb.)
- `feature_flags` - Feature toggle-ök
- `analytics_events` - Felhasználói viselkedés tracking
- `email_templates` - Testreszabható email sablonok
- `companies` - Ingatlan irodák

---

## Email rendszer

14 email osztály (`app/Mail/`):
- WelcomeEmail, PasswordResetEmail
- EstateApprovedEmail, EstateRejectedEmail, EstateReturnedToDraftEmail
- AdminEstateSubmittedEmail, AdminNewEstatePublishedEmail
- NewMessageNotification, PhotosFlaggedEmail, EstateSuggestionsEmail
- EstateUploadedEmail, NewsletterEmail

Newsletter tracking: open pixel + click redirect → `newsletter_analytics` tábla

---

## AI Funkciók

- **Leírás generálás** - OpenAI API, ingatlan attribútumokból
- **Cím generálás** - Automatikus hirdetés cím
- **Alkategória illesztés** - AI-alapú kategorizálás
- **Fotó javítás** - Replicate (AI upscale/enhance), Remove.bg (háttér eltávolítás)
- **Hangalapú keresés** - Deepgram STT → OpenAI feldolgozás → keresési paraméterek
- **Text-to-speech** - ElevenLabs (Adam hang, magyar nyelv)
- **AI keresés** - Természetes nyelvű ingatlan keresés
