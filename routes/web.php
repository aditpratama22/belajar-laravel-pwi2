<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Aditya Bagus Pratama',
        'kelas' => 'D4SM-48-05',
        'nim'   => '707082400071',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/product', [ProductController::class, 'index']); 
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

Route::post('/product', [ProductController::class, 'store']);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Route BARU untuk Modul 10
// Menampilkan detail data produk
Route::get('/product/{id}', [ProductController::class, 'show']);
// Menampilkan halaman form edit
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
// Menyimpan data yang sudah diedit (UPDATE)
Route::put('/product/{id}', [ProductController::class, 'update']);
// Menghapus data (DELETE)
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::resource('/category', CategoryController::class);