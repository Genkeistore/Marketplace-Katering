<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CatalogController as CustomerCatalogController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Merchant\MenuController as MerchantMenuController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:merchant'])->prefix('merchant')->name('merchant.')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('merchant.menus.index'))->name('dashboard');
    Route::get('/profile', [MerchantProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [MerchantProfileController::class, 'update'])->name('profile.update');
    Route::resource('menus', MerchantMenuController::class)->except(['show']);
    Route::get('/orders', [MerchantOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('orders.status');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/catalog', [CustomerCatalogController::class, 'index'])->name('catalog');
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/menus/{menu}/order', [CustomerOrderController::class, 'create'])->name('orders.create');
    Route::post('/menus/{menu}/order', [CustomerOrderController::class, 'store'])->name('orders.store');
});

Route::get('/invoices/{order}', [InvoiceController::class, 'show'])
    ->middleware('auth')
    ->name('invoices.show');