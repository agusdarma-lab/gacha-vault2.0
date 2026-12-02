<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuyerDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.buyer', [
            'user' => $user,
            'orders' => $user->orders()
                ->with(['item.category', 'item.seller'])
                ->latest()
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'pointHistory' => $user->pointTransactions()->latest()->orderByDesc('id')->limit(5)->get(),
            'wishlists' => $user->wishlists()->with('category')->latest()->orderByDesc('id')->get(),
            'categories' => Category::query()->orderBy('id')->pluck('name', 'id')->all(),
            'seriesSuggestions' => Item::query()->distinct()->orderBy('series')->limit(200)->pluck('series'),
        ]);
    }
}
