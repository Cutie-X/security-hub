<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\SecurityAlertController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin routes
    Route::middleware(['admin', 'activity'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])
            ->name('admin.audit-logs.index');

        Route::get('/admin/security-alerts', [SecurityAlertController::class, 'index'])
            ->name('admin.security-alerts.index');

        Route::get('/admin/users', [UserController::class, 'index'])
            ->name('admin.users.index');

        Route::get('/admin/reports', [ReportController::class, 'index'])
            ->name('admin.reports.index');

        Route::get('/admin/settings', [SettingController::class, 'index'])
            ->name('admin.settings.index');
            
    });
});

require __DIR__.'/auth.php';