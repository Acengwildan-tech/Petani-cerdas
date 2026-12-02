<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenyuluhDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/petani/dashboard', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return view('petani.dashboard');
    })->name('petani.dashboard');

    // =========================================================
    // GRUP ROUTE KHUSUS PENYULUH PERTANIAN
    // =========================================================
    Route::get('/penyuluh/dashboard', function () {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->index();
    })->name('penyuluh.dashboard');

    Route::get('/penyuluh/petani-binaan', function () {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return view('penyuluh.petani-binaan');
    })->name('penyuluh.binaan');

    Route::get('/penyuluh/rekomendasi', function () {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return view('penyuluh.rekomendasi');
    })->name('penyuluh.rekomendasi');

    Route::post('/penyuluh/rekomendasi', function (Request $request) {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->storeRekomendasi($request);
    })->name('rekomendasi.store');

    Route::get('/admin/dashboard', function () {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');

});