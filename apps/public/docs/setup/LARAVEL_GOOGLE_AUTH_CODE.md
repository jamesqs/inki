# Laravel Google Auth - Quick Implementation Guide

## Step 1: Create the Controller

Create a new file: `app/Http/Controllers/Api/Auth/GoogleAuthController.php`

```php
<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function handleGoogleAuth(Request $request)
    {
        try {
            // Validate incoming request
            $validated = $request->validate([
                'access_token' => 'required|string',
                'email' => 'required|email',
                'name' => 'required|string',
                'google_id' => 'required|string',
                'picture' => 'nullable|string',
                'email_verified' => 'required|boolean',
            ]);

            // Find existing user by email or google_id
            $user = User::where('email', $validated['email'])
                ->orWhere('google_id', $validated['google_id'])
                ->first();

            if (!$user) {
                // Split name into first and last name
                $nameParts = explode(' ', trim($validated['name']), 2);
                $firstName = $nameParts[0] ?? '';
                $lastName = $nameParts[1] ?? '';

                // Create new user
                $user = User::create([
                    'email' => $validated['email'],
                    'name' => $validated['name'],
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'google_id' => $validated['google_id'],
                    'avatar' => $validated['picture'] ?? null,
                    'email_verified_at' => $validated['email_verified'] ? now() : null,
                    'password' => bcrypt(Str::random(32)), // Random password for OAuth users
                ]);
            } else {
                // Update existing user with Google info
                $user->update([
                    'google_id' => $validated['google_id'],
                    'avatar' => $validated['picture'] ?? $user->avatar,
                    'email_verified_at' => $validated['email_verified'] ? now() : $user->email_verified_at,
                ]);
            }

            // Create Sanctum token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Google Auth Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Authentication failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
```

## Step 2: Add the Route

Add to `routes/api.php`:

```php
use App\Http\Controllers\Api\Auth\GoogleAuthController;

// Google OAuth route
Route::post('/auth/google', [GoogleAuthController::class, 'handleGoogleAuth']);
```

## Step 3: Update Users Table Migration (if needed)

If you don't have these columns yet, create a migration:

```bash
php artisan make:migration add_oauth_columns_to_users_table
```

Then add in the migration file:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('facebook_id')->nullable()->unique()->after('google_id');
            $table->string('avatar')->nullable()->after('email_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'facebook_id', 'avatar']);
        });
    }
};
```

Run the migration:
```bash
php artisan migrate
```

## Step 4: Update User Model

Add to `app/Models/User.php`:

```php
protected $fillable = [
    'name',
    'first_name',
    'last_name',
    'email',
    'password',
    'google_id',
    'facebook_id',
    'avatar',
    'email_verified_at',
];
```

## Step 5: Test the Endpoint

You can test the Laravel endpoint directly with curl:

```bash
curl -X POST http://inki.api.test/api/auth/google \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "access_token": "ya29.a0AfH6SMBx...",
    "email": "test@example.com",
    "name": "Test User",
    "google_id": "123456789",
    "picture": "https://example.com/photo.jpg",
    "email_verified": true
  }'
```

Expected response:
```json
{
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Test User",
    "first_name": "Test",
    "last_name": "User",
    "email": "test@example.com",
    "google_id": "123456789",
    "avatar": "https://example.com/photo.jpg",
    "email_verified_at": "2024-01-01T00:00:00.000000Z",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

## Troubleshooting

### Error: "Route [auth/google] not defined"
- Make sure you've added the route to `routes/api.php`
- Clear route cache: `php artisan route:clear`
- Check routes: `php artisan route:list | grep google`

### Error: "Class GoogleAuthController does not exist"
- Make sure the file is in the correct location
- Run: `composer dump-autoload`

### Error: "SQLSTATE[42S22]: Column not found"
- Run the migration: `php artisan migrate`
- Check your database has the new columns

### Error: "Call to a member function createToken() on null"
- Make sure Laravel Sanctum is installed: `composer require laravel/sanctum`
- Publish config: `php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"`
- Run migrations: `php artisan migrate`
- Add Sanctum middleware to `app/Http/Kernel.php`

### CORS Issues
If you get CORS errors, add to `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => ['http://localhost:3000'],
'allowed_headers' => ['*'],
'supports_credentials' => true,
```

## Testing the Full Flow

1. Start Laravel: `php artisan serve` (or use Laravel Valet/Herd)
2. Start Nuxt: `npm run dev`
3. Go to `http://localhost:3000/login`
4. Click "Continue with Google"
5. Authenticate with Google
6. You should be redirected back and logged in!

## What Happens Behind the Scenes

1. User clicks "Continue with Google" on Nuxt app
2. User is redirected to Google OAuth page
3. User authenticates with Google
4. Google redirects back to: `http://localhost:3000/auth/google/callback?code=xxxxx`
5. Nuxt callback page sends code to: `/api/auth/google/callback` (Nuxt server endpoint)
6. Nuxt server exchanges code for Google access token
7. Nuxt server gets user info from Google
8. Nuxt server sends user info to: `http://inki.api.test/api/auth/google` (Laravel)
9. Laravel creates/updates user and returns token
10. Nuxt stores token and redirects to dashboard
