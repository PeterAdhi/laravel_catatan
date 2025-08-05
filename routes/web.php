<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerjalananController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminPerjalananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route untuk catatan perjalanan
Route::resource('perjalanan', PerjalananController::class)
    ->middleware(['auth', 'verified']);

// Tambahkan ini di atas 'require __DIR__.'/auth.php';'
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

// BARIS INI WAJIB ADA untuk memuat rute profil dan otentikasi lainnya
require __DIR__.'/auth.php';