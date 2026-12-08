<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GachaDrawStatus;
use App\Enums\GachaRewardKind;
use App\Enums\ItemCondition;
use App\Enums\ItemStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GachaDraw;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use App\Services\GachaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClaimController extends Controller
{
    private const TABS = ['claims', 'items'];

    public function index(Request $request): View
    {
        $physical = GachaDraw::query()->where('kind', GachaRewardKind::Physical);

        $filters = [
            'q' => Str::limit(trim((string) $request->query('q')), 100, ''),
            'status' => ItemStatus::tryFrom((string) $request->query('status')),
            'condition' => ItemCondition::tryFrom((string) $request->query('condition')),
            'category' => $request->integer('category') ?: null,
        ];

        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'claims';

        return view('admin.claims', [
            'tab' => $tab,
            'stats' => [
                'users' => User::query()->count(),
                'items' => Item::query()->count(),
                'openOrders' => Order::query()->whereIn('status', [OrderStatus::Pending, OrderStatus::Paid, OrderStatus::Shipping])->count(),
                'pendingClaims' => (clone $physical)->where('status', GachaDrawStatus::Claimed)->count(),
            ],
            'itemStatusCounts' => Item::query()
                ->toBase()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->map(fn ($total) => (int) $total)
                ->all(),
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
            'items' => $this->items($filters),
            'filters' => $filters,
            'categories' => Category::cachedOptions(),
        ]);
    }

    public function ship(GachaDraw $draw, GachaService $gacha): RedirectResponse
    {
        $gacha->markShipped($draw);

        return back()->with('success', 'Hadiah "'.$draw->reward_name.'" untuk '.$draw->user->username.' ditandai sudah dikirim.');
    }

    /**
     * Every listed item on the platform, filtered and paginated for the admin table.
     *
     * @param  array{q: string, status: ?ItemStatus, condition: ?ItemCondition, category: ?int}  $filters
     */
    private function items(array $filters): LengthAwarePaginator
    {
        return Item::query()
            ->select([
                'id', 'seller_id', 'category_id', 'title', 'series', 'price',
                'condition', 'status', 'image_path', 'is_mystery', 'created_at',
            ])
            ->with(['category:id,name', 'seller:id,username'])
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $term = '%'.addcslashes($filters['q'], '\%_').'%';
                $query->where(fn ($inner) => $inner
                    ->where('title', 'like', $term)
                    ->orWhere('series', 'like', $term)
                    ->orWhereHas('seller', fn ($seller) => $seller->where('username', 'like', $term)));
            })
            ->when($filters['status'], fn ($query, ItemStatus $status) => $query->where('status', $status))
            ->when($filters['condition'], fn ($query, ItemCondition $condition) => $query->where('condition', $condition))
            ->when($filters['category'], fn ($query, int $category) => $query->where('category_id', $category))
            ->latest()
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'items_page')
            ->withQueryString();
    }
}
