<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/urunler', 'welcome')->name('products.index');
Route::view('/urunler/{category}', 'welcome')
    ->where('category', '[a-z0-9-]+')
    ->name('products.category');
Route::view('/urun/{product}', 'welcome')
    ->where('product', '[a-z0-9-]+')
    ->name('products.show');

Route::view('/standartlar', 'welcome')->name('standards.index');
Route::view('/standart/{standard}', 'welcome')
    ->where('standard', '[a-z0-9-]+')
    ->name('standards.show');

Route::view('/hakkimizda', 'welcome')->name('about');
Route::view('/hizmetler', 'welcome')->name('services');
Route::view('/blog', 'welcome')->name('blog.index');
Route::view('/blog/{post}', 'welcome')
    ->where('post', '[a-z0-9-]+')
    ->name('blog.show');
Route::view('/iletisim', 'welcome')->name('contact');
Route::view('/teklif-al', 'welcome')->name('quote.create');

Route::view('/admin', 'welcome')->name('admin.login');