<?php

namespace Tests\Feature;

use App\Enums\ItemStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndAdminListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_filters_by_category_on_a_full_page_load(): void
    {
        $figure = Item::factory()->create(['title' => 'Figure Alpha']);
        $plush = Item::factory()->create(['title' => 'Plush Beta']);

        $this->get(route('home', ['category' => $figure->category_id]))
            ->assertOk()
            ->assertSee('<html', false)
            ->assertSee('Figure Alpha')
            ->assertDontSee('Plush Beta')
            ->assertHeader('Vary', 'X-Requested-With');
    }

    public function test_catalog_ajax_request_returns_only_the_results_partial(): void
    {
        $figure = Item::factory()->create(['title' => 'Figure Alpha']);
        Item::factory()->create(['title' => 'Plush Beta']);

        $this->get(route('home', ['category' => $figure->category_id]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertDontSee('<html', false)
            ->assertSee('data-catalog-filters', false)
            ->assertSee('Figure Alpha')
            ->assertDontSee('Plush Beta');
    }

    public function test_category_cache_is_cleared_when_a_category_changes(): void
    {
        $category = Category::factory()->create(['name' => 'Lama']);
        $this->assertSame('Lama', Category::cachedOptions()[0]['name']);

        $category->update(['name' => 'Baru']);

        $this->assertSame('Baru', Category::cachedOptions()[0]['name']);
    }

    public function test_admin_sees_a_filterable_list_of_all_items(): void
    {
        $admin = User::factory()->admin()->create();
        Item::factory()->create(['title' => 'Barang Tersedia']);
        Item::factory()->status(ItemStatus::Sold)->create(['title' => 'Barang Terjual']);

        $this->actingAs($admin)->get(route('admin.claims.index', ['tab' => 'items']))
            ->assertOk()
            ->assertSee('Barang Tersedia')
            ->assertSee('Barang Terjual')
            ->assertSee('data-item-inspect', false);

        $this->actingAs($admin)->get(route('admin.claims.index', ['tab' => 'items', 'status' => 'sold']))
            ->assertOk()
            ->assertSee('Barang Terjual')
            ->assertDontSee('Barang Tersedia');

        $this->actingAs($admin)->get(route('admin.claims.index', ['tab' => 'items', 'q' => 'Terjual']))
            ->assertOk()
            ->assertSee('Barang Terjual')
            ->assertDontSee('Barang Tersedia');
    }
}
