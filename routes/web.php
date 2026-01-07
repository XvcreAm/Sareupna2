<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DetailProdukController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CallbackController;
use App\Http\Controllers\DaftarRiwayatController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\AdminTransaksiController;



// Admin
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');
});


// Produk Admin
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/admin/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/admin/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/admin/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/admin/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/admin/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
});

// Data Pengguna Admin
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::delete('/admin/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
});

// Data Transaksi Admin
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::delete('/admin/transaksi/{id}', [AdminTransaksiController::class, 'destroy'])->name('transaksi.destroy');
});

// user sebelum login
route::get('/', [App\Http\Controllers\HomeController::class, 'blmlogin'])->name('user.welcome');

// User setelah login
route::get('/home', [App\Http\Controllers\HomeController::class, 'sdhlogin'])->name('user.home');


// Detail Produk User
Route::get('/produk', [DetailProdukController::class, 'detail'])->name('produk.detail');

//cart
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
});

// checkout
Route::middleware('auth')->group(function() {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/process-midtrans', [CheckoutController::class, 'processMidtrans'])->name('checkout.process.midtrans');
});

// Detail Transaksi
Route::get('/order/status/{id}', [DetailTransaksiController::class, 'detailtransaksi'])->name('order.status');

Route::get('/riwayat', [DaftarRiwayatController::class, 'riwayat'])->middleware('auth')->name('transaksi.riwayat');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';

