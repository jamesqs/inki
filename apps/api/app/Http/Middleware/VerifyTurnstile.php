<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VerifyTurnstile
{
    public function handle(Request $request, Closure $next): Response
    {
        // Skip in testing/local environment
        if (app()->environment('local', 'testing')) {
            return $next($request);
        }

        $secret = config('services.turnstile.secret_key');

        if (!$secret) {
            Log::warning('Turnstile secret key not configured, skipping verification');
            return $next($request);
        }

        $token = $request->input('cf_turnstile_token') ?? $request->header('X-Turnstile-Token');

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Bot verification token is missing.',
            ], 422);
        }

        try {
            $response = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);

            $result = $response->json();

            if (!($result['success'] ?? false)) {
                Log::warning('Turnstile verification failed', [
                    'ip' => $request->ip(),
                    'error_codes' => $result['error-codes'] ?? [],
                    'url' => $request->fullUrl(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Bot verification failed. Please try again.',
                ], 403);
            }
        } catch (\Exception $e) {
            Log::error('Turnstile verification error', [
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            // Fail closed — block request if Turnstile service is unreachable
            return response()->json([
                'success' => false,
                'message' => 'A biztonsági ellenőrzés jelenleg nem elérhető. Kérjük, próbáld újra később.',
            ], 503);
        }

        return $next($request);
    }
}
