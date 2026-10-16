<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Standard;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->whereHas('products', fn ($query) => $query->where('is_active', true))
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name_tr')
            ->get();

        $products = Product::query()
            ->with(['categories', 'coverMedia', 'standards'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $standards = Standard::query()
            ->where('is_active', true)
            ->with(['products' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
            ->has('products')
            ->orderBy('organization')
            ->orderBy('code')
            ->get();

        return view('products.index', compact('categories', 'products', 'standards'));
    }

    public function show(string $category): View
    {
        $category = Category::query()
            ->where('slug', $category)
            ->where('is_active', true)
            ->firstOrFail();

        $products = $category->products()->with(['coverMedia', 'standards'])->where('is_active', true)->orderBy('sort_order')->get();

        return view('products.category', compact('category', 'products'));
    }

    public function product(string $product): View
    {
        $product = Product::query()
            ->with(['categories', 'coverMedia', 'standards'])
            ->where('slug', $product)
            ->where('is_active', true)
            ->firstOrFail();

        $category = $product->categories->first();
        $relatedProducts = $category
            ? $category->products()
                ->with('coverMedia')
                ->where('is_active', true)
                ->whereKeyNot($product->id)
                ->orderBy('sort_order')
                ->orderBy('name_tr')
                ->limit(4)
                ->get()
            : collect();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
