<?php

// Rute toko pelanggan. Dimuat dari routes/web.php lewat: require __DIR__.'/storefront.php';

use App\Http\Controllers\Admin\RefundController as AdminRefundController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Storefront\AccountController;
use App\Http\Controllers\Storefront\AddressController;
use App\Http\Controllers\Storefront\AuthController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\OrderController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\RefundController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\CustomerAuth;
use Illuminate\Support\Facades\Route;

// ===== Boleh dilihat siapa saja (tanpa login) =====
Route::get('/', [ProductController::class, 'home'])->name('store.home');
Route::get('/produk', [ProductController::class, 'index'])->name('store.products');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('store.product');

// ===== Masuk & daftar (hanya untuk yang belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('customer.login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('customer.register.store');
});

// ===== Wajib login =====
Route::middleware(CustomerAuth::class)->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('customer.logout');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::post('/keranjang/checkout', [CartController::class, 'select'])->name('cart.select');
    Route::patch('/keranjang/{variant}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{variant}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/akun', [AccountController::class, 'index'])->name('account');
    Route::patch('/akun', [AccountController::class, 'update'])->name('account.update');

    Route::get('/akun/alamat', [AddressController::class, 'index'])->name('addresses.index');
    Route::get('/akun/alamat/tambah', [AddressController::class, 'create'])->name('addresses.create');
    Route::post('/akun/alamat', [AddressController::class, 'store'])->name('addresses.store');
    Route::get('/akun/alamat/{address}/ubah', [AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/akun/alamat/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::patch('/akun/alamat/{address}/utama', [AddressController::class, 'makeDefault'])->name('addresses.default');
    Route::delete('/akun/alamat/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    Route::get('/akun/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:order_number}/refund', [RefundController::class, 'store'])->name('refunds.store');
    Route::post('/pesanan/{order:order_number}/simulasi-bayar', [OrderController::class, 'simulatePay'])->name('orders.simulate');
});

// Tautan lama "Lacak pesanan" sekarang menjadi "Pesanan Saya"
Route::redirect('/lacak', '/akun/pesanan')->name('track');

// ===== ADMIN: Edit Toko (logo, foto, teks, warna tema beranda) =====
Route::prefix('admin')->name('admin.')->middleware(AdminOnly::class)->group(function () {
    Route::get('/edit-toko', [SiteController::class, 'index'])->name('site.index');
    Route::put('/edit-toko', [SiteController::class, 'update'])->name('site.update');
    Route::post('/edit-toko/reset', [SiteController::class, 'reset'])->name('site.reset');

    // Refund
    Route::get('/refund', [AdminRefundController::class, 'index'])->name('refunds.index');
    Route::patch('/refund/{refund}', [AdminRefundController::class, 'process'])->name('refunds.process');
});
