<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\TentangController;

/*
|--------------------------------------------------------------------------
| Web Routes - Toko Online
|--------------------------------------------------------------------------
*/

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Produk
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

// Halaman Keranjang
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');

// Halaman Tentang
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
