<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard Terproteksi
Route::middleware('auth')->group(function () {

    Route::get('/petani/dashboard', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return view('petani.dashboard');
    })->name('petani.dashboard');

    Route::get('/penyuluh/dashboard', function () {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return view('penyuluh.dashboard');
    })->name('penyuluh.dashboard');

    Route::get('/admin/dashboard', function () {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');

});