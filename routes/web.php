<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenyuluhDashboardController;
use App\Http\Controllers\PetaniController;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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

    // --- ENDPOINT LIVE MONITORING & KONTROL SAKELAR IOT ---
    Route::get('/petani/iot/status', function () {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }

        $id = 'IOT-KWL-001';
        $lastTs = Cache::get("iot_last_seen_ts_{$id}");
        $lastStr = Cache::get("iot_last_seen_str_{$id}");
        $isOnline = $lastTs && (now()->timestamp - $lastTs) <= 15;

        return response()->json([
            'online' => $isOnline,
            'last_seen' => $lastStr ? "Update pukul {$lastStr}" : 'Menunggu data Arduino...',
            'moisture' => (int) Cache::get("iot_moisture_{$id}", 0),
            'raw_value' => (int) Cache::get("iot_raw_{$id}", 0),
            'mode_auto' => (int) Cache::get("iot_mode_auto_{$id}", 1),
            'relay_air' => (int) Cache::get("iot_relay1_{$id}", 0),
            'relay_pestisida' => (int) Cache::get("iot_relay2_{$id}", 0),
        ]);
    })->name('petani.iot.status');

    Route::post('/petani/iot/control', function (Request $request) {
        if (Auth::user()->role !== 'petani') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petani.');
        }
        if (! Auth::user()->hasFeatureAccess('kontrol')) {
            return response()->json(['message' => 'Fitur Kontrol IoT terkunci. Silakan upgrade paket Anda.'], 403);
        }

        $id = 'IOT-KWL-001';

        if ($request->has('mode_auto')) {
            Cache::put("iot_mode_auto_{$id}", (int) $request->mode_auto, now()->addMinutes(10));
        }
        if ($request->has('relay_air')) {
            Cache::put("iot_mode_auto_{$id}", 0, now()->addMinutes(10));
            Cache::put("iot_relay1_{$id}", (int) $request->relay_air, now()->addMinutes(10));
        }
        if ($request->has('relay_pestisida')) {
            Cache::put("iot_relay2_{$id}", (int) $request->relay_pestisida, now()->addMinutes(10));
        }

        return response()->json(['status' => 'updated']);
    })->name('petani.iot.control');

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
        if (Auth::user()->isTrialExpired()) {
            return redirect()->route('petani.paket')->with('error', 'Masa trial gratis 7 hari Anda telah berakhir. Silakan pilih paket langganan untuk melanjutkan.');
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
    Route::post('/admin/pemeliharaan/cadangan', [AdminDashboardController::class, 'backupDatabase'])->name('admin.maintenance.backup');
    Route::post('/admin/pemeliharaan/bersihkan-log', [AdminDashboardController::class, 'cleanOldLogs'])->name('admin.maintenance.logs.clean');
    Route::post('/admin/pemeliharaan/bersihkan-cache', [AdminDashboardController::class, 'clearSystemCache'])->name('admin.maintenance.cache.clear');
    Route::patch('/admin/masalah-iot/{iotProblem}', [AdminDashboardController::class, 'updateIotProblem'])->name('admin.iot-problems.update');
    Route::delete('/admin/masalah-iot/{iotProblem}', [AdminDashboardController::class, 'destroyIotProblem'])->name('admin.iot-problems.destroy');

});
