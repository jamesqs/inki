# Email Rendszer Integráció - Mailgun

## Beállítás

### 1. Mailgun Konfiguráció

Állítsd be a következő környezeti változókat a `.env` fájlban:

```env
MAIL_MAILER=mailgun
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="Inki"

MAILGUN_DOMAIN=your-mailgun-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-api-key
MAILGUN_ENDPOINT=api.mailgun.net
```

### 2. Mailgun Account Beállítása

1. Regisztrálj a [Mailgun](https://www.mailgun.com/) oldalon
2. Hozz létre egy új domain-t vagy használd a sandbox domain-t teszteléshez
3. Másold ki az API Key-t a Dashboard-ról
4. Add hozzá a domain-t a Mailgun-ban és állítsd be a DNS rekordokat

## Elérhető Email Típusok

### 1. Admin Értesítés - Ingatlan Felülvizsgálatra Várva

**Mailable osztály:** `App\Mail\AdminEstateSubmittedEmail`

**Mikor megy ki:** Amikor egy felhasználó beküld egy ingatlant felülvizsgálatra

**Használat:**
```php
use App\Mail\AdminEstateSubmittedEmail;
use Illuminate\Support\Facades\Mail;

$adminEmail = config('app.admin_email');
Mail::to($adminEmail)->send(new AdminEstateSubmittedEmail($estate, $user));
```

**Példa integráció az EstateController-ben:**
```php
use App\Mail\AdminEstateSubmittedEmail;
use Illuminate\Support\Facades\Mail;

public function submitForReview(Request $request, $estateId)
{
    $user = $request->user();
    $estate = Estate::findOrFail($estateId);

    if ($estate->submitForReview()) {
        // Send notification email to admin
        $adminEmail = config('app.admin_email');
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new AdminEstateSubmittedEmail($estate, $user));
            } catch (\Exception $e) {
                \Log::error('Admin estate notification email failed: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'Estate submitted for review']);
    }
}
```

**Konfiguráció:**
```env
ADMIN_EMAIL=james.qs@me.com
```

### 2. Regisztrációs Email

**Mailable osztály:** `App\Mail\WelcomeEmail`

**Használat:**
```php
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;

// Regisztráció után
Mail::to($user->email)->send(new WelcomeEmail($user));
```

**Példa integráció a RegisterController-ben:**
```php
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;

public function register(Request $request)
{
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Email küldése
    Mail::to($user->email)->send(new WelcomeEmail($user));

    return response()->json(['user' => $user]);
}
```

### 2. Jelszó Visszaállítási Email

**Mailable osztály:** `App\Mail\PasswordResetEmail`

**Használat:**
```php
use App\Mail\PasswordResetEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

// Token generálás
$token = Str::random(64);

// Email küldése
Mail::to($user->email)->send(new PasswordResetEmail($user, $token));
```

**Példa integráció:**
```php
use App\Mail\PasswordResetEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

public function forgotPassword(Request $request)
{
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    $token = Str::random(64);

    // Token mentése az adatbázisba
    DB::table('password_reset_tokens')->insert([
        'email' => $user->email,
        'token' => Hash::make($token),
        'created_at' => now()
    ]);

    // Email küldése
    Mail::to($user->email)->send(new PasswordResetEmail($user, $token));

    return response()->json(['message' => 'Password reset email sent']);
}
```

### 3. Ingatlan Feltöltve Email

**Mailable osztály:** `App\Mail\EstateUploadedEmail`

**Használat:**
```php
use App\Mail\EstateUploadedEmail;
use Illuminate\Support\Facades\Mail;

// Ingatlan létrehozása után
Mail::to($user->email)->send(new EstateUploadedEmail($estate, $user));
```

**Példa integráció az EstateController-ben:**
```php
use App\Mail\EstateUploadedEmail;
use Illuminate\Support\Facades\Mail;

public function store(Request $request)
{
    $estate = Estate::create([
        'user_id' => auth()->id(),
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'status' => 'pending', // Ellenőrzésre vár
        // ... további mezők
    ]);

    $user = auth()->user();

    // Email küldése
    Mail::to($user->email)->send(new EstateUploadedEmail($estate, $user));

    return response()->json(['estate' => $estate]);
}
```

### 4. Ingatlan Jóváhagyva Email

**Mailable osztály:** `App\Mail\EstateApprovedEmail`

**Használat:**
```php
use App\Mail\EstateApprovedEmail;
use Illuminate\Support\Facades\Mail;

// Ingatlan jóváhagyása után
Mail::to($estate->user->email)->send(new EstateApprovedEmail($estate, $estate->user));
```

**Példa integráció az Admin Controller-ben:**
```php
use App\Mail\EstateApprovedEmail;
use Illuminate\Support\Facades\Mail;

public function approve($id)
{
    $estate = Estate::findOrFail($id);

    $estate->update([
        'status' => 'approved',
        'accepted' => true,
        'reviewed_at' => now(),
        'reviewed_by' => auth()->id(),
        'published_at' => now(),
    ]);

    // Email küldése a tulajdonosnak
    Mail::to($estate->user->email)->send(new EstateApprovedEmail($estate, $estate->user));

    return response()->json(['message' => 'Estate approved', 'estate' => $estate]);
}
```

### 5. Ingatlan Elutasítva Email

**Mailable osztály:** `App\Mail\EstateRejectedEmail`

**Használat:**
```php
use App\Mail\EstateRejectedEmail;
use Illuminate\Support\Facades\Mail;

// Ingatlan elutasítása után
Mail::to($estate->user->email)->send(
    new EstateRejectedEmail($estate, $estate->user, $rejectionReason)
);
```

**Példa integráció az Admin Controller-ben:**
```php
use App\Mail\EstateRejectedEmail;
use Illuminate\Support\Facades\Mail;

public function reject(Request $request, $id)
{
    $request->validate([
        'rejection_reason' => 'required|string|max:500'
    ]);

    $estate = Estate::findOrFail($id);

    $estate->update([
        'status' => 'rejected',
        'accepted' => false,
        'rejection_reason' => $request->rejection_reason,
        'reviewed_at' => now(),
        'reviewed_by' => auth()->id(),
    ]);

    // Email küldése a tulajdonosnak
    Mail::to($estate->user->email)->send(
        new EstateRejectedEmail($estate, $estate->user, $request->rejection_reason)
    );

    return response()->json(['message' => 'Estate rejected', 'estate' => $estate]);
}
```

## Queue-zott Email Küldés (Ajánlott)

Az emailek queue-ba helyezése javítja a teljesítményt és a felhasználói élményt:

```php
use Illuminate\Support\Facades\Mail;

// Azonnal
Mail::to($user->email)->send(new WelcomeEmail($user));

// Queue-ba helyezve
Mail::to($user->email)->queue(new WelcomeEmail($user));

// Késleltetett küldés (5 perc múlva)
Mail::to($user->email)->later(now()->addMinutes(5), new WelcomeEmail($user));
```

### Queue Worker Futtatása

```bash
php artisan queue:work
```

## Tesztelés

### Email Preview Route-ok

Használd a `routes/api.php`-ban létrehozott preview route-okat az emailek megtekintéséhez:

```php
// Welcome email
GET /api/email-preview/welcome

// Password reset
GET /api/email-preview/password-reset

// Estate uploaded
GET /api/email-preview/estate-uploaded

// Estate approved
GET /api/email-preview/estate-approved

// Estate rejected
GET /api/email-preview/estate-rejected

// Admin notification (estate submitted)
GET /api/email-preview/admin-estate-submitted
```

### Log Driver Használata Teszteléshez

Fejlesztés során használd a log driver-t:

```env
MAIL_MAILER=log
```

Az emailek a `storage/logs/laravel.log` fájlban jelennek meg.

### Mailtrap Használata

Teszteléshez ajánlott a [Mailtrap](https://mailtrap.io/):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
```

## Gyakori Hibák és Megoldások

### 1. "Client error: 403 Forbidden"

**Ok:** Hibás API kulcs vagy domain.
**Megoldás:** Ellenőrizd a `MAILGUN_DOMAIN` és `MAILGUN_SECRET` értékeket.

### 2. "Connection could not be established"

**Ok:** Tűzfal vagy proxy blokkolja a kapcsolatot.
**Megoldás:** Ellenőrizd a tűzfal beállításokat vagy használj VPN-t.

### 3. "Address in mailbox given [] does not comply"

**Ok:** Hiányzó vagy érvénytelen MAIL_FROM_ADDRESS.
**Megoldás:** Állítsd be a `MAIL_FROM_ADDRESS` értéket a `.env` fájlban.

## További Testreszabás

### Email Template Szerkesztése

Az email template-ek a `resources/views/emails/` könyvtárban találhatók:

- `layout.blade.php` - Alapértelmezett layout
- `welcome.blade.php` - Regisztrációs email
- `password-reset.blade.php` - Jelszó visszaállítás
- `estate-uploaded.blade.php` - Ingatlan feltöltve
- `estate-approved.blade.php` - Ingatlan jóváhagyva
- `estate-rejected.blade.php` - Ingatlan elutasítva

### Email Subject Módosítása

Szerkeszd a `envelope()` metódust a Mailable osztályban:

```php
public function envelope(): Envelope
{
    return new Envelope(
        subject: 'Saját tárgy szöveg',
    );
}
```

## Best Practices

1. **Mindig használj queue-t** az emailek küldéséhez production környezetben
2. **Ellenőrizd a user létezését** email küldés előtt
3. **Logold az email küldési hibákat** későbbi debugging céljából
4. **Ne küldj túl gyakran emaileket** ugyanannak a user-nek (rate limiting)
5. **Teszteld az emaileket** különböző email kliensekben (Gmail, Outlook, stb.)
6. **Használj unsubscribe linket** marketing emailekben (GDPR compliance)
7. **Személyre szabott tartalom** - használd a user nevét és releváns adatokat

## Monitoring

Mailgun Dashboard-ján nyomon követheted:
- Küldött emailek száma
- Bounce rate
- Complaint rate
- Open rate (ha követést engedélyezel)
- Click rate

## Support

Ha bármilyen kérdésed van:
- Mailgun dokumentáció: https://documentation.mailgun.com/
- Laravel Mail dokumentáció: https://laravel.com/docs/mail
