<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Halaman Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::resource('/category', CategoryController::class);

// Halaman Tentang Kami
Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Muhammad Yusuf Ekhar Putraramadhana',
        'kelas' => 'D4SM-48-05',
        'nim' => '707082400125',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']); // wajib di atas /product/{id}
Route::post('/product', [ProductController::class, 'store']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);


