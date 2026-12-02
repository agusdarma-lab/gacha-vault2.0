<?php

namespace Tests\Feature;

use App\Enums\GachaDrawStatus;
use App\Enums\GachaRewardKind;
use App\Enums\PointReason;
use App\Models\GachaDraw;
use App\Models\GachaReward;
use App\Models\User;
use App\Services\PointService;
use Database\Seeders\GachaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GachaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(GachaSeeder::class);
    }

    private function userWithPoints(int $points): User
    {
        $user = User::factory()->create();

        if ($points > 0) {
            app(PointService::class)->credit($user, $points, PointReason::AdminAdjustment);
        }

        return $user->fresh();
    }

    public function test_draw_with_insufficient_balance_is_rejected(): void
    {
        $user = $this->userWithPoints(config('gacha.draw_cost') - 1);

        $this->actingAs($user)->from(route('gacha.index'))
            ->post(route('gacha.draw'))
            ->assertRedirect(route('gacha.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('gacha_draws', 0);
        $this->assertSame(config('gacha.draw_cost') - 1, $user->fresh()->gacha_points);
    }

    public function test_draw_debits_cost_and_writes_ledger_row(): void
    {
        $cost = config('gacha.draw_cost');
        $user = $this->userWithPoints($cost);

        $this->actingAs($user)->post(route('gacha.draw'))
            ->assertRedirect(route('gacha.index'))
            ->assertSessionHas('gacha_result');

        $draw = GachaDraw::query()->sole();

        $this->assertSame(0, $user->fresh()->gacha_points);
        $this->assertSame($user->id, $draw->user_id);
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $user->id,
            'reason' => PointReason::GachaDraw->value,
            'amount' => -$cost,
            'gacha_draw_id' => $draw->id,
            'balance_after' => 0,
        ]);
        $this->assertSame(
            $draw->kind === GachaRewardKind::Zonk ? GachaDrawStatus::None : GachaDrawStatus::Unclaimed,
            $draw->status,
        );
    }

    public function test_physical_reward_can_be_claimed_once_by_its_owner_only(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $draw = GachaDraw::factory()->create([
            'user_id' => $owner->id,
            'gacha_reward_id' => GachaReward::query()->where('kind', GachaRewardKind::Physical)->value('id'),
        ]);
        $address = ['shipping_address' => 'Jl. Raya Kuta No. 10, Badung, Bali 80361'];

        $this->actingAs($other)->patch(route('gacha.claim', $draw), $address)->assertForbidden();
        $this->assertSame(GachaDrawStatus::Unclaimed, $draw->fresh()->status);

        $this->actingAs($owner)->patch(route('gacha.claim', $draw), ['shipping_address' => ''])
            ->assertSessionHasErrors('shipping_address');

        $this->actingAs($owner)->patch(route('gacha.claim', $draw), $address)->assertSessionHas('success');
        $this->assertSame(GachaDrawStatus::Claimed, $draw->fresh()->status);
        $this->assertSame($address['shipping_address'], $draw->fresh()->shipping_address);

        $this->actingAs($owner)->from(route('gacha.history'))
            ->patch(route('gacha.claim', $draw), ['shipping_address' => 'Alamat lain yang cukup panjang'])
            ->assertSessionHas('error');
        $this->assertSame($address['shipping_address'], $draw->fresh()->shipping_address);
    }

    public function test_wallpaper_download_is_owner_only(): void
    {
        $owner = User::factory()->create();
        $draw = GachaDraw::factory()->create([
            'user_id' => $owner->id,
            'gacha_reward_id' => GachaReward::query()->where('kind', GachaRewardKind::Wallpaper)->value('id'),
            'kind' => GachaRewardKind::Wallpaper,
            'download_url' => 'https://example.com/wallpaper.jpg',
        ]);

        $this->get(route('gacha.wallpaper', $draw))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('gacha.wallpaper', $draw))->assertForbidden();
        $this->actingAs($owner)->get(route('gacha.wallpaper', $draw))->assertRedirect('https://example.com/wallpaper.jpg');
    }
}
