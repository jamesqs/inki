<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CompanyInvitationMail;
use App\Models\CompanyInvitation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PartnerCompanyController extends Controller
{
    /**
     * Get the authenticated user's company details.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $company = $user->company;

        return response()->json([
            'success' => true,
            'company' => $company,
        ]);
    }

    /**
     * Update the authenticated user's company (owner only).
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $company = $user->company;

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:500',
            'city' => 'sometimes|string|max:100',
            'county' => 'sometimes|string|max:100',
            'zip' => 'sometimes|string|max:20',
            'phone' => 'sometimes|string|max:20',
            'email' => 'sometimes|email',
            'website' => 'nullable|url|max:255',
            'vat_number' => 'sometimes|string|max:50',
            'registration_number' => 'nullable|string|max:50',
        ]);

        $company->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Iroda adatai frissítve!',
            'company' => $company->fresh(),
        ]);
    }

    /**
     * List company members.
     */
    public function members(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $members = User::where('company_id', $user->company_id)
            ->select('id', 'first_name', 'last_name', 'email', 'phone', 'role', 'created_at', 'profile_picture_id')
            ->with('profilePicture')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $members,
        ]);
    }

    /**
     * Invite a user to the company by email (owner only).
     * If the user exists and has no company, add them directly.
     * If the user doesn't exist, send an invitation email.
     */
    public function invite(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        // Max 8 members per company
        $memberCount = User::where('company_id', $user->company_id)->count();
        if ($memberCount >= 8) {
            return response()->json([
                'message' => 'Az iroda elérte a maximális taglétszámot (8 fő).',
            ], 422);
        }

        $targetUser = User::where('email', $validated['email'])->first();

        if ($targetUser) {
            if ($targetUser->company_id === $user->company_id) {
                return response()->json([
                    'message' => 'A felhasználó már az irodád tagja.',
                ], 422);
            }

            if ($targetUser->company_id) {
                return response()->json([
                    'message' => 'A felhasználó már másik irodához tartozik.',
                ], 422);
            }

            // User exists and has no company — add directly
            $targetUser->company_id = $user->company_id;
            $targetUser->role = 'company-user';
            $targetUser->save();

            \App\Models\FeedItem::createEvent('member_joined', $user->company_id, $targetUser->id);

            \App\Models\Notification::sendToCompany(
                $user->company_id,
                'member_joined',
                $targetUser->last_name . ' ' . $targetUser->first_name . ' csatlakozott az irodához',
                null,
                $targetUser->id,
                null,
                $targetUser->id,
            );

            return response()->json([
                'success' => true,
                'message' => 'Felhasználó hozzáadva az irodához!',
                'user' => [
                    'id' => $targetUser->id,
                    'first_name' => $targetUser->first_name,
                    'last_name' => $targetUser->last_name,
                    'email' => $targetUser->email,
                ],
            ]);
        }

        // User doesn't exist — send invitation email
        $existingInvite = CompanyInvitation::where('email', $validated['email'])
            ->where('company_id', $user->company_id)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if ($existingInvite) {
            return response()->json([
                'message' => 'Már van aktív meghívó erre az email címre.',
            ], 422);
        }

        $invitation = CompanyInvitation::createForEmail(
            $user->company_id,
            $user->id,
            $validated['email'],
        );

        $company = $user->company;
        Mail::to($validated['email'])->queue(
            new CompanyInvitationMail(
                $invitation,
                $company->name,
                $user->last_name . ' ' . $user->first_name,
            ),
        );

        return response()->json([
            'success' => true,
            'message' => 'Meghívó elküldve!',
            'invitation' => [
                'id' => $invitation->id,
                'email' => $invitation->email,
                'expires_at' => $invitation->expires_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * List pending invitations for the company.
     */
    public function pendingInvitations(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $invitations = CompanyInvitation::where('company_id', $user->company_id)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->with('inviter:id,first_name,last_name')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($inv) => [
                'id' => $inv->id,
                'email' => $inv->email,
                'invited_by' => $inv->inviter
                    ? $inv->inviter->last_name . ' ' . $inv->inviter->first_name
                    : null,
                'expires_at' => $inv->expires_at->toIso8601String(),
                'created_at' => $inv->created_at->toIso8601String(),
            ]);

        return response()->json($invitations);
    }

    /**
     * Cancel a pending invitation.
     */
    public function cancelInvitation(Request $request, int $invitationId): JsonResponse
    {
        $user = $request->user();

        $invitation = CompanyInvitation::where('company_id', $user->company_id)
            ->where('id', $invitationId)
            ->where('status', 'pending')
            ->firstOrFail();

        $invitation->update(['status' => 'expired']);

        return response()->json(['success' => true, 'message' => 'Meghívó visszavonva.']);
    }

    /**
     * Accept an invitation (public, token-based).
     */
    public function acceptInvitation(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string|size:64',
        ]);

        $invitation = CompanyInvitation::where('token', $request->token)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            return response()->json(['message' => 'Érvénytelen vagy lejárt meghívó.'], 404);
        }

        if ($invitation->isExpired()) {
            $invitation->update(['status' => 'expired']);
            return response()->json(['message' => 'A meghívó lejárt.'], 410);
        }

        $user = $request->user();

        if (!$user) {
            // Return company info so frontend can show register/login prompt
            $company = $invitation->company;
            return response()->json([
                'needs_auth' => true,
                'company_name' => $company->name,
                'email' => $invitation->email,
            ]);
        }

        if ($user->company_id) {
            return response()->json([
                'message' => 'Már tartozol egy irodához. Először ki kell lépned a jelenlegi irodádból.',
            ], 422);
        }

        // Max members check
        $memberCount = User::where('company_id', $invitation->company_id)->count();
        if ($memberCount >= 8) {
            return response()->json([
                'message' => 'Az iroda elérte a maximális taglétszámot.',
            ], 422);
        }

        $user->company_id = $invitation->company_id;
        $user->role = 'company-user';
        $user->save();

        $invitation->update(['status' => 'accepted']);

        \App\Models\FeedItem::createEvent('member_joined', $invitation->company_id, $user->id);

        \App\Models\Notification::sendToCompany(
            $invitation->company_id,
            'member_joined',
            $user->last_name . ' ' . $user->first_name . ' csatlakozott az irodához',
            null,
            $user->id,
            null,
            $user->id,
        );

        return response()->json([
            'success' => true,
            'message' => 'Sikeresen csatlakoztál az irodához!',
            'company_name' => $invitation->company->name,
        ]);
    }

    /**
     * Remove a member from the company (owner only).
     */
    public function removeMember(Request $request, int $userId): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        if ($userId === $user->id) {
            return response()->json(['message' => 'Saját magadat nem távolíthatod el.'], 422);
        }

        $targetUser = User::findOrFail($userId);

        if ($targetUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'A felhasználó nem tartozik az irodádhoz.'], 403);
        }

        $targetUser->company_id = null;
        $targetUser->role = 'user';
        $targetUser->save();

        return response()->json([
            'success' => true,
            'message' => 'Felhasználó eltávolítva az irodából.',
        ]);
    }
}
