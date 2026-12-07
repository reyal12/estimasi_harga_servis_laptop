<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EstimasiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureSessionToken;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Configure rate limiter for estimation endpoint
RateLimiter::for('estimasi', function (Request $request) {
    return Limit::perMinute(30)->by($request->ip());
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Estimation is a customer feature; administrators only monitor saved results.
    Route::middleware([EnsureRole::class . ':pengguna', EnsureSessionToken::class])->group(function () {
        Route::get('/estimasi', [EstimasiController::class, 'create'])->name('estimasi.form');
        Route::post('/estimasi', [EstimasiController::class, 'store'])
            ->name('estimasi.store')
            ->middleware('throttle:estimasi');
    });

    Route::middleware([EnsureSessionToken::class])->group(function () {
        Route::get('/estimasi/{id}/hasil', [EstimasiController::class, 'hasil'])->name('estimasi.hasil');

        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->name('riwayat.show');
    });
    Route::delete('/riwayat/{id}', [RiwayatController::class, 'destroy'])
        ->middleware([EnsureRole::class . ':pengguna', EnsureSessionToken::class])
        ->name('riwayat.destroy');

    Route::middleware([EnsureRole::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/model-fuzzy', [AdminController::class, 'model'])->name('model');
    });
});
