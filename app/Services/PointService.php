<?php

namespace App\Services;

use App\Enums\PointReason;
use App\Exceptions\InsufficientPointsException;
use App\Models\GachaDraw;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PointService
{
    public function credit(User $user, int $amount, PointReason $reason, ?Order $order = null, ?GachaDraw $draw = null): PointTransaction
    {
        $this->assertPositive($amount);

        return $this->apply($user, $amount, $reason, $order, $draw);
    }

    public function debit(User $user, int $amount, PointReason $reason, ?Order $order = null, ?GachaDraw $draw = null): PointTransaction
    {
        $this->assertPositive($amount);

        return $this->apply($user, -$amount, $reason, $order, $draw);
    }

    private function apply(User $user, int $delta, PointReason $reason, ?Order $order, ?GachaDraw $draw): PointTransaction
    {
        $transaction = DB::transaction(function () use ($user, $delta, $reason, $order, $draw): PointTransaction {
            $locked = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $balance = $locked->gacha_points + $delta;

            if ($balance < 0) {
                throw new InsufficientPointsException;
            }

            $locked->forceFill(['gacha_points' => $balance])->save();

            return PointTransaction::query()->create([
                'user_id' => $locked->id,
                'amount' => $delta,
                'reason' => $reason,
                'order_id' => $order?->id,
                'gacha_draw_id' => $draw?->id,
                'balance_after' => $balance,
            ]);
        });

        $user->forceFill(['gacha_points' => $transaction->balance_after])->syncOriginalAttribute('gacha_points');

        return $transaction;
    }

    private function assertPositive(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Point amount must be positive.');
        }
    }
}
