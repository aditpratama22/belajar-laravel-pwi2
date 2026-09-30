<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routing Soal 3
Route::get('/home', function () {
    return 'Selamat Pagi Dunia, 707082400071';
});