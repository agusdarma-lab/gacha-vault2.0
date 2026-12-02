<?php

namespace Tests\Feature;

use App\Enums\ItemStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\MatchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistMatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_identical_wishlists_count_as_a_match(): void
    {
        $figure = Category::factory()->create();
        $plush = Category::factory()->create();
        $viewer = User::factory()->create();
        $other = User::factory()->create();

        Wishlist::factory()->create(['user_id' => $viewer->id, 'category_id' => $figure->id, 'series' => 'Chainsaw Man']);
        Wishlist::factory()->create(['user_id' => $viewer->id, 'category_id' => $plush->id, 'series' => 'Naruto']);
        Wishlist::factory()->create(['user_id' => $other->id, 'category_id' => $figure->id, 'series' => '  chainsaw   MAN ']);

        $match = app(MatchService::class)->forViewer($viewer, $other);

        $this->assertSame(['matched' => 1, 'total' => 2, 'percentage' => 50, 'in_items' => 0, 'in_wishlist' => 1], $match);

        $this->actingAs($viewer)->get(route('sellers.show', $other))
            ->assertOk()
            ->assertSee('50%')
            ->assertSee('1 juga ada di wishlist-nya');
    }

    public function test_available_items_count_but_other_categories_and_sold_items_do_not(): void
    {
        $figure = Category::factory()->create();
        $plush = Category::factory()->create();
        $viewer = User::factory()->create();
        $seller = User::factory()->create();

        Wishlist::factory()->create(['user_id' => $viewer->id, 'category_id' => $figure->id, 'series' => 'Naruto']);
        Wishlist::factory()->create(['user_id' => $viewer->id, 'category_id' => $figure->id, 'series' => 'Bleach']);
        Wishlist::factory()->create(['user_id' => $viewer->id, 'category_id' => $figure->id, 'series' => 'One Piece']);

        Item::factory()->create(['seller_id' => $seller->id, 'category_id' => $figure->id, 'series' => 'Naruto Shippuden']);
        Item::factory()->create(['seller_id' => $seller->id, 'category_id' => $figure->id, 'series' => 'Bleach', 'status' => ItemStatus::Sold]);
        Wishlist::factory()->create(['user_id' => $seller->id, 'category_id' => $plush->id, 'series' => 'One Piece']);

        $match = app(MatchService::class)->forViewer($viewer, $seller);

        $this->assertSame(1, $match['matched']);
        $this->assertSame(33, $match['percentage']);
        $this->assertSame(1, $match['in_items']);
        $this->assertSame(0, $match['in_wishlist']);
    }

    public function test_no_wishlist_means_no_match_meter(): void
    {
        $this->assertNull(app(MatchService::class)->forViewer(User::factory()->create(), User::factory()->create()));
    }
}
