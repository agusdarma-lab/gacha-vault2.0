<?php

namespace App\Services;

use App\Enums\ItemStatus;
use App\Enums\OrderStatus;
use App\Enums\PointReason;
use App\Exceptions\DomainException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exceptions\ItemUnavailableException;
use App\Models\Item;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\User;
use Closure;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private readonly PointService $points) {}

    public function checkout(User $buyer, int $itemId): Order
    {
        return DB::transaction(function () use ($buyer, $itemId): Order {
            $item = Item::query()->whereKey($itemId)->lockForUpdate()->first();

            if (! $item) {
                throw new ItemUnavailableException;
            }

            if ($item->seller_id === $buyer->id) {
                throw new DomainException('Kamu tidak bisa membeli barang milikmu sendiri.');
            }

            if ($item->status !== ItemStatus::Available) {
                throw new ItemUnavailableException;
            }

            $item->forceFill(['status' => ItemStatus::Booked])->save();

            $order = new Order(['item_id' => $item->id]);
            $order->forceFill(['buyer_id' => $buyer->id, 'status' => OrderStatus::Pending])->save();

            return $order;
        });
    }

    public function pay(Order $order): Order
    {
        return $this->transition($order, OrderStatus::Paid, function (Order $locked): void {
            $locked->paid_at = now();
        });
    }

    public function ship(Order $order): Order
    {
        return $this->transition($order, OrderStatus::Shipping, function (Order $locked): void {
            $locked->shipped_at = now();
        });
    }

    public function complete(Order $order): Order
    {
        return $this->transition($order, OrderStatus::Completed, function (Order $locked, Item $item): void {
            $locked->completed_at = now();
            $item->status = ItemStatus::Sold;
        }, function (Order $locked, Item $item): void {
            $this->awardCompletion($locked, $item);
        });
    }

    public function cancel(Order $order, User $actor): Order
    {
        return $this->transition($order, OrderStatus::Cancelled, function (Order $locked, Item $item) use ($actor): void {
            $isBuyer = $locked->buyer_id === $actor->id;
            $isSeller = $item->seller_id === $actor->id;

            $allowed = ($isBuyer && $locked->status === OrderStatus::Pending)
                || ($isSeller && in_array($locked->status, [OrderStatus::Pending, OrderStatus::Paid], true));

            if (! $allowed) {
                throw new InvalidOrderTransitionException($locked->status, OrderStatus::Cancelled, $isBuyer
                    ? 'Pesanan hanya bisa kamu batalkan selama belum dibayar.'
                    : 'Pesanan hanya bisa dibatalkan penjual sebelum dikirim.');
            }

            $this->release($locked, $item);
        });
    }

    public function expire(Order $order, Carbon $cutoff): Order
    {
        return $this->transition($order, OrderStatus::Cancelled, function (Order $locked, Item $item) use ($cutoff): void {
            if ($locked->status !== OrderStatus::Pending || $locked->created_at->gt($cutoff)) {
                throw new InvalidOrderTransitionException($locked->status, OrderStatus::Cancelled);
            }

            $this->release($locked, $item);
        });
    }

    private function release(Order $locked, Item $item): void
    {
        $locked->cancelled_at = now();

        if ($item->status === ItemStatus::Booked) {
            $item->status = ItemStatus::Available;
        }
    }

    private function transition(Order $order, OrderStatus $next, Closure $apply, ?Closure $after = null): Order
    {
        $updated = DB::transaction(function () use ($order, $next, $apply, $after): Order {
            $locked = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            $item = Item::withTrashed()->whereKey($locked->item_id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($next)) {
                throw new InvalidOrderTransitionException($locked->status, $next);
            }

            $apply($locked, $item);
            $locked->status = $next;
            $locked->save();

            if ($item->isDirty()) {
                $item->save();
            }

            if ($after) {
                $after($locked, $item);
            }

            return $locked;
        });

        $order->setRawAttributes($updated->getAttributes(), true);

        return $order;
    }

    private function awardCompletion(Order $order, Item $item): void
    {
        if ($item->price < (int) config('gacha.min_order_price')) {
            return;
        }

        $perOrder = (int) config('gacha.order_points');
        $dailyCap = (int) config('gacha.daily_points_cap');

        foreach (array_unique([$order->buyer_id, $item->seller_id]) as $userId) {
            $user = User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();

            $alreadyAwarded = PointTransaction::query()
                ->where('user_id', $user->id)
                ->where('order_id', $order->id)
                ->where('reason', PointReason::OrderCompleted)
                ->exists();

            if ($alreadyAwarded) {
                continue;
            }

            $earnedToday = (int) PointTransaction::query()
                ->where('user_id', $user->id)
                ->where('reason', PointReason::OrderCompleted)
                ->where('created_at', '>=', now()->startOfDay())
                ->sum('amount');

            $amount = min($perOrder, $dailyCap - $earnedToday);

            if ($amount > 0) {
                $this->points->credit($user, $amount, PointReason::OrderCompleted, $order);
            }
        }
    }
}
