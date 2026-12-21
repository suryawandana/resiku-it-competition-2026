<?php

namespace App\Services;

use App\Enums\PointTransactionType;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PointService
{
    /**
     * Tambahkan poin ke saldo pengguna dan catat transaksinya.
     */
    public function credit(
        User $user,
        int $points,
        PointTransactionType $type,
        string $description,
        ?Model $reference = null,
    ): PointTransaction {
        if ($points <= 0) {
            throw new \InvalidArgumentException('Jumlah poin harus lebih dari nol.');
        }

        return DB::transaction(function () use ($user, $points, $type, $description, $reference): PointTransaction {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            $lockedUser->points += $points;
            $lockedUser->save();

            $user->setAttribute('points', $lockedUser->points);
            $user->syncOriginalAttribute('points');

            return $lockedUser->pointTransactions()->create([
                'amount' => $points,
                'balance_after' => $lockedUser->points,
                'type' => $type,
                'description' => $description,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
            ]);
        });
    }

    /**
     * Kurangi saldo poin pengguna. Melempar ValidationException bila poin tidak cukup.
     */
    public function debit(
        User $user,
        int $points,
        PointTransactionType $type,
        string $description,
        ?Model $reference = null,
    ): PointTransaction {
        if ($points <= 0) {
            throw new \InvalidArgumentException('Jumlah poin harus lebih dari nol.');
        }

        return DB::transaction(function () use ($user, $points, $type, $description, $reference): PointTransaction {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedUser->points < $points) {
                throw ValidationException::withMessages([
                    'points' => 'Poin Anda tidak mencukupi untuk melakukan transaksi ini.',
                ]);
            }

            $lockedUser->points -= $points;
            $lockedUser->save();

            $user->setAttribute('points', $lockedUser->points);
            $user->syncOriginalAttribute('points');

            return $lockedUser->pointTransactions()->create([
                'amount' => -$points,
                'balance_after' => $lockedUser->points,
                'type' => $type,
                'description' => $description,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
            ]);
        });
    }
}
