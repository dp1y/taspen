<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceScheduleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RepairLogController;
use App\Http\Controllers\RepairRequestController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard — all roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Assets ── admin only CRUD, all roles can view ──
    Route::get('/assets',          [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/{asset}',  [AssetController::class, 'show'])->name('assets.show');
    Route::middleware('role:admin')->group(function () {
        Route::get('/assets/create',       [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets',             [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}',      [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}',   [AssetController::class, 'destroy'])->name('assets.destroy');
    });

    // ── Maintenance schedules — management can view, admin can manage ──
    Route::get('/maintenance',          [MaintenanceScheduleController::class, 'index'])->name('maintenance.index');
    Route::get('/maintenance/{schedule}',[MaintenanceScheduleController::class, 'show'])->name('maintenance.show');

    // ── Repair requests — all roles can submit & view own ──
    Route::get('/repairs', [RepairRequestController::class, 'index'])->name('repairs.index');

    // Submit — MUST be before /{repair} wildcard to avoid route collision
    Route::middleware('role:admin,karyawan')->group(function () {
        Route::get('/repairs/create', [RepairRequestController::class, 'create'])->name('repairs.create');
        Route::post('/repairs',       [RepairRequestController::class, 'store'])->name('repairs.store');
    });

    Route::get('/repairs/{repair}', [RepairRequestController::class, 'show'])->name('repairs.show');

    // Approve/reject — admin (low-cost) & kepala (all) — policy handles fine-grained logic
    Route::middleware('role:admin,kepala_cabang')->group(function () {
        Route::post('/repairs/{repair}/approve', [RepairRequestController::class, 'approve'])->name('repairs.approve');
        Route::post('/repairs/{repair}/reject',  [RepairRequestController::class, 'reject'])->name('repairs.reject');
    });

    // Log service result — admin only
    Route::middleware('role:admin')->group(function () {
        Route::get('/repairs/{repair}/logs/create', [RepairLogController::class, 'create'])->name('repairs.logs.create');
        Route::post('/repairs/{repair}/logs',       [RepairLogController::class, 'store'])->name('repairs.logs.store');
    });
});

require __DIR__.'/auth.php';
