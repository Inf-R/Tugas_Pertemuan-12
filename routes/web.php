<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Tugas 2: Bulk Delete (harus SEBELUM resource)
Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])->name('buku.bulk-delete');

// Tugas 3: Export CSV (harus SEBELUM resource)
Route::get('/buku/export', [BukuController::class, 'export'])->name('buku.export');

// Search & Filter (harus SEBELUM resource)
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])->name('buku.kategori');

// Resource Routes
Route::resource('buku', BukuController::class);
Route::resource('anggota', AnggotaController::class);
