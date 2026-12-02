<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = Str::limit(trim((string) $request->query('q')), 100, '');
        $categoryId = $request->integer('category') ?: null;

        $items = Item::query()
            ->available()
            ->with(['category', 'seller'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '\\%_').'%';
                $query->where(fn ($inner) => $inner->where('title', 'like', $term)->orWhere('series', 'like', $term));
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'items' => $items,
            'categories' => Category::query()->orderBy('id')->get(),
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }
}
