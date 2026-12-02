<?php

namespace App\Http\Controllers;

use App\Enums\ItemCondition;
use App\Enums\ItemStatus;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(private readonly ItemService $items) {}

    public function show(Request $request, Item $item): View
    {
        $item->load(['category', 'seller']);

        $viewer = $request->user();
        $isSeller = $viewer?->id === $item->seller_id;
        $isAvailable = $item->status === ItemStatus::Available;

        return view('items.show', [
            'item' => $item,
            'isSeller' => $isSeller,
            'canBuy' => $viewer && ! $isSeller && $isAvailable && Route::has('orders.store'),
            'showLoginPrompt' => ! $viewer && $isAvailable,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Item::class);

        return view('items.create', $this->formData());
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = $this->items->create($request->user(), $request->itemData(), $request->file('image'));

        return redirect()->route('dashboard.seller')->with('success', 'Barang "'.$item->title.'" sudah dipajang di etalase.');
    }

    public function edit(Item $item): View
    {
        Gate::authorize('update', $item);

        return view('items.edit', $this->formData() + ['item' => $item]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $this->items->update($item, $request->itemData(), $request->file('image'), $request->boolean('remove_image'));

        return redirect()->route('dashboard.seller')->with('success', 'Perubahan barang berhasil disimpan.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        Gate::authorize('delete', $item);

        $this->items->delete($item);

        return redirect()->route('dashboard.seller')->with('success', 'Barang sudah ditarik dari etalase.');
    }

    private function formData(): array
    {
        return [
            'categories' => Category::query()->orderBy('id')->pluck('name', 'id')->all(),
            'conditions' => ItemCondition::options(),
        ];
    }
}
