<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataSpkController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManualBookController;

// =====================
// Auth Routes
// =====================
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================
// Protected Routes
// =====================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/train', [DashboardController::class, 'trainModel'])->name('dashboard.train');
    Route::post('/dashboard/quick-predict', [DashboardController::class, 'quickPredict'])->name('dashboard.quick-predict');

    // =====================
    // Data SPK - SPECIAL ROUTES (HARUS DI ATAS)
    // =====================
    Route::get('/data/import', [DataSpkController::class, 'showImport'])
        ->name('data.import.form');

    Route::post('/data/import', [DataSpkController::class, 'import'])
        ->name('data.import');

    Route::get('/data/export', [DataSpkController::class, 'export'])
        ->name('data.export');

    Route::get('/data/template', [DataSpkController::class, 'downloadTemplate'])
        ->name('data.template');

    Route::post('/data/reset', [DataSpkController::class, 'destroyAll'])
        ->name('data.reset');

    Route::post('/data/batch-predict', [DataSpkController::class, 'batchPredict'])
        ->name('data.batch-predict');

    // =====================
    // Data SPK - RESOURCE
    // =====================
    Route::resource('data', DataSpkController::class)->except(['show']);

    Route::get('/data/{data}', [DataSpkController::class, 'show'])
        ->name('data.show');

    // Manual Book Routes
    Route::prefix('manual')->name('manual.')->group(function () {
        Route::get('/', [ManualBookController::class, 'index'])->name('index');
        Route::get('/penggunaan', [ManualBookController::class, 'penggunaan'])->name('penggunaan');
        Route::get('/perhitungan', [ManualBookController::class, 'perhitungan'])->name('perhitungan');
        Route::get('/contoh', [ManualBookController::class, 'contoh'])->name('contoh');
        Route::get('/api', [ManualBookController::class, 'api'])->name('api');
    });
});
