<?php

namespace Database\Factories;

use App\Enums\GachaRewardKind;
use App\Models\GachaReward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GachaReward>
 */
class GachaRewardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'kind' => GachaRewardKind::Zonk,
            'weight' => 10,
            'is_active' => true,
        ];
    }

    public function kind(GachaRewardKind $kind): static
    {
        return $this->state(fn () => ['kind' => $kind]);
    }
}
