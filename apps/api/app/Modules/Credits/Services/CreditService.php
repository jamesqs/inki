<?php

namespace App\Modules\Credits\Services;

use App\Models\User;
use App\Modules\Credits\Exceptions\InsufficientCreditsException;
use App\Modules\Credits\Models\CreditTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreditService
{
    public function addCredits(
        User $user,
        int $amount,
        string $type,
        string $description = null,
        ?Model $related = null,
        ?int $createdBy = null,
    ): CreditTransaction {
        return DB::transaction(function () use ($user, $amount, $type, $description, $related, $createdBy) {
            $user = User::lockForUpdate()->find($user->id);
            $user->credit_balance += $amount;
            $user->save();

            return CreditTransaction::create([
                'user_id' => $user->id,
                'company_id' => $user->company_id,
                'type' => $type,
                'amount' => $amount,
                'balance_after' => $user->credit_balance,
                'description' => $description,
                'related_type' => $related ? get_class($related) : null,
                'related_id' => $related?->id,
                'created_by' => $createdBy,
            ]);
        });
    }

    public function deductCredits(
        User $user,
        int $amount,
        string $type,
        string $description = null,
        ?Model $related = null,
        ?int $createdBy = null,
    ): CreditTransaction {
        return DB::transaction(function () use ($user, $amount, $type, $description, $related, $createdBy) {
            $user = User::lockForUpdate()->find($user->id);

            if ($user->credit_balance < $amount) {
                throw new InsufficientCreditsException($amount, $user->credit_balance);
            }

            $user->credit_balance -= $amount;
            $user->save();

            return CreditTransaction::create([
                'user_id' => $user->id,
                'company_id' => $user->company_id,
                'type' => $type,
                'amount' => -$amount,
                'balance_after' => $user->credit_balance,
                'description' => $description,
                'related_type' => $related ? get_class($related) : null,
                'related_id' => $related?->id,
                'created_by' => $createdBy,
            ]);
        });
    }

    public function allocateToTeamMember(User $from, User $to, int $amount): array
    {
        return DB::transaction(function () use ($from, $to, $amount) {
            $from = User::lockForUpdate()->find($from->id);

            if ($from->credit_balance < $amount) {
                throw new InsufficientCreditsException($amount, $from->credit_balance);
            }

            $from->credit_balance -= $amount;
            $from->save();

            $to = User::lockForUpdate()->find($to->id);
            $to->credit_balance += $amount;
            $to->save();

            $deduction = CreditTransaction::create([
                'user_id' => $from->id,
                'company_id' => $from->company_id,
                'type' => 'allocation',
                'amount' => -$amount,
                'balance_after' => $from->credit_balance,
                'description' => "Kiosztás: {$to->name}",
                'created_by' => $from->id,
            ]);

            $addition = CreditTransaction::create([
                'user_id' => $to->id,
                'company_id' => $to->company_id,
                'type' => 'allocation',
                'amount' => $amount,
                'balance_after' => $to->credit_balance,
                'description' => "Kapott kredit: {$from->name}",
                'created_by' => $from->id,
            ]);

            return [$deduction, $addition];
        });
    }
}
