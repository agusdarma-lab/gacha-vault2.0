<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wishlist>
 */
class WishlistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'series' => fake()->unique()->randomElement(['Jujutsu Kaisen', 'One Piece', 'Spy x Family', 'Chainsaw Man', 'Naruto', 'Bleach', 'Hololive']),
        ];
    }
}
