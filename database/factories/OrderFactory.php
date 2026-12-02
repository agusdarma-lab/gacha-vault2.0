<?php

namespace Database\Factories;

use App\Enums\ItemStatus;
use App\Enums\OrderStatus;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'buyer_id' => User::factory(),
            'item_id' => Item::factory()->status(ItemStatus::Booked),
            'status' => OrderStatus::Pending,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => ['status' => OrderStatus::Paid, 'paid_at' => now()]);
    }

    public function shipping(): static
    {
        return $this->state(fn () => ['status' => OrderStatus::Shipping, 'paid_at' => now(), 'shipped_at' => now()]);
    }
}
