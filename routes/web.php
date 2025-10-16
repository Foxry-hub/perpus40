<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FineController;

// Landing page
Route::get('/', function () {
    // Jika sudah login, redirect ke dashboard
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('landing');
})->name('home');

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
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\UserProfileController::class, 'update'])->name('profile.update');

    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // User biasa hanya bisa akses index dan show buku
    Route::get('/buku', [BookController::class, 'index'])->name('buku.index');
    Route::get('/riwayat', [LoanController::class, 'index'])->name('riwayat.index');
    Route::get('/buku/{buku}', [BookController::class, 'show'])->name('buku.show');
    Route::post('/buku/{book}/rate', [BookController::class, 'rate'])->name('books.rate');
    Route::post('/buku/{book}/comment', [BookController::class, 'comment'])->name('books.comment');
    Route::post('/comment/{comment}/like', [BookController::class, 'likeComment'])->name('comments.like');
    Route::post('/comment/{comment}/reply', [BookController::class, 'replyComment'])->name('comments.reply');
    Route::put('/comment/{comment}/update', [BookController::class, 'updateComment'])->name('comments.update');
    Route::delete('/comment/{comment}/delete', [BookController::class, 'deleteComment'])->name('comments.delete');
    Route::post('/reply/{reply}/like', [BookController::class, 'likeReply'])->name('replies.like');
    Route::put('/reply/{reply}/update', [BookController::class, 'updateReply'])->name('replies.update');
    Route::delete('/reply/{reply}/delete', [BookController::class, 'deleteReply'])->name('replies.delete');
    
    // Pending loans route
    Route::get('/peminjaman/pending', [LoanController::class, 'pending'])->name('peminjaman.pending');

    // Peminjaman buku
    Route::post('/buku/{buku}/pinjam', [LoanController::class, 'store'])->name('buku.pinjam');
    Route::put('/peminjaman/{loan}', [LoanController::class, 'update'])->name('peminjaman.update');
    
    // Riwayat peminjaman untuk peminjam (hanya milik mereka sendiri)
    Route::get('/peminjaman/saya', [LoanController::class, 'myLoans'])->name('peminjaman.saya');

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unreadCount');
});

Route::get('/peminjaman/riwayat', [App\Http\Controllers\LoanController::class, 'history'])
    ->name('peminjaman.riwayat')
    ->middleware('auth');

// Routes untuk Denda
Route::middleware(['auth'])->prefix('denda')->group(function () {
    Route::get('/', [FineController::class, 'index'])->name('fines.index');
    Route::post('/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');
    Route::get('/unpaid-count', [FineController::class, 'getUnpaidCount'])->name('fines.unpaid-count');
    Route::get('/unpaid', [FineController::class, 'getUnpaidFines'])->name('fines.unpaid');
});

// Routes untuk Laporan (Admin & Petugas)
Route::middleware(['auth'])->prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/preview', [LaporanController::class, 'preview'])->name('laporan.preview');
    Route::get('/pdf', [LaporanController::class, 'generatePDF'])->name('laporan.pdf');
    Route::get('/excel', [LaporanController::class, 'generateExcel'])->name('laporan.excel');
});

// Routes hanya untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
    // User Profile Management Routes
    Route::get('/admin/user-profiles', [UserProfileController::class, 'index'])->name('admin.user-profiles.index');
    Route::get('/admin/user-profiles/{profile}', [UserProfileController::class, 'show'])->name('admin.user-profiles.show');
    Route::get('/admin/user-profiles/{profile}/edit', [UserProfileController::class, 'adminEdit'])->name('admin.user-profiles.edit');
    Route::put('/admin/user-profiles/{profile}', [UserProfileController::class, 'adminUpdate'])->name('admin.user-profiles.update');
    Route::delete('/admin/user-profiles/{profile}', [UserProfileController::class, 'destroy'])->name('admin.user-profiles.destroy');

    // CRUD buku untuk admin, kecuali index & show yang sudah di-route user
    Route::resource('buku', BookController::class)->except(['index', 'show']);

    // Manajemen peminjaman (index, create, store, update)
    Route::resource('peminjaman', LoanController::class)->only(['index', 'create', 'store', 'update']);
    
    // Manajemen kategori
    Route::resource('categories', CategoryController::class);
});
