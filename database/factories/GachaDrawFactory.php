<?php

namespace Database\Factories;

use App\Enums\GachaDrawStatus;
use App\Enums\GachaRewardKind;
use App\Models\GachaDraw;
use App\Models\GachaReward;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GachaDraw>
 */
class GachaDrawFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'gacha_reward_id' => GachaReward::factory()->kind(GachaRewardKind::Physical),
            'reward_name' => 'Nendoroid Eksklusif',
            'kind' => GachaRewardKind::Physical,
            'status' => GachaDrawStatus::Unclaimed,
        ];
    }
}
