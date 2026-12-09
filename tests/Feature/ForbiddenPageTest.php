<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForbiddenPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_forbidden_page_redirects_back_to_the_previous_page_in_the_app(): void
    {
        $item = Item::factory()->create();
        $previous = route('items.show', $item);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.claims.index'), ['Referer' => $previous])
            ->assertForbidden()
            ->assertSee('Gerbang ini terkunci')
            ->assertSee('data-redirect-target="'.$previous.'"', false)
            ->assertSee('halaman sebelumnya')
            ->assertSee('Kembali sekarang');
    }

    public function test_forbidden_page_falls_back_to_the_catalog_for_external_referers(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.claims.index'), ['Referer' => 'https://evil.example/phish'])
            ->assertForbidden()
            ->assertSee('data-redirect-target="'.route('home').'"', false)
            ->assertDontSee('evil.example')
            ->assertSee('Ke katalog sekarang');
    }

    public function test_forbidden_page_does_not_redirect_back_to_itself(): void
    {
        $forbidden = route('admin.claims.index');

        $this->actingAs(User::factory()->create())
            ->get($forbidden, ['Referer' => $forbidden])
            ->assertForbidden()
            ->assertSee('data-redirect-target="'.route('home').'"', false);
    }

    public function test_forbidden_page_hides_the_default_english_message(): void
    {
        $item = Item::factory()->create();

        // Policy denials without a custom message show the default Indonesian text.
        $this->actingAs(User::factory()->create())
            ->get(route('items.edit', $item))
            ->assertForbidden()
            ->assertSee('Kamu tidak punya izin')
            ->assertDontSee('This action is unauthorized.');
    }
}
