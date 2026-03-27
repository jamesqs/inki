# Jelszó visszaállítás implementáció

Ez a dokumentáció leírja az elfelejtett jelszó funkcionalitás implementációját az Inki platformon.

## Áttekintés

A jelszó visszaállítási funkció lehetővé teszi a felhasználók számára, hogy email-es linken keresztül visszaállítsák a jelszavukat, ha elfelejtették.

## Architektúra

### Backend (Laravel API)

#### Adatbázis

A `password_reset_tokens` tábla már létezett az adatbázisban a következő struktúrával:
- `email` (string, indexed) - A felhasználó email címe
- `token` (string) - Hash-elt token
- `created_at` (timestamp) - Token létrehozás ideje

#### API Végpontok

##### 1. Jelszó visszaállítási link kérése
**Endpoint:** `POST /api/forgot-password`

**Request body:**
```json
{
  "email": "user@example.com"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Ha a megadott email cím létezik, küldtünk egy jelszó visszaállítási linket."
}
```

**Funkciók:**
- Email validáció
- Biztonsági megfontolás: nem árulja el, hogy az email létezik-e
- Token generálás (64 karakter random string)
- Régi tokenek törlése
- Hash-elt token tárolása az adatbázisban
- Email küldés a PasswordResetEmail mailable-lel

##### 2. Jelszó visszaállítás tokennel
**Endpoint:** `POST /api/reset-password`

**Request body:**
```json
{
  "email": "user@example.com",
  "token": "random-64-char-token",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Response (sikeres):**
```json
{
  "success": true,
  "message": "A jelszó sikeresen megváltozott."
}
```

**Response (hiba):**
```json
{
  "success": false,
  "message": "Érvénytelen vagy lejárt token."
}
```

**Funkciók:**
- Email, token, jelszó validáció
- Token lejárat ellenőrzése (60 perc)
- Token hash verifikáció
- Jelszó frissítése
- Token törlése sikeres használat után
- Összes meglévő auth token visszavonása biztonsági okokból

#### Email Template

**Fájl:** `app/Mail/PasswordResetEmail.php`

A PasswordResetEmail mailable már implementálva volt a következőkkel:
- Felhasználó adatok (név, email)
- Reset token paraméter
- Template betöltés az adatbázisból

**View:** `resources/views/emails/password-reset.blade.php`

Az email tartalmazza:
- Személyre szabott üdvözlés
- Jelszó visszaállítási gomb
- Biztonsági információk (60 perces lejárat, stb.)
- Alternatív link, ha a gomb nem működik

**Link formátum:**
```
{FRONTEND_URL}/reset-password?token={TOKEN}&email={EMAIL}
```

#### Controller módosítások

**Fájl:** `app/Http/Controllers/Api/AuthController.php`

Hozzáadott metódusok:
- `forgotPassword(Request $request)` - Jelszó visszaállítási link küldése
- `resetPassword(Request $request)` - Új jelszó beállítása tokennel

**Használt importok:**
```php
use App\Mail\PasswordResetEmail;
use Illuminate\Support\Facades\DB;
```

#### Routes

**Fájl:** `routes/api.php`

```php
// Password Reset Routes
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
```

### Frontend (Nuxt.js)

#### Oldalak

##### 1. Elfelejtett jelszó oldal
**Fájl:** `app/pages/forgot-password.vue`

**Funkciók:**
- Email cím bekérése
- API hívás a `/forgot-password` végpontra
- Sikeres/hiba üzenetek megjelenítése
- Linkek a bejelentkezéshez és regisztrációhoz
- Ugyanaz a design rendszer, mint a login/register oldalakon

**Használt komponensek:**
- InkiInput (email mező)
- InkiButton (submit gomb)
- LogoWide (logo)
- Heroicons (EnvelopeIcon)

##### 2. Jelszó visszaállítás oldal
**Fájl:** `app/pages/reset-password.vue`

**Funkciók:**
- Token és email kiolvasása az URL paraméterekből
- Új jelszó és jelszó megerősítés bekérése
- Email mező letiltva (csak megjelenítés)
- Jelszó egyezés validáció
- Jelszó hossz validáció (minimum 8 karakter)
- API hívás a `/reset-password` végpontra
- Sikeres jelszó változtatás után átirányítás a login oldalra
- Sikeres/hiba üzenetek megjelenítése

**Használt komponensek:**
- InkiInput (email, jelszó mezők)
- InkiButton (submit gomb)
- LogoWide (logo)
- Heroicons (EnvelopeIcon, LockClosedIcon)

**URL paraméterek:**
```
/reset-password?token=RANDOM_TOKEN&email=user@example.com
```

##### 3. Login oldal frissítés
**Fájl:** `app/pages/login.vue`

**Módosítás:**
Az "Elfelejtett jelszó?" link most a `/forgot-password` oldalra mutat:
```vue
<NuxtLink to="/forgot-password" class="font-medium text-primary hover:underline">
  Elfelejtett jelszó?
</NuxtLink>
```

## Biztonsági szempontok

1. **Token hash-elés:** A tokenek hash-elve vannak tárolva az adatbázisban
2. **Token lejárat:** 60 perces időkorlát
3. **Email rejtés:** Nem árulja el, hogy létezik-e az email cím
4. **Sessionök törlése:** Sikeres jelszóváltoztatás után minden auth token törlődik
5. **Régi tokenek törlése:** Új token kérésekor a régiek automatikusan törlődnek

## Tesztelési lépések

1. **Elfelejtett jelszó kérése:**
   - Látogass el a `/forgot-password` oldalra
   - Add meg egy létező felhasználó email címét
   - Ellenőrizd, hogy megérkezik-e az email

2. **Jelszó visszaállítás:**
   - Nyisd meg az emailben kapott linket
   - Add meg az új jelszót kétszer
   - Ellenőrizd, hogy sikeres-e a visszaállítás
   - Próbálj meg bejelentkezni az új jelszóval

3. **Token lejárat:**
   - Várj 60 percnél többet a link megnyitása előtt
   - Ellenőrizd, hogy lejárt token hibaüzenetet kapsz-e

4. **Érvénytelen token:**
   - Módosítsd a token paramétert az URL-ben
   - Ellenőrizd, hogy érvénytelen token hibaüzenetet kapsz-e

## Konfigurációs követelmények

### Laravel (.env)
```env
FRONTEND_URL=http://localhost:3000
MAIL_MAILER=smtp
MAIL_HOST=your-mail-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@inki.hu
MAIL_FROM_NAME="Inki"
```

### Nuxt (nuxt.config.ts)
```typescript
export default defineNuxtConfig({
  runtimeConfig: {
    public: {
      apiUrl: process.env.NUXT_PUBLIC_API_URL || 'http://localhost:8000/api'
    }
  }
})
```

## Hibakezelés

Az implementáció kezeli a következő hibákat:
- Érvénytelen email formátum
- Nem létező felhasználó (rejtett üzenet)
- Lejárt token
- Érvénytelen token
- Jelszó nem egyezik meg
- Jelszó túl rövid (< 8 karakter)
- Email küldési hibák
- Hálózati hibák

## Fejlesztési lehetőségek

- Rate limiting a végpontokra (brute force védelem)
- CAPTCHA integráció
- Többnyelvűség támogatás
- Jelszó erősség indikátor
- Biztonsági kérdések opció
- 2FA integráció

## Státusz

✅ Backend API implementálva
✅ Email template megvan
✅ Frontend oldalak létrehozva
✅ Login oldal frissítve
✅ Dokumentáció elkészítve

## Kapcsolódó fájlok

### Backend
- `app/Http/Controllers/Api/AuthController.php`
- `app/Mail/PasswordResetEmail.php`
- `resources/views/emails/password-reset.blade.php`
- `routes/api.php`

### Frontend
- `app/pages/forgot-password.vue`
- `app/pages/reset-password.vue`
- `app/pages/login.vue`

### Dokumentáció
- `docs/setup/PASSWORD_RESET_IMPLEMENTATION.md` (ez a fájl)
