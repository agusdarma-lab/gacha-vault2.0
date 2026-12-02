<?php

namespace Tests\Feature;

use App\Enums\GachaDrawStatus;
use App\Enums\ItemStatus;
use App\Models\GachaDraw;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_owner_cannot_edit_update_or_delete_an_item(): void
    {
        $item = Item::factory()->create();
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('items.edit', $item))->assertForbidden();
        $this->actingAs($intruder)->patch(route('items.update', $item), ['title' => 'Diretas'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('items.destroy', $item))->assertForbidden();

        $this->assertNotSame('Diretas', $item->fresh()->title);
        $this->assertNull($item->fresh()->deleted_at);
    }

    public function test_owner_cannot_edit_a_booked_item(): void
    {
        $item = Item::factory()->create(['status' => ItemStatus::Booked]);

        $this->actingAs($item->seller)->get(route('items.edit', $item))->assertForbidden();
    }

    public function test_admin_routes_are_forbidden_for_normal_users(): void
    {
        $this->get(route('admin.claims.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.claims.index'))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.claims.index'))->assertOk();
    }

    public function test_admin_marks_a_claimed_reward_as_shipped(): void
    {
        $draw = GachaDraw::factory()->create([
            'status' => GachaDrawStatus::Claimed,
            'shipping_address' => 'Jl. Gajah Mada No. 1, Denpasar',
            'claimed_at' => now(),
        ]);

        $this->actingAs(User::factory()->create())->patch(route('admin.claims.ship', $draw))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->patch(route('admin.claims.ship', $draw))->assertSessionHas('success');

        $this->assertSame(GachaDrawStatus::Shipped, $draw->fresh()->status);
        $this->assertNotNull($draw->fresh()->shipped_at);
    }

    public function test_points_are_hidden_on_other_profiles(): void
    {
        $seller = User::factory()->withPoints(4321)->create();

        $this->get(route('sellers.show', $seller))->assertOk()->assertDontSee('4.321');
        $this->actingAs(User::factory()->create())->get(route('sellers.show', $seller))->assertDontSee('4.321');
        $this->actingAs($seller)->get(route('sellers.show', $seller))->assertSee('4.321');
    }
}
