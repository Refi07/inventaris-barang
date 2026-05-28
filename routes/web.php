<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;

// Halaman utama otomatis ke daftar barang
Route::get('/', function () {
    return redirect()->route('items.index');
});

// Route CRUD Barang
Route::resource('items', ItemController::class);

// Route CRUD Kategori
Route::resource('categories', CategoryController::class);