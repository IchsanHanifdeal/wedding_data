<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarriageReportController;
use App\Http\Controllers\MigrationController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerProcess']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/marriage-reports/export', [MarriageReportController::class, 'export'])->name('marriage-reports.export');
    Route::post('/marriage-reports/{id}/validate', [MarriageReportController::class, 'validateReport'])
        ->name('marriage-reports.validate')
        ->middleware('role:SuperAdmin');
    Route::resource('marriage-reports', MarriageReportController::class)->names('marriage-reports');

    Route::resource('users', UserController::class)->middleware('role:SuperAdmin');

    Route::get('/migration', [MigrationController::class, 'index'])->name('migration.index')->middleware('role:SuperAdmin');
    Route::post('/migration/preview', [MigrationController::class, 'preview'])->name('migration.preview')->middleware('role:SuperAdmin');
    Route::post('/migration/import', [MigrationController::class, 'import'])->name('migration.import')->middleware('role:SuperAdmin');
});
