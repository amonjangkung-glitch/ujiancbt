<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PengaduanController::class, 'dashboard'])->name('dashboard');

    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/buat', [PengaduanController::class, 'create'])
        ->middleware('role:siswa')
        ->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])
        ->middleware('role:siswa')
        ->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/tanggapan', [PengaduanController::class, 'reply'])
        ->middleware('role:admin')
        ->name('pengaduan.reply');
    Route::post('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'status'])
        ->middleware('role:admin')
        ->name('pengaduan.status');
    Route::post('/pengaduan/{pengaduan}/ulasan', [PengaduanController::class, 'ulasan'])
        ->middleware('role:siswa')
        ->name('pengaduan.ulasan');
    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('pengaduan.destroy');

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->middleware('role:admin')
        ->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])
        ->middleware('role:admin')
        ->name('kategori.store');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('kategori.destroy');

    Route::get('/pengguna', [AuthController::class, 'users'])
        ->middleware('role:admin')
        ->name('users.index');
    Route::delete('/pengguna/{user}', [AuthController::class, 'destroyUser'])
        ->middleware('role:admin')
        ->name('users.destroy');
});
