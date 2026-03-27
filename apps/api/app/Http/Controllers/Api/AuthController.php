<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use App\Mail\WelcomeEmail;
use App\Mail\PasswordResetEmail;
use Illuminate\Support\Facades\DB;
use App\Services\NewsletterService;

class AuthController extends Controller
{
    public function register(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'subscribe_to_newsletter' => 'nullable|boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user', // Explicitly set role for new registrations
        ]);

        // Handle newsletter subscription
        if ($request->boolean('subscribe_to_newsletter')) {
            $newsletterService = app(NewsletterService::class);
            $newsletterService->updateUserPreferences($user, [
                'weekly_digest' => true,
                'featured_properties' => true,
                'price_alerts' => true,
                'new_listings' => true,
                'marketing_emails' => true,
            ]);
        }

        // Send welcome email (sync for DO App Platform without worker)
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));
        } catch (\Exception $e) {
            \Log::error('Welcome email failed: ' . $e->getMessage());
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    public function login(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['A megadott bejelentkezési adatok helytelenek.'],
            ]);
        }

        // Revoke previous tokens if needed
        // $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    public function logout(Request $request): \Illuminate\Http\JsonResponse
    {
        // Revoke the token that was used to authenticate the current request
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function user(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user()->load(['profilePicture', 'company:id,name']);

        $userData = $user->toArray();

        // Add profile picture URL if exists
        if ($user->profilePicture) {
            $userData['profile_picture'] = [
                'id' => $user->profilePicture->id,
                'url' => $user->profilePicture->url,
                'name' => $user->profilePicture->name,
            ];
        } else {
            $userData['profile_picture'] = null;
        }

        // Determine partner_role for company users
        if ($user->company_id && $user->role === 'company-user') {
            $oldestMemberId = User::where('company_id', $user->company_id)->orderBy('id')->value('id');
            $userData['partner_role'] = $user->id === $oldestMemberId ? 'owner' : 'agent';
        }

        return response()->json($userData);
    }

    /**
     * Upload or update profile picture
     */
    public function uploadProfilePicture(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'photo' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:10240', // 10MB max
        ]);

        $user = $request->user();

        try {
            // Use media controller to upload
            $mediaController = new \App\Modules\Media\Http\Controllers\MediaController();

            // Create a new request for media upload
            $mediaRequest = new Request();
            $mediaRequest->files->set('file', $request->file('photo'));
            $mediaRequest->merge([
                'collection' => 'user_avatars',
                'mediable_type' => User::class,
                'mediable_id' => $user->id
            ]);
            $mediaRequest->setUserResolver($request->getUserResolver());

            $response = $mediaController->upload($mediaRequest);
            $responseData = json_decode($response->getContent(), true);

            if (!$responseData['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload profile picture',
                ], 500);
            }

            // Delete old profile picture if exists
            if ($user->profile_picture_id) {
                $oldPicture = \App\Modules\Media\Models\Media::find($user->profile_picture_id);
                if ($oldPicture) {
                    $oldPicture->forceDelete();
                }
            }

            // Update user with new profile picture
            $user->update([
                'profile_picture_id' => $responseData['data']['id']
            ]);

            $user->load('profilePicture');

            return response()->json([
                'success' => true,
                'message' => 'Profile picture uploaded successfully',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'profile_picture' => [
                        'id' => $user->profilePicture->id,
                        'url' => $user->profilePicture->url,
                        'name' => $user->profilePicture->name,
                    ]
                ],
            ]);

        } catch (\Exception $e) {
            \Log::error('Profile picture upload error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error uploading profile picture',
            ], 500);
        }
    }

    /**
     * Delete profile picture
     */
    public function deleteProfilePicture(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        if (!$user->profile_picture_id) {
            return response()->json([
                'success' => false,
                'message' => 'No profile picture to delete',
            ], 404);
        }

        try {
            $profilePicture = \App\Modules\Media\Models\Media::find($user->profile_picture_id);

            if ($profilePicture) {
                $profilePicture->forceDelete();
            }

            $user->update(['profile_picture_id' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture deleted successfully',
            ]);

        } catch (\Exception $e) {
            \Log::error('Profile picture deletion error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error deleting profile picture',
            ], 500);
        }
    }

    /**
     * Update user profile settings
     */
    public function updateProfile(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'first_name' => 'sometimes|nullable|string|max:255',
            'last_name' => 'sometimes|nullable|string|max:255',
            'phone' => 'sometimes|nullable|string|max:20',
            'show_phone' => 'sometimes|boolean',
        ]);

        // Update the name field if first_name or last_name changed
        if (isset($validated['first_name']) || isset($validated['last_name'])) {
            $firstName = $validated['first_name'] ?? $user->first_name ?? '';
            $lastName = $validated['last_name'] ?? $user->last_name ?? '';
            $validated['name'] = trim($firstName . ' ' . $lastName);
        }

        $user->update($validated);

        // Reload user with profile picture
        $user->load('profilePicture');
        $userData = $user->toArray();

        // Format profile picture
        if ($user->profilePicture) {
            $userData['profile_picture'] = [
                'id' => $user->profilePicture->id,
                'url' => $user->profilePicture->url,
                'name' => $user->profilePicture->name,
            ];
        } else {
            $userData['profile_picture'] = null;
        }

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $userData,
        ]);
    }

    /**
     * Handle Google OAuth authentication
     */
    public function googleAuth(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'access_token' => 'required|string',
            'subscribe_to_newsletter' => 'nullable|boolean',
        ]);

        try {
            // Verify the Google token and get user info
            $response = Http::get('https://www.googleapis.com/oauth2/v3/userinfo', [
                'access_token' => $request->access_token,
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Invalid Google token'
                ], 401);
            }

            $googleUser = $response->json();

            // Find or create user
            $user = User::where('email', $googleUser['email'])->first();
            $isNewUser = false;

            if (!$user) {
                $isNewUser = true;
                // Create new user
                $user = User::create([
                    'name' => $googleUser['name'] ?? '',
                    'first_name' => $googleUser['given_name'] ?? '',
                    'last_name' => $googleUser['family_name'] ?? '',
                    'email' => $googleUser['email'],
                    'password' => Hash::make(Str::random(32)), // Random password for OAuth users
                    'email_verified_at' => now(), // Google emails are verified
                    'role' => 'user', // Explicitly set role for OAuth users
                    'registration_provider' => 'google',
                ]);

                // Handle newsletter subscription for new users
                if ($request->boolean('subscribe_to_newsletter')) {
                    $newsletterService = app(NewsletterService::class);
                    $newsletterService->updateUserPreferences($user, [
                        'weekly_digest' => true,
                        'featured_properties' => true,
                        'price_alerts' => true,
                        'new_listings' => true,
                        'marketing_emails' => true,
                    ]);
                }

                // Send welcome email to new users (sync for DO App Platform without worker)
                try {
                    Mail::to($user->email)->send(new WelcomeEmail($user));
                } catch (\Exception $e) {
                    \Log::error('Welcome email failed for Google OAuth: ' . $e->getMessage());
                }
            }

            // Create token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            \Log::error('Google authentication error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Hiba történt a bejelentkezés során.',
            ], 500);
        }
    }

    /**
     * Handle Facebook OAuth authentication
     */
    public function facebookAuth(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            // Verify the Facebook token and get user info
            $response = Http::get('https://graph.facebook.com/me', [
                'fields' => 'id,name,email,first_name,last_name',
                'access_token' => $request->access_token,
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Invalid Facebook token'
                ], 401);
            }

            $facebookUser = $response->json();

            // Facebook doesn't always provide email
            if (empty($facebookUser['email'])) {
                return response()->json([
                    'message' => 'Email is required. Please allow email access in Facebook permissions.'
                ], 422);
            }

            // Find or create user
            $user = User::where('email', $facebookUser['email'])->first();
            $isNewUser = false;

            if (!$user) {
                $isNewUser = true;
                // Create new user
                $user = User::create([
                    'name' => $facebookUser['name'] ?? '',
                    'first_name' => $facebookUser['first_name'] ?? '',
                    'last_name' => $facebookUser['last_name'] ?? '',
                    'email' => $facebookUser['email'],
                    'password' => Hash::make(Str::random(32)), // Random password for OAuth users
                    'email_verified_at' => now(), // Facebook emails are verified
                    'role' => 'user', // Explicitly set role for OAuth users
                ]);

                // Send welcome email to new users (sync for DO App Platform without worker)
                try {
                    Mail::to($user->email)->send(new WelcomeEmail($user));
                } catch (\Exception $e) {
                    \Log::error('Welcome email failed for Facebook OAuth: ' . $e->getMessage());
                }
            }

            // Create token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            \Log::error('Facebook authentication error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Hiba történt a bejelentkezés során.',
            ], 500);
        }
    }

    /**
     * Send password reset link
     */
    public function forgotPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Don't reveal whether the email exists or not for security
            return response()->json([
                'success' => true,
                'message' => 'Ha a megadott email cím létezik, küldtünk egy jelszó visszaállítási linket.'
            ]);
        }

        // Generate a unique token
        $token = Str::random(64);

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->delete();

        // Store the token
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Send the email
        try {
            Mail::to($user->email)->send(new PasswordResetEmail($user, $token));
        } catch (\Exception $e) {
            \Log::error('Password reset email failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Hiba történt az email küldése során.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ha a megadott email cím létezik, küldtünk egy jelszó visszaállítási linket.'
        ]);
    }

    /**
     * Reset password with token
     */
    public function resetPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Find the token
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Érvénytelen vagy lejárt token.'
            ], 400);
        }

        // Check if token is expired (60 minutes)
        if (now()->diffInMinutes($resetRecord->created_at) > 60) {
            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();

            return response()->json([
                'success' => false,
                'message' => 'A token lejárt. Kérj új jelszó visszaállítási linket.'
            ], 400);
        }

        // Verify token
        if (!Hash::check($request->token, $resetRecord->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Érvénytelen token.'
            ], 400);
        }

        // Update password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Felhasználó nem található.'
            ], 404);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Delete the token
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // Revoke all existing tokens for security
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'A jelszó sikeresen megváltozott.'
        ]);
    }

}
