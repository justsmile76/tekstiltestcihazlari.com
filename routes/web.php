<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\SitemapController;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/urunler', [ProductCategoryController::class, 'index'])->name('products.index');
Route::get('/urunler/{category}', [ProductCategoryController::class, 'show'])
    ->where('category', '[a-z0-9-]+')
    ->name('products.category');
Route::get('/urun/{product}', [ProductCategoryController::class, 'product'])
    ->where('product', '[a-z0-9-]+')
    ->name('products.show');

Route::view('/standartlar', 'welcome')->name('standards.index');
Route::view('/standart/{standard}', 'welcome')
    ->where('standard', '[a-z0-9-]+')
    ->name('standards.show');

Route::view('/hakkimizda', 'about')->name('about');
Route::view('/hizmetler', 'welcome')->name('services');
Route::view('/blog', 'welcome')->name('blog.index');
Route::view('/blog/{post}', 'welcome')
    ->where('post', '[a-z0-9-]+')
    ->name('blog.show');
Route::get('/iletisim', [InquiryController::class, 'contact'])->name('contact');
Route::post('/iletisim', [InquiryController::class, 'storeContact'])->middleware('throttle:5,10')->name('contact.store');
Route::get('/teklif-al', [InquiryController::class, 'quote'])->name('quote.create');
Route::post('/teklif-al', [InquiryController::class, 'storeQuote'])->middleware('throttle:5,10')->name('quote.store');

Route::get('/admin', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [AuthController::class, 'destroy'])->name('admin.logout');
Route::get('/admin/panel', function (Request $request) {
    $admin = Admin::whereKey($request->session()->get('admin_id'))->where('is_active', true)->first();
    abort_unless($admin, 403);
    $stats = [
        'products' => DB::table('products')->count(),
        'categories' => DB::table('categories')->count(),
        'standards' => DB::table('standards')->count(),
        'quotes' => DB::table('quotes')->count(),
        'messages' => DB::table('contact_messages')->count(),
    ];

    return view('admin.dashboard', compact('admin', 'stats'));
})->name('admin.dashboard');
Route::middleware('admin.auth')->prefix('admin/categories')->name('admin.categories.')->group(function () { Route::get('/', [CategoryController::class, 'index'])->name('index'); Route::get('/create', [CategoryController::class, 'create'])->name('create'); Route::post('/', [CategoryController::class, 'store'])->name('store'); });
