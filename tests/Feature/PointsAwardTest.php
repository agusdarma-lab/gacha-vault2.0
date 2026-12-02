<?php

namespace Tests\Feature;

use App\Enums\ItemStatus;
use App\Enums\PointReason;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PointsAwardTest extends TestCase
{
    use RefreshDatabase;

    private function completeOrder(User $buyer, Item $item): Order
    {
        $service = app(OrderService::class);
        $order = $service->checkout($buyer, $item->id);
        $service->pay($order);
        $service->ship($order);

        return $service->complete($order);
    }

    public function test_completion_awards_buyer_and_seller_once(): void
    {
        $buyer = User::factory()->create();
        $item = Item::factory()->create(['price' => config('gacha.min_order_price')]);
        $points = config('gacha.order_points');

        $order = $this->completeOrder($buyer, $item);

        $this->assertSame($points, $buyer->fresh()->gacha_points);
        $this->assertSame($points, $item->seller->fresh()->gacha_points);
        $this->assertSame(ItemStatus::Sold, $item->fresh()->status);
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $buyer->id,
            'order_id' => $order->id,
            'reason' => PointReason::OrderCompleted->value,
            'amount' => $points,
            'balance_after' => $points,
        ]);

        try {
            app(OrderService::class)->complete($order);
            $this->fail('Completing twice should fail.');
        } catch (InvalidOrderTransitionException) {
        }

        $this->assertSame($points, $buyer->fresh()->gacha_points);
        $this->assertSame(2, $order->pointTransactions()->count());
    }

    public function test_orders_below_minimum_price_award_nothing(): void
    {
        $buyer = User::factory()->create();
        $item = Item::factory()->create(['price' => config('gacha.min_order_price') - 1]);

        $this->completeOrder($buyer, $item);

        $this->assertSame(0, $buyer->fresh()->gacha_points);
        $this->assertSame(0, $item->seller->fresh()->gacha_points);
        $this->assertDatabaseCount('point_transactions', 0);
    }

    public function test_daily_cap_limits_awards_per_user(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $cap = config('gacha.daily_points_cap');
        $orders = intdiv($cap, config('gacha.order_points')) + 2;

        for ($i = 0; $i < $orders; $i++) {
            $this->completeOrder($buyer, Item::factory()->create(['seller_id' => $seller->id, 'price' => 500000]));
        }

        $this->assertSame($cap, $buyer->fresh()->gacha_points);
        $this->assertSame($cap, $seller->fresh()->gacha_points);
        $this->assertSame($cap, (int) $buyer->pointTransactions()->sum('amount'));
    }
}
