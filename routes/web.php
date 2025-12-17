<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\LoginController;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/daftar', [PpdbController::class, 'register'])->name('ppdb.register');
Route::post('/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/cari', [PpdbController::class, 'cari'])->name('ppdb.cari'); // Fitur Cari (Nanti kita buat)
Route::get('/cetak-bukti/{id}', [PpdbController::class, 'cetakBukti'])->name('ppdb.cetak');

// Login & Logout
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Halaman KHUSUS ADMIN (Dipagari Middleware Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/pendaftar', [PpdbController::class, 'dataPendaftar'])->name('ppdb.admin');
    Route::get('/admin/verifikasi/{id}/{status}', [PpdbController::class, 'verifikasi'])->name('ppdb.verifikasi');
});