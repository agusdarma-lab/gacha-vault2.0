<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    /** Columns the item card needs; nothing else is read from the table. */
    private const CARD_COLUMNS = [
        'id', 'seller_id', 'category_id', 'title', 'series', 'price',
        'condition', 'status', 'image_path', 'is_mystery', 'created_at',
    ];

    public function index(Request $request): Response
    {
        $search = Str::limit(trim((string) $request->query('q')), 100, '');
        $categoryId = $request->integer('category') ?: null;

        $items = Item::query()
            ->select(self::CARD_COLUMNS)
            ->available()
            ->with(['category:id,name', 'seller:id,username'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '\%_').'%';
                $query->where(fn ($inner) => $inner->where('title', 'like', $term)->orWhere('series', 'like', $term));
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $data = [
            'items' => $items,
            'categories' => Category::cachedOptions(),
            'search' => $search,
            'categoryId' => $categoryId,
        ];

        // Fetch requests from the category pills or pagination get only the results block.
        $view = $request->ajax() ? 'catalog.partials.results' : 'catalog.index';

        // The same URL serves two bodies, so caches must key on the header too.
        return response()->view($view, $data)->header('Vary', 'X-Requested-With');
    }
}
