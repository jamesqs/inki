<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Credits\Exceptions\InsufficientCreditsException;
use App\Modules\Credits\Models\CreditTransaction;
use App\Modules\Credits\Services\CreditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerCreditController extends Controller
{
    public function __construct(
        private CreditService $creditService,
    ) {}

    public function balance(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'credit_balance' => $user->credit_balance,
        ]);
    }

    public function transactions(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = CreditTransaction::where('user_id', $user->id)
            ->orderByDesc('created_at');

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->paginate(20);

        return response()->json($transactions);
    }

    public function teamOverview(Request $request): JsonResponse
    {
        $user = $request->user();

        // Only owner can see team overview
        $oldestMemberId = User::where('company_id', $user->company_id)->orderBy('id')->value('id');
        if ($user->id !== $oldestMemberId) {
            return response()->json(['message' => 'Csak az iroda tulajdonosa tekintheti meg.'], 403);
        }

        $members = User::where('company_id', $user->company_id)
            ->select('id', 'name', 'first_name', 'last_name', 'email', 'credit_balance')
            ->orderBy('id')
            ->get();

        return response()->json($members);
    }

    public function purchase(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
        ]);

        $user = $request->user();

        // Only owner can purchase
        $oldestMemberId = User::where('company_id', $user->company_id)->orderBy('id')->value('id');
        if ($user->id !== $oldestMemberId) {
            return response()->json(['message' => 'Csak az iroda tulajdonosa vásárolhat kreditet.'], 403);
        }

        // TODO: Payment integration — for now, direct credit addition
        $transaction = $this->creditService->addCredits(
            $user,
            $request->amount,
            'purchase',
            'Kredit vásárlás',
            createdBy: $user->id,
        );

        return response()->json([
            'success' => true,
            'credit_balance' => $user->fresh()->credit_balance,
            'transaction' => $transaction,
        ]);
    }

    public function allocate(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|integer|min:1',
        ]);

        $user = $request->user();

        // Only owner can allocate
        $oldestMemberId = User::where('company_id', $user->company_id)->orderBy('id')->value('id');
        if ($user->id !== $oldestMemberId) {
            return response()->json(['message' => 'Csak az iroda tulajdonosa oszthat ki kreditet.'], 403);
        }

        $targetUser = User::findOrFail($request->user_id);

        if ($targetUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'A felhasználó nem tartozik az irodádhoz.'], 403);
        }

        try {
            $this->creditService->allocateToTeamMember($user, $targetUser, $request->amount);
        } catch (InsufficientCreditsException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'credit_balance' => $user->fresh()->credit_balance,
            'target_balance' => $targetUser->fresh()->credit_balance,
        ]);
    }
}
