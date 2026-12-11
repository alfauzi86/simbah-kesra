<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LembagaController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/admin', DashboardController::class)->name('admin.dashboard');
    Route::get('/admin/lembaga', LembagaController::class)->name('admin.lembaga.index');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
