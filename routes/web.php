<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::controller(AuthController::class)->group(function () {
    Route::get('register', 'showRegisterForm')->name('register');
    Route::get('login', 'showLoginForm')->name('login');
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('logout', 'logout')->name('logout');
});

// Routes untuk user sudah login (peminjam & admin)
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // User biasa hanya bisa akses index dan show buku
    Route::get('/buku', [BookController::class, 'index'])->name('buku.index');
    Route::get('/riwayat', [LoanController::class, 'index'])->name('riwayat.index');
    Route::get('/buku/{buku}', [BookController::class, 'show'])->name('buku.show');

    // Peminjaman buku
    Route::post('/buku/{buku}/pinjam', [LoanController::class, 'store'])->name('buku.pinjam');
Route::put('/peminjaman/{loan}', [LoanController::class, 'update'])->name('peminjaman.update');
});

Route::get('/peminjaman/riwayat', [App\Http\Controllers\LoanController::class, 'history'])
    ->name('peminjaman.riwayat')
    ->middleware('auth');

// Routes hanya untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
    // CRUD buku untuk admin, kecuali index & show yang sudah di-route user
    Route::resource('buku', BookController::class)->except(['index', 'show']);

    // Manajemen peminjaman (index, create, store, update)
    Route::resource('peminjaman', LoanController::class)->only(['index', 'create', 'store', 'update']);
    
    // Manajemen kategori
    Route::resource('categories', CategoryController::class);
});
