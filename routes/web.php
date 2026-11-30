<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\SuntikController;
use App\Http\Controllers\DeviceController;

// ── PUBLIC LANDING ─────────────────────────
Route::get('/', fn() => view('landing'))->name('landing');

// ── AUTH ───────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── DASHBOARD (auth required) ───────────────
Route::middleware(['auth', 'verified.bot'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Sewa Bot
    Route::get('/sewa',          [SewaController::class, 'index'])->name('sewa');
    Route::post('/sewa/order',   [SewaController::class, 'order'])->name('sewa.order');
    Route::post('/sewa/confirm', [SewaController::class, 'confirm'])->name('sewa.confirm');

    // Link Perangkat WA
    Route::get('/device',           [DeviceController::class, 'index'])->name('device');
    Route::post('/device/pair',     [DeviceController::class, 'pair'])->name('device.pair');
    Route::get('/device/qr',        [DeviceController::class, 'getQR'])->name('device.qr');
    Route::post('/device/unlink',   [DeviceController::class, 'unlink'])->name('device.unlink');

    // Suntik Sosmed
    Route::get('/suntik',           [SuntikController::class, 'index'])->name('suntik');
    Route::post('/suntik/order',    [SuntikController::class, 'order'])->name('suntik.order');
    Route::get('/suntik/status/{id}', [SuntikController::class, 'status'])->name('suntik.status');

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::post('/sewa/aktivasi', [SewaController::class, 'aktivasi'])->name('sewa.aktivasi');
        Route::get('/admin/orders',   [DashboardController::class, 'orders'])->name('admin.orders');
    });
});

// ── ANTI-BOT HONEYPOT ─────────────────────
Route::any('/wp-admin',    fn() => abort(403));
Route::any('/admin.php',   fn() => abort(403));
Route::any('/.env',        fn() => abort(403));
Route::any('/xmlrpc.php',  fn() => abort(403));
