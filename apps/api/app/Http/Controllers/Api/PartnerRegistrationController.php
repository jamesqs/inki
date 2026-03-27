<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Companies\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PartnerRegistrationController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            // User fields
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',

            // Company fields
            'company_name' => 'required|string|max:255',
            'company_city' => 'required|string|max:100',
            'company_county' => 'required|string|max:100',
            'company_zip' => 'required|string|max:20',
            'company_address' => 'required|string|max:500',
            'company_phone' => 'required|string|max:20|unique:companies,phone',
            'company_email' => 'required|email|max:255|unique:companies,email',
            'company_website' => 'nullable|url|max:255',
            'company_vat_number' => 'required|string|max:50|unique:companies,vat_number',
            'company_registration_number' => 'nullable|string|max:50|unique:companies,registration_number',
        ], [
            'email.unique' => 'Ez az email cím már foglalt.',
            'company_phone.unique' => 'Ez a telefonszám már egy másik cégnél regisztrálva van.',
            'company_email.unique' => 'Ez az email cím már egy másik cégnél regisztrálva van.',
            'company_vat_number.unique' => 'Ez az adószám már regisztrálva van.',
            'company_registration_number.unique' => 'Ez a cégjegyzékszám már regisztrálva van.',
            'password.confirmed' => 'A jelszavak nem egyeznek.',
            'password.min' => 'A jelszónak legalább 8 karakter hosszúnak kell lennie.',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                // Create company
                $company = Company::create([
                    'name' => $request->company_name,
                    'city' => $request->company_city,
                    'county' => $request->company_county,
                    'zip' => $request->company_zip,
                    'address' => $request->company_address,
                    'phone' => $request->company_phone,
                    'email' => $request->company_email,
                    'website' => $request->company_website,
                    'vat_number' => $request->company_vat_number,
                    'registration_number' => $request->company_registration_number,
                    'status' => 'pending',
                ]);

                // Create owner user
                $user = User::create([
                    'name' => trim($request->first_name . ' ' . $request->last_name),
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => Hash::make($request->password),
                    'role' => 'company-user',
                    'company_id' => $company->id,
                    'registration_provider' => 'partner',
                ]);

                $token = $user->createToken('partner_token')->plainTextToken;

                return response()->json([
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'user' => $user->load('company'),
                    'message' => 'Sikeres regisztráció! Az irodád jóváhagyásra vár.',
                ], 201);
            });
        } catch (\Exception $e) {
            Log::error('Partner registration failed: ' . $e->getMessage());

            return response()->json([
                'message' => 'Hiba történt a regisztráció során. Kérjük próbáld újra.',
            ], 500);
        }
    }
}
