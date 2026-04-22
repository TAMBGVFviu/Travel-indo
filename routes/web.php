<?php

use Illuminate\Support\Facades\Route;

// Rute utama (homepage) sekarang mengarah ke file travel.blade.php
Route::get('/', function () {
    return view('travel');
});

// Kamu juga bisa menambahkan rute-rute lain sesuai nama file-nya
// Misalnya untuk about, blog, gallery, dll.
Route::get('/about', function () {
    return view('about');
});

Route::get('/gallery', function () {
    return view('gallery');
});

// Jika kamu ingin otomatis semua file blade bisa diakses dengan nama file-nya:
Route::get('/{view}', function ($view) {
    // Hilangkan .html jika ada
    $viewName = str_replace('.html', '', $view);
    
    if (view()->exists($viewName)) {
        return view($viewName);
    }
    abort(404);
});
