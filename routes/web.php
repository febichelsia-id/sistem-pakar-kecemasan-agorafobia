<?php

use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\GangguanController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DiagnosaController;
use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;

// Autentikasi Login, Register & Logout
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ganti Avatar (Untuk Admin & Pengguna yang Login)
Route::middleware('auth')->post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

// ====================================================
// HALAMAN KHUSUS PENGGUNA (ROLE: user)
// ====================================================
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/beranda', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/pojok-tenang', [HomeController::class, 'games'])->name('games');
    Route::get('/saran', [HomeController::class, 'saran'])->name('saran');
    Route::post('/saran', [HomeController::class, 'storeSaran'])->name('saran.store');
    Route::get('/edukasi', [HomeController::class, 'edukasi'])->name('edukasi');

    // Route Chatbot Curhat Teman PEKA (Google Gemini AI)
    Route::post('/chatbot', [HomeController::class, 'chatbot'])->name('chatbot');

    Route::get('/diagnosa', [DiagnosaController::class, 'index'])->name('diagnosa.index');
    Route::post('/diagnosa/proses', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');
    Route::get('/riwayat', [DiagnosaController::class, 'riwayat'])->name('diagnosa.riwayat');
    Route::get('/riwayat/{riwayat}', [DiagnosaController::class, 'show'])->name('diagnosa.show');
});

// ====================================================
// HALAMAN KHUSUS ADMIN / PAKAR (ROLE: admin)
// ====================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminDashboard::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminDashboard::class, 'updateProfile'])->name('profile.update');
    Route::resource('gangguan', GangguanController::class)->except(['show']);
    Route::resource('gejala', GejalaController::class)->except(['show']);
    Route::resource('aturan', AturanController::class)->except(['show']);
    Route::get('/saran', [AdminDashboard::class, 'saran'])->name('saran.index');
    Route::post('/saran/{saran}/balas', [AdminDashboard::class, 'balasSaran'])->name('saran.balas');
});