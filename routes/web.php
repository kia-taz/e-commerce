<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// ===== TOKO PELANGGAN (beranda, produk, keranjang, checkout, akun, ...) =====
// Semua rute toko ada di routes/storefront.php
require __DIR__.'/storefront.php';

// ===== LOGIN ADMIN (halaman sendiri, terpisah dari login toko di /masuk) =====
Route::get('/admin/login', [AdminLoginController::class, 'show'])->name('login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('login.attempt');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('logout');
Route::redirect('/login', '/admin/login'); // alamat lama

// ===== ADMIN (hanya akun role admin yang aktif) =====
Route::prefix('admin')->name('admin.')->middleware(AdminOnly::class)->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::get('/produk', [Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/produk/tambah', [Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
    Route::patch('/produk/{product}/arsip', [Admin\ProductController::class, 'archive'])->name('products.archive');
    Route::delete('/produk/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');

    // Kategori
    Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    // Pesanan
    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/pesanan/{order}/pengiriman', [Admin\OrderController::class, 'storeShipment'])->name('orders.shipment');

    // Pelanggan
    // Route::get('/pelanggan', [Admin\CustomerController::class, 'index'])->name('customers.index');
    // Route::get('/pelanggan/{user}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    // Route::patch('/pelanggan/{user}/status', [Admin\CustomerController::class, 'updateStatus'])->name('customers.status');
    Route::get('/pelanggan', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/pelanggan/{user}', [Admin\CustomerController::class, 'show'])->name('customers.show');

    Route::post('/pelanggan/{user}/tangguhkan', [Admin\CustomerController::class, 'suspend'])
        ->name('customers.suspend');

    Route::post('/pelanggan/{user}/aktifkan', [Admin\CustomerController::class, 'activate'])
        ->name('customers.activate');


    // Pembayaran
    Route::get('/pembayaran', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/{payment}', [Admin\PaymentController::class, 'show'])->name('payments.show');
    Route::patch('/pembayaran/{payment}/status', [Admin\PaymentController::class, 'updateStatus'])->name('payments.status');

    // Pengiriman
    Route::get('/pengiriman', [Admin\ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/pengiriman/{shipment}', [Admin\ShipmentController::class, 'show'])->name('shipments.show');
    Route::put('/pengiriman/{shipment}', [Admin\ShipmentController::class, 'update'])->name('shipments.update');

    // Alamat, ulasan, laporan, pengaturan
    Route::get('/alamat', [Admin\AddressController::class, 'index'])->name('addresses.index');
    Route::get('/ulasan', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/ulasan/{review}/status', [Admin\ReviewController::class, 'updateStatus'])->name('reviews.status');
    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [Admin\ReportController::class, 'export'])->name('reports.export');
    Route::get('/pengaturan', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
});
