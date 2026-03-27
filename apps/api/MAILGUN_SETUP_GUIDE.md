# Mailgun Email Rendszer - Gyors Telepítési Útmutató

## Elkészült Funkciók ✅

### Email Típusok
1. **Regisztrációs Email** (`WelcomeEmail`)
   - Üdvözlő üzenet új felhasználóknak
   - Platform funkciók ismertetése

2. **Jelszó Visszaállítási Email** (`PasswordResetEmail`)
   - Token-es jelszó visszaállítási link
   - Biztonsági információk

3. **Ingatlan Feltöltve Email** (`EstateUploadedEmail`)
   - Visszaigazolás feltöltés után
   - Ellenőrzési folyamat ismertetése

4. **Ingatlan Jóváhagyva Email** (`EstateApprovedEmail`)
   - Jóváhagyási értesítés
   - Sikeres publikálás információk

5. **Ingatlan Elutasítva Email** (`EstateRejectedEmail`)
   - Elutasítási okkal
   - Szerkesztési útmutatás

## Gyors Telepítés (5 perc)

### 1. Környezeti Változók Beállítása

Nyisd meg a `.env` fájlt és add hozzá:

```env
MAIL_MAILER=mailgun
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="Inki"

MAILGUN_DOMAIN=your-mailgun-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-api-key
MAILGUN_ENDPOINT=api.mailgun.net
```

**Honnan szerezzem be ezeket?**
1. Regisztrálj: https://www.mailgun.com/
2. Menj a Dashboard → Sending → Domains
3. Válaszd ki a domain-t vagy hozz létre újat
4. Másold ki a "Domain" és "API Key" értékeket

### 2. Cache Törlés (Fontos!)

```bash
php artisan config:clear
php artisan cache:clear
```

### 3. Tesztelés

#### Módszer 1: Email Preview (Böngésző)
Nyisd meg a böngészőben:
- http://localhost:8000/api/email-preview/welcome
- http://localhost:8000/api/email-preview/password-reset
- http://localhost:8000/api/email-preview/estate-uploaded
- http://localhost:8000/api/email-preview/estate-approved
- http://localhost:8000/api/email-preview/estate-rejected

#### Módszer 2: Tinker (Konzol)
```bash
php artisan tinker
```

```php
// Teszt user létrehozása
$user = \App\Models\User::first();

// Regisztrációs email küldése
Mail::to('test@example.com')->send(new \App\Mail\WelcomeEmail($user));

// Log-ban ellenőrzés
exit
```

```bash
tail -f storage/logs/laravel.log
```

## Használat a Kódban

### Regisztráció után
```php
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;

Mail::to($user->email)->send(new WelcomeEmail($user));
```

### Jelszó visszaállítás
```php
use App\Mail\PasswordResetEmail;

$token = Str::random(64);
Mail::to($user->email)->send(new PasswordResetEmail($user, $token));
```

### Ingatlan feltöltés után
```php
use App\Mail\EstateUploadedEmail;

Mail::to($user->email)->send(new EstateUploadedEmail($estate, $user));
```

### Ingatlan jóváhagyás
```php
use App\Mail\EstateApprovedEmail;

Mail::to($estate->user->email)->send(new EstateApprovedEmail($estate, $estate->user));
```

### Ingatlan elutasítás
```php
use App\Mail\EstateRejectedEmail;

$reason = 'Hiányos leírás és rossz minőségű képek.';
Mail::to($estate->user->email)->send(
    new EstateRejectedEmail($estate, $estate->user, $reason)
);
```

## Fájlok Elhelyezkedése

```
api/
├── app/
│   ├── Mail/                          # Email osztályok
│   │   ├── WelcomeEmail.php
│   │   ├── PasswordResetEmail.php
│   │   ├── EstateUploadedEmail.php
│   │   ├── EstateApprovedEmail.php
│   │   └── EstateRejectedEmail.php
│   └── Http/Controllers/Api/
│       └── EmailPreviewController.php  # Preview controller
├── resources/views/emails/            # Email template-ek
│   ├── layout.blade.php              # Base layout
│   ├── welcome.blade.php
│   ├── password-reset.blade.php
│   ├── estate-uploaded.blade.php
│   ├── estate-approved.blade.php
│   └── estate-rejected.blade.php
├── config/
│   ├── mail.php                      # Mail konfiguráció (frissítve)
│   └── services.php                  # Mailgun konfiguráció (frissítve)
├── routes/
│   └── api.php                       # Preview route-ok (frissítve)
├── EMAIL_INTEGRATION.md              # Részletes dokumentáció
├── MAILGUN_SETUP_GUIDE.md           # Ez a fájl
└── .env.example.mailgun             # Példa konfiguráció
```

## Production Checklist ✅

Mielőtt élesbe raknád:

- [ ] Mailgun domain verifikálva (DNS rekordok)
- [ ] `MAIL_FROM_ADDRESS` egyezik a Mailgun domain-nel
- [ ] `APP_ENV=production` beállítva
- [ ] Email preview route-ok letiltva (automatikus production-ban)
- [ ] Queue konfigurálva (`QUEUE_CONNECTION=database` vagy `redis`)
- [ ] Queue worker fut (`php artisan queue:work`)
- [ ] Email template-ek tesztelve különböző kliensekben
- [ ] Biztonsági mentés készítve

## Gyakori Hibák

### "Client error: 403 Forbidden"
**Megoldás:** Ellenőrizd a `MAILGUN_DOMAIN` és `MAILGUN_SECRET` értékeket.

### "Address in mailbox given [] does not comply"
**Megoldás:** Állítsd be a `MAIL_FROM_ADDRESS` értéket.

### Email nem érkezik meg
1. Ellenőrizd a Mailgun Dashboard → Logs menüpontot
2. Nézd meg a `storage/logs/laravel.log` fájlt
3. Futtasd: `php artisan config:clear`

### Preview route-ok nem működnek
**Megoldás:** Csak local/development környezetben érhetőek el. Ellenőrizd: `APP_ENV=local`

## Queue-zott Email Küldés (Ajánlott Production-ban)

### Setup
```bash
# Database queue használata
php artisan queue:table
php artisan migrate
```

`.env`:
```env
QUEUE_CONNECTION=database
```

### Használat
```php
// Azonnali
Mail::to($user->email)->send(new WelcomeEmail($user));

// Queue-ba rakva (ajánlott)
Mail::to($user->email)->queue(new WelcomeEmail($user));

// Késleltetett (5 perc múlva)
Mail::to($user->email)->later(now()->addMinutes(5), new WelcomeEmail($user));
```

### Worker Futtatás
```bash
# Foreground
php artisan queue:work

# Background (production)
php artisan queue:work --daemon
```

## További Testreszabás

### Email Design Módosítása
Szerkeszd: `resources/views/emails/layout.blade.php`

### Email Subject Módosítása
Szerkeszd a Mailable osztály `envelope()` metódusát:
```php
public function envelope(): Envelope
{
    return new Envelope(
        subject: 'Saját tárgy szöveg',
    );
}
```

## Support

- **Részletes Dokumentáció:** Lásd `EMAIL_INTEGRATION.md`
- **Mailgun Docs:** https://documentation.mailgun.com/
- **Laravel Mail Docs:** https://laravel.com/docs/mail

## Következő Lépések

1. ✅ Állítsd be a Mailgun account-ot
2. ✅ Másold be a `.env` változókat
3. ✅ Teszteld az email preview-kat
4. ✅ Integrálj emaileket a controllerekbe
5. ✅ Állítsd be a queue-t production-hoz
6. ✅ Verifikáld a Mailgun domain-t élesbe rakás előtt

---

**Készen állsz!** 🚀 Az email rendszer teljesen konfigurálva és készen áll a használatra.
