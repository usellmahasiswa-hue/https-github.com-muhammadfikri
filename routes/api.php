<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes - USell Version 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    /*
    |----------------------------------------------------------------------
    | 1. PUBLIC ENDPOINTS (Tanpa Token)
    |----------------------------------------------------------------------
    */
    
    // Autentikasi
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Produk untuk pembeli
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);


    /*
    |----------------------------------------------------------------------
    | 2. PROTECTED ENDPOINTS (Wajib Token Bearer)
    |----------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        // --- Fitur User (Profile & Logout) ---
        Route::get('/me', function (Request $request) {
            return response()->json([
                'status' => 'success',
                'user' => $request->user()
            ]);
        });
        Route::post('/logout', [AuthController::class, 'logout']);


        // --- Fitur Transaksi (Untuk Pembeli) ---
        Route::get('/orders', [OrderController::class, 'index']); // Riwayat belanja saya


        // --- Fitur Khusus Penjual (Admin API) ---
        Route::prefix('admin')->group(function () {
            
            // Statistik Bisnis
            Route::get('/stats', [ProductController::class, 'getDashboardStats']);

            // CRUD Produk via API
            Route::post('/products', [ProductController::class, 'store']);     // Tambah
            Route::put('/products/{id}', [ProductController::class, 'update']); // Update
            Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Hapus

            // Manajemen Pesanan Masuk
            Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);
            
        });
    });
});