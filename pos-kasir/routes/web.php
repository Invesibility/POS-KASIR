<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Rute untuk user yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rute untuk user yang SUDAH login
Route::middleware('auth')->group(function () {
    // Arahkan root URL langsung ke dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('products', App\Http\Controllers\ProductController::class);
    Route::get('/pos', [App\Http\Controllers\PosController::class, 'index'])->name('pos.index'); //Route Sistem Kasir
    Route::post('/pos/checkout', [App\Http\Controllers\PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{id}', [App\Http\Controllers\PosController::class, 'receipt'])->name('pos.receipt');
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
});
