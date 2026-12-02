<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GachaDrawStatus;
use App\Enums\GachaRewardKind;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\GachaDraw;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use App\Services\GachaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(): View
    {
        $physical = GachaDraw::query()->where('kind', GachaRewardKind::Physical);

        return view('admin.claims', [
            'stats' => [
                'users' => User::query()->count(),
                'items' => Item::query()->count(),
                'openOrders' => Order::query()->whereIn('status', [OrderStatus::Pending, OrderStatus::Paid, OrderStatus::Shipping])->count(),
                'pendingClaims' => (clone $physical)->where('status', GachaDrawStatus::Claimed)->count(),
            ],
            'claims' => (clone $physical)
                ->where('status', GachaDrawStatus::Claimed)
                ->with('user')
                ->orderBy('claimed_at')
                ->paginate(15, ['*'], 'claims_page')
                ->withQueryString(),
            'shipped' => (clone $physical)
                ->where('status', GachaDrawStatus::Shipped)
                ->with('user')
                ->latest('shipped_at')
                ->limit(10)
                ->get(),
        ]);
    }

    public function ship(GachaDraw $draw, GachaService $gacha): RedirectResponse
    {
        $gacha->markShipped($draw);

        return back()->with('success', 'Hadiah "'.$draw->reward_name.'" untuk '.$draw->user->username.' ditandai sudah dikirim.');
    }
}
