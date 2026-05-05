<?php

use Illuminate\Support\Facades\Route;


Route::get('/beranda', function () {
    return view('cafe.beranda');
});

Route::get('/tentang', function () {
    return view('cafe.tentang');
});

Route::get('/menu', function () {
    return view('cafe.menu');
});

Route::get('/spesial', function () {
    return view('cafe.spesial');
});

Route::get('/galerireservasi', function () {
    return view('cafe.galerireservasi');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route Group Middleware Auth untuk bagian backend Admin
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

});