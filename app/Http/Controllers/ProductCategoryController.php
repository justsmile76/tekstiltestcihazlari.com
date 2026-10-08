<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name_tr')
            ->get();

        return view('products.index', compact('categories'));
    }
}
