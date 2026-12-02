<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\User;
use App\Services\MatchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerController extends Controller
{
    public function show(Request $request, User $user, MatchService $matches): View
    {
        $viewer = $request->user();
        $isOwner = $viewer?->is($user) ?? false;

        $items = $user->items()
            ->available()
            ->with('category')
            ->latest()
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('sellers.show', [
            'seller' => $user,
            'items' => $items,
            'completedSales' => $user->sales()->where('orders.status', OrderStatus::Completed)->count(),
            'isOwner' => $isOwner,
            'match' => $viewer && ! $isOwner ? $matches->forViewer($viewer, $user) : null,
        ]);
    }
}
