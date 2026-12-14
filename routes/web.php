<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\MenuController as MerchantMenuController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;
use Illuminate\Support\Facades\Route;

// Public Marketplace Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/ajax/menus/{menu}', [HomeController::class, 'menuQuickView'])->name('ajax.menus.show');
Route::get('/katering/{slug}', [HomeController::class, 'merchantDetail'])->name('merchants.show');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/akses-portal', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/akses-portal', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/daftar/katering', [AuthController::class, 'showRegisterMerchant'])->name('register.merchant');
    Route::post('/daftar/katering', [AuthController::class, 'registerMerchant'])->name('register.merchant.store');

    Route::get('/daftar/kantor', [AuthController::class, 'showRegisterCustomer'])->name('register.customer');
    Route::post('/daftar/kantor', [AuthController::class, 'registerCustomer'])->name('register.customer.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Shared Invoice View (Accessible by owning Merchant and owning Customer)
Route::get('/invoice/{invoice:invoice_number}', [InvoiceController::class, 'show'])
    ->middleware('auth')
    ->name('invoices.show');

// Portal Katering (Merchant)
Route::prefix('merchant')
    ->name('merchant.')
    ->middleware(['auth', 'role:merchant'])
    ->group(function () {
        Route::get('/dashboard', [MerchantDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [MerchantProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [MerchantProfileController::class, 'update'])->name('profile.update');

        Route::resource('menus', MerchantMenuController::class)->except(['show']);
        Route::patch('/menus/{menu}/toggle', [MerchantMenuController::class, 'toggleAvailable'])->name('menus.toggle');

        Route::get('/orders', [MerchantOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [MerchantOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('orders.update-status');
    });

// Portal Kantor (Customer)
Route::prefix('kantor')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [CustomerProfileController::class, 'update'])->name('profile.update');

        Route::get('/pesan/{merchant:slug}', [CustomerOrderController::class, 'create'])->name('orders.create');
        Route::post('/pesan/{merchant:slug}', [CustomerOrderController::class, 'store'])->name('orders.store');

        Route::get('/pesanan', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}/batal', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    });
