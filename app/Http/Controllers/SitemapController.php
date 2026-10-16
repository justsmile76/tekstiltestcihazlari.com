<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', [
                'categories' => Category::query()->where('is_active', true)->orderBy('updated_at')->get(),
                'products' => Product::query()->where('is_active', true)->orderBy('updated_at')->get(),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
