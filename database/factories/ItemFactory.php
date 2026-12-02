<?php

namespace Database\Factories;

use App\Enums\ItemCondition;
use App\Enums\ItemStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        $series = fake()->randomElement(['Jujutsu Kaisen', 'One Piece', 'Spy x Family', 'Chainsaw Man', 'Naruto', 'Bleach', 'Hololive']);

        return [
            'seller_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => 'Figure '.$series.' '.fake()->words(2, true),
            'series' => $series,
            'price' => fake()->numberBetween(5, 150) * 10000,
            'condition' => fake()->randomElement(ItemCondition::cases()),
            'image_path' => null,
            'is_mystery' => false,
            'status' => ItemStatus::Available,
        ];
    }

    public function mystery(): static
    {
        return $this->state(fn () => ['is_mystery' => true]);
    }

    public function status(ItemStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
