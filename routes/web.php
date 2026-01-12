<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| 2. Authentication Routes (Login, Register, Logout)
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.post');
    Route::post('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| 3. Authenticated Routes (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /**
     * Redirector Role: Mengarahkan user ke dashboard yang sesuai setelah login
     */
    Route::get('/dashboard/redirect', function () {
        return (Auth::user()->role === 'penjual') 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('pembeli.dashboard');
    })->name('dashboard.redirect');


    /* --- A. FITUR PEMBELI (prefix: home) --- */
    Route::prefix('home')->group(function () {
        
        // Dashboard & Detail Produk
        Route::get('/', [HomeController::class, 'index'])->name('pembeli.dashboard');
        Route::get('/produk/{id}', [HomeController::class, 'show'])->name('pembeli.produk.show');

        // Fitur Keranjang & Transaksi (CartController)
        Route::controller(CartController::class)->group(function () {
            // Keranjang
            Route::post('/cart/add', 'addToCart')->name('cart.add');
            Route::get('/cart', 'index')->name('pembeli.checkout');
            Route::delete('/cart/remove/{id}', 'remove')->name('cart.remove');
            
            // Checkout & Pembayaran
            Route::get('/payment', 'payment')->name('pembeli.payment');
            Route::post('/checkout/process', 'processOrder')->name('pembeli.processOrder');
            Route::get('/checkout/success', 'success')->name('pembeli.success');
            
            // Riwayat & Status Pesanan
            Route::get('/order/status', 'orderStatus')->name('pembeli.orderStatus');
            Route::post('/order/confirm/{id}', 'confirmReceived')->name('pembeli.orderConfirm');
        });
    });


    /* --- B. FITUR ADMIN / PENJUAL (prefix: admin) --- */
    Route::prefix('admin')->name('admin.')->group(function () {
        
        Route::controller(AdminController::class)->group(function () {
            // Dashboard Utama Admin
            Route::get('/dashboard', 'dashboard')->name('dashboard');

            // Kelola Produk (CRUD)
            Route::get('/produk', 'indexProduct')->name('produk.index');
            Route::get('/produk/tambah', 'createProduct')->name('produk.create');
            Route::post('/produk/simpan', 'storeProduct')->name('produk.store');
            Route::get('/produk/{id}/edit', 'editProduct')->name('produk.edit');
            Route::put('/produk/{id}/update', 'updateProduct')->name('produk.update');
            Route::delete('/produk/{id}/delete', 'destroyProduct')->name('produk.destroy');

            // Kelola Transaksi Masuk (Order yang dibeli orang lain)
            Route::get('/transaksi', 'transaksi')->name('transaksi');
            Route::patch('/transaksi/{id}/status', 'updateStatus')->name('transaksi.updateStatus');
            Route::delete('/transaksi/{id}/destroy', 'destroyOrder')->name('transaksi.destroy');

            Route::get('/chat', 'chat')->name('chat');
        });
    });
});