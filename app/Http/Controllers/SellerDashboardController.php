<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $statusCounts = $user->items()
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $incoming = Order::query()
            ->whereHas('item', fn ($query) => $query->where('seller_id', $user->id))
            ->with(['item.category', 'buyer'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'orders_page')
            ->withQueryString();

        return view('dashboard.seller', [
            'items' => $user->items()->with('category')->latest()->orderByDesc('id')->paginate(10, ['*'], 'items_page')->withQueryString(),
            'incoming' => $incoming,
            'stats' => [
                'available' => (int) ($statusCounts[ItemStatus::Available->value] ?? 0),
                'booked' => (int) ($statusCounts[ItemStatus::Booked->value] ?? 0),
                'sold' => (int) ($statusCounts[ItemStatus::Sold->value] ?? 0),
                'awaiting' => Order::query()
                    ->where('status', OrderStatus::Paid)
                    ->whereHas('item', fn ($query) => $query->where('seller_id', $user->id))
                    ->count(),
            ],
        ]);
    }
}
