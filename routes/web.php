<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AspirationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
Route::get('/admin/export-pdf', [AdminController::class, 'exportPDF'])->name('admin.export_pdf');
/*
|--------------------------------------------------------------------------
| Public Routes (Halaman Utama)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| Guest Routes (Belum Login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Sudah Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Group Khusus Admin
    Route::middleware('isRole:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/aspiration/{id}', [AdminController::class, 'show'])->name('aspiration.show');
        Route::put('/aspiration/{id}', [AdminController::class, 'update'])->name('aspiration.update');
        Route::get('/admin/export-pdf', [AdminController::class, 'exportPDF'])->name('admin.export_pdf');
    });

    // Group Khusus Siswa
    Route::middleware('isRole:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        // Rute Dashboard Siswa yang sebelumnya hilang:
        Route::get('/dashboard', [SiswaController::class, 'index'])->name('dashboard');
        Route::get('/aspirasi/detail/{id}', [SiswaController::class, 'show'])->name('aspirasi.show');
        
        // Pengaduan/Aspirasi
        Route::get('/aspirasi/buat', [AspirationController::class, 'create'])->name('aspirasi.create');
        Route::post('/aspirasi/simpan', [AspirationController::class, 'store'])->name('aspirasi.store');
    });
});