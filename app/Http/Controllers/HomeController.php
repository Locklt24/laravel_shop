<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount([
                'products as products_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('name')
            ->get();

        $categoryPriority = [
            'ao' => 1,
            'quan' => 2,
            'vay' => 3,
            'phu-kien' => 4,
        ];

        $categories = $categories
            ->sortBy(fn (Category $category): int => $categoryPriority[$category->slug] ?? 99)
            ->values();

        $keyword = $request->query('keyword');
        $categoryId = $request->query('category_id');
        $minPrice = $request->integer('min_price');
        $maxPrice = $request->integer('max_price');
        $availability = $request->string('availability')->toString();
        $sort = $request->string('sort')->toString();
        $products = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->withSum('variants', 'stock')
            ->when($keyword, function ($query, $keyword) {
                $query->where('name', 'like', "%{$keyword}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($minPrice > 0, fn ($query) => $query->where('price', '>=', $minPrice))
            ->when($maxPrice > 0, fn ($query) => $query->where('price', '<=', $maxPrice))
            ->when($availability === 'in', fn ($query) => $query->whereHas(
                'variants',
                fn ($variantQuery) => $variantQuery->where('stock', '>', 0)
            ))
            ->when($availability === 'out', fn ($query) => $query->whereDoesntHave(
                'variants',
                fn ($variantQuery) => $variantQuery->where('stock', '>', 0)
            ))
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($sort, ['price_asc', 'price_desc', 'name'], true), fn ($query) => $query->latest())
            ->paginate(6)
            ->withQueryString()
            ->fragment('san-pham');

        return view('home', compact(
            'categories',
            'products',
            'keyword',
            'categoryId',
            'minPrice',
            'maxPrice',
            'availability',
            'sort',
        ));
    }
}
