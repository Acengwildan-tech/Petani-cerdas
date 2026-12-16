<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenyuluhDashboardController;
use App\Http\Controllers\PetaniController;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================
// HALAMAN UTAMA (LANDING PAGE PUBLIK SEBELUM LOGIN)
// =========================================================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// =========================================================
// AUTENTIKASI (LOGIN, REGISTER, LOGOUT)
// =========================================================
Route::middleware(PreventBackHistory::class)->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', PreventBackHistory::class])->group(function () {

    // =========================================================
    // GRUP ROUTE KHUSUS PETANI
    // =========================================================
    Route::get('/petani/dashboard', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->dashboard();
    })->name('petani.dashboard');

    Route::get('/petani/jadwal-tani', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        if (! Auth::user()->hasFeatureAccess('jadwal')) {
            return redirect()->route('petani.paket')->with('error', 'Masa trial gratis 7 hari Anda telah berakhir. Silakan pilih paket langganan untuk melanjutkan.');
        }
        return app(PetaniController::class)->jadwal();
    })->name('petani.jadwal');

    Route::post('/petani/jadwal-tani', function (Request $request) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->storeJadwal($request);
    })->name('petani.jadwal.store');

    Route::put('/petani/jadwal-tani/{id}', function (Request $request, $id) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->updateJadwal($request, $id);
    })->name('petani.jadwal.update');

    Route::delete('/petani/jadwal-tani/{id}', function (Request $request, $id) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->destroyJadwal($request, $id);
    })->name('petani.jadwal.destroy');

    Route::get('/petani/jadwal-tani/{id}/panen', function ($id) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->inputPanen($id);
    })->name('petani.jadwal.panen');

    Route::post('/petani/jadwal-tani/{id}/panen', function (Request $request, $id) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->storePanen($request, $id);
    })->name('petani.jadwal.panen.store');

    Route::get('/petani/kontrol-iot', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        if (! Auth::user()->hasFeatureAccess('kontrol')) {
            return redirect()->route('petani.paket')->with('error', 'Fitur Kontrol IoT terkunci. Silakan upgrade ke paket Premium IoT.');
        }
        return app(PetaniController::class)->kontrol();
    })->name('petani.kontrol');

    Route::post('/petani/masalah-iot', function (Request $request) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->storeIotProblem($request);
    })->name('petani.iot-problem.store');

    Route::get('/petani/laporan', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        if (! Auth::user()->hasFeatureAccess('laporan')) {
            return redirect()->route('petani.paket')->with('error', 'Fitur Laporan terkunci. Silakan upgrade ke paket Premium Basic atau Premium IoT.');
        }
        return app(PetaniController::class)->laporan();
    })->name('petani.laporan');

    Route::post('/petani/laporan/{id}/terapkan', function ($id) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->tandaiDiterapkan($id);
    })->name('petani.rekomendasi.terapkan');

    Route::get('/petani/paket-langganan', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return view('petani.paket');
    })->name('petani.paket');

    Route::get('/petani/notifikasi', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->notifications();
    })->name('petani.notifikasi.index');

    Route::post('/petani/notifikasi/baca', function (Request $request) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->markNotificationRead($request);
    })->name('petani.notifikasi.read');

    Route::post('/petani/notifikasi/baca-semua', function (Request $request) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        return app(PetaniController::class)->markAllNotificationsRead($request);
    })->name('petani.notifikasi.read-all');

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
        return app(PenyuluhDashboardController::class)->petaniBinaan();
    })->name('penyuluh.binaan');

    Route::get('/penyuluh/riwayat-anjuran', function () {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->riwayatAnjuran();
    })->name('penyuluh.riwayat_anjuran');

    Route::post('/penyuluh/riwayat-anjuran', function (Request $request) {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->storeRekomendasi($request);
    })->name('rekomendasi.store');

    Route::put('/penyuluh/riwayat-anjuran/{id}', function (Request $request, $id) {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->updateRekomendasi($request, $id);
    })->name('rekomendasi.update');

    Route::delete('/penyuluh/riwayat-anjuran/{id}', function ($id) {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->destroyRekomendasi($id);
    })->name('rekomendasi.destroy');

    Route::get('/penyuluh/notifikasi', function () {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->notifications();
    })->name('penyuluh.notifikasi.index');

    Route::post('/penyuluh/notifikasi/baca', function (Request $request) {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->markNotificationRead($request);
    })->name('penyuluh.notifikasi.read');

    Route::post('/penyuluh/notifikasi/baca-semua', function (Request $request) {
        if (Auth::user()->role !== 'penyuluh') {
            abort(403, 'Akses ditolak. Halaman ini khusus Penyuluh.');
        }
        return app(PenyuluhDashboardController::class)->markAllNotificationsRead($request);
    })->name('penyuluh.notifikasi.read-all');

    // =========================================================
    // GRUP ROUTE KHUSUS ADMINISTRATOR
    // =========================================================
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/users', [AdminDashboardController::class, 'storeUser'])->name('admin.users.store');
    Route::patch('/admin/users/{user}/plan', [AdminDashboardController::class, 'updateUserPlan'])->name('admin.users.update-plan');
    Route::delete('/admin/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/admin/notifikasi', [AdminDashboardController::class, 'notifications'])->name('admin.notifikasi.index');
    Route::post('/admin/notifikasi/baca', [AdminDashboardController::class, 'markNotificationRead'])->name('admin.notifikasi.read');
    Route::post('/admin/notifikasi/baca-semua', [AdminDashboardController::class, 'markAllNotificationsRead'])->name('admin.notifikasi.read-all');

    Route::get('/admin/pengguna', function () {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
        return view('admin.pengguna');
    })->name('admin.pengguna');

    Route::get('/admin/hardware', function () {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
        return view('admin.hardware');
    })->name('admin.hardware');

    Route::get('/admin/log', [AdminDashboardController::class, 'log'])->name('admin.log');
    Route::patch('/admin/masalah-iot/{iotProblem}', [AdminDashboardController::class, 'updateIotProblem'])->name('admin.iot-problems.update');
    Route::delete('/admin/masalah-iot/{iotProblem}', [AdminDashboardController::class, 'destroyIotProblem'])->name('admin.iot-problems.destroy');

});