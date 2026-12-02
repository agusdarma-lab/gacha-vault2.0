<?php

namespace App\Http\Controllers;

use App\Exceptions\DomainException;
use App\Http\Requests\StoreWishlistRequest;
use App\Models\Wishlist;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class WishlistController extends Controller
{
    public function store(StoreWishlistRequest $request): RedirectResponse
    {
        try {
            $request->user()->wishlists()->create($request->safe()->only(['category_id', 'series']));
        } catch (UniqueConstraintViolationException) {
            throw new DomainException('Seri ini sudah ada di wishlist kamu untuk kategori yang sama.');
        }

        return back()->with('success', 'Wishlist ditambahkan. Kami akan mencocokkannya dengan etalase penjual.');
    }

    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        Gate::authorize('delete', $wishlist);

        $wishlist->delete();

        return back()->with('success', 'Wishlist dihapus.');
    }
}
