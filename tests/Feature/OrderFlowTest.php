<?php

namespace Tests\Feature;

use App\Enums\ItemStatus;
use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private function availableItem(int $price = 200000): Item
    {
        return Item::factory()->create(['price' => $price, 'status' => ItemStatus::Available]);
    }

    public function test_second_checkout_of_the_same_item_is_rejected(): void
    {
        $item = $this->availableItem();
        [$first, $second] = User::factory()->count(2)->create();

        $this->actingAs($first)->post(route('orders.store'), ['item_id' => $item->id])
            ->assertRedirect(route('dashboard.buyer'));

        $this->actingAs($second)->from(route('items.show', $item))
            ->post(route('orders.store'), ['item_id' => $item->id])
            ->assertRedirect(route('items.show', $item))
            ->assertSessionHas('error');

        $this->assertSame(1, Order::query()->where('item_id', $item->id)->count());
        $this->assertSame(ItemStatus::Booked, $item->fresh()->status);
    }

    public function test_seller_cannot_buy_own_item(): void
    {
        $item = $this->availableItem();

        $this->actingAs($item->seller)->from('/')
            ->post(route('orders.store'), ['item_id' => $item->id])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_invalid_transitions_are_rejected(): void
    {
        $service = app(OrderService::class);
        $buyer = User::factory()->create();
        $order = $service->checkout($buyer, $this->availableItem()->id);

        try {
            $service->ship($order);
            $this->fail('Shipping a pending order should fail.');
        } catch (InvalidOrderTransitionException) {
            $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        }

        $service->pay($order);

        $this->actingAs($buyer)->from(route('dashboard.buyer'))
            ->patch(route('orders.pay', $order))
            ->assertRedirect(route('dashboard.buyer'))
            ->assertSessionHas('error');

        $this->actingAs($buyer)->from(route('dashboard.buyer'))
            ->patch(route('orders.cancel', $order))
            ->assertSessionHas('error');

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
    }

    public function test_only_the_seller_may_ship(): void
    {
        $service = app(OrderService::class);
        $buyer = User::factory()->create();
        $order = $service->checkout($buyer, $this->availableItem()->id);
        $service->pay($order);

        $this->actingAs($buyer)->patch(route('orders.ship', $order))->assertForbidden();
        $this->actingAs($order->item->seller)->patch(route('orders.ship', $order))->assertRedirect();

        $this->assertSame(OrderStatus::Shipping, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->shipped_at);
    }

    public function test_buyer_cancel_restores_the_item(): void
    {
        $item = $this->availableItem();
        $buyer = User::factory()->create();
        $order = app(OrderService::class)->checkout($buyer, $item->id);

        $this->actingAs($buyer)->patch(route('orders.cancel', $order))->assertSessionHas('success');

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->cancelled_at);
        $this->assertSame(ItemStatus::Available, $item->fresh()->status);
    }

    public function test_seller_can_cancel_a_paid_order_and_the_item_returns(): void
    {
        $item = $this->availableItem();
        $service = app(OrderService::class);
        $order = $service->checkout(User::factory()->create(), $item->id);
        $service->pay($order);

        $this->actingAs($item->seller)->patch(route('orders.cancel', $order))->assertSessionHas('success');

        $this->assertSame(ItemStatus::Available, $item->fresh()->status);
    }

    public function test_expiry_cancels_only_stale_pending_orders(): void
    {
        $service = app(OrderService::class);
        $staleItem = $this->availableItem();
        $freshItem = $this->availableItem();

        $stale = $service->checkout(User::factory()->create(), $staleItem->id);
        $stale->forceFill(['created_at' => now()->subHours(config('gacha.pending_order_hours') + 1)])->save();
        $fresh = $service->checkout(User::factory()->create(), $freshItem->id);

        $this->artisan('orders:expire')->assertSuccessful();

        $this->assertSame(OrderStatus::Cancelled, $stale->fresh()->status);
        $this->assertSame(ItemStatus::Available, $staleItem->fresh()->status);
        $this->assertSame(OrderStatus::Pending, $fresh->fresh()->status);
        $this->assertSame(ItemStatus::Booked, $freshItem->fresh()->status);
    }
}
