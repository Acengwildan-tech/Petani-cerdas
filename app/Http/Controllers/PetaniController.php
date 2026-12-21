<?php

namespace App\Http\Controllers;

use App\Models\IotDevice;
use App\Models\IotProblem;
use App\Models\JadwalTanam;
use App\Models\Panen;
use App\Models\Rekomendasi;
use App\Services\PetaniNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PetaniController extends Controller
{
    public function __construct(
        private readonly PetaniNotificationService $notificationService
    ) {
    }
    public function dashboard()
    {
        $rekomendasiList = $this->getRekomendasiForCurrentPetani();
        $latestRekomendasi = $rekomendasiList[0] ?? null;

        $nearestJadwal = null;
        if (Schema::hasTable('jadwal_tanams')) {
            $nearestJadwal = JadwalTanam::where('user_id', Auth::id())
                ->where('status', '!=', 'dipanen')
                ->orderBy('tgl_panen', 'asc')
                ->first();
        }

        $myIotProblems = $this->getMyIotProblems();

        return view('petani.dashboard', compact('latestRekomendasi', 'nearestJadwal', 'myIotProblems'));
    }

    public function kontrol()
    {
        $myIotProblems = $this->getMyIotProblems();
        $iotDevice = Schema::hasTable('iot_devices')
            ? IotDevice::where('user_id', Auth::id())->first()
            : null;

        return view('petani.kontrol', compact('myIotProblems', 'iotDevice'));
    }

    public function claimDevice(Request $request)
    {
        $validated = $request->validate([
            'device_id' => ['required', 'string', 'max:64'],
        ], [
            'device_id.required' => 'ID Perangkat wajib diisi.',
        ]);

        $deviceId = strtoupper(trim($validated['device_id']));
        $device = IotDevice::where('device_id', $deviceId)->first();

        if (! $device) {
            return back()
                ->with('error', 'Perangkat dengan ID "' . $deviceId . '" tidak ditemukan.')
                ->withInput();
        }

        if ($device->isExpired()) {
            return back()
                ->with('error', 'Masa aktif paket Premium IoT Anda telah berakhir, kode perangkat tidak berlaku.')
                ->withInput();
        }

        if ($device->user_id !== null && (int) $device->user_id !== (int) Auth::id()) {
            return back()
                ->with('error', 'Perangkat ini sudah terhubung dengan akun pengguna lain.')
                ->withInput();
        }

        $alreadyHasOtherDevice = IotDevice::where('user_id', Auth::id())
            ->where('id', '!=', $device->id)
            ->exists();

        if ($alreadyHasOtherDevice) {
            return back()
                ->with('error', 'Akun Anda sudah terhubung dengan perangkat lain. Lepaskan tautan perangkat lama terlebih dahulu.');
        }

        $device->update(['user_id' => Auth::id()]);

        return redirect()
            ->route('petani.kontrol')
            ->with('success', 'Perangkat ' . $device->device_id . ' berhasil ditautkan ke akun Anda.');
    }

    public function unbindDevice()
    {
        IotDevice::where('user_id', Auth::id())->update(['user_id' => null]);

        return redirect()
            ->route('petani.kontrol')
            ->with('success', 'Tautan perangkat IoT berhasil dilepaskan.');
    }

    public function storeIotProblem(Request $request)
    {
        $validated = $request->validate([
            'perangkat' => ['nullable', 'string', 'max:100'],
            'lokasi_lahan' => ['nullable', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:100'],
            'pesan' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'kategori.required' => 'Kategori masalah IoT wajib dipilih.',
            'pesan.required' => 'Deskripsi masalah IoT wajib diisi.',
            'pesan.min' => 'Deskripsi masalah IoT minimal 5 karakter.',
        ]);

        $problem = IotProblem::create([
            'user_id' => Auth::id(),
            'perangkat' => $validated['perangkat'] ?: 'Arduino Uno + ESP8266',
            'lokasi_lahan' => $validated['lokasi_lahan'] ?: 'Blok A (Cabai Merah)',
            'kategori' => $validated['kategori'],
            'pesan' => trim($validated['pesan']),
            'status' => 'Menunggu',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Laporan masalah IoT berhasil dikirim ke Admin.',
                'problem' => $problem,
            ], 201);
        }

        return back()->with('success', 'Laporan masalah IoT berhasil dikirim ke Admin.');
    }

    private function getMyIotProblems()
    {
        if (! Schema::hasTable('iot_problems')) {
            return collect();
        }

        return IotProblem::where('user_id', Auth::id())
            ->latest('created_at')
            ->take(5)
            ->get();
    }

    public function jadwal()
    {
        $user = Auth::user();
        $jadwalList = JadwalTanam::where('user_id', $user->id)
            ->where('status', '!=', 'dipanen')
            ->orderBy('tgl_panen', 'asc')
            ->get();

        foreach ($jadwalList as $jadwal) {
            if ($jadwal->isSiapPanen()) {
                $jadwal->status = 'siap_panen';
                $jadwal->save();
            }
        }

        $jadwalList = JadwalTanam::where('user_id', $user->id)
            ->where('status', '!=', 'dipanen')
            ->orderBy('tgl_tanam', 'desc')
            ->get();

        $komoditasConfig = config('komoditas.komoditas');

        return view('petani.jadwal', compact('jadwalList', 'komoditasConfig'));
    }

    public function storeJadwal(Request $request)
    {
        $user = Auth::user();

        if (! $user->hasFeatureAccess('jadwal')) {
            $message = 'Masa trial gratis 7 hari Anda telah berakhir. Silakan pilih paket langganan untuk melanjutkan.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $message], 403)
                : redirect()->route('petani.paket')->with('error', $message);
        }

        if ($user->role === 'petani' && $user->plan === 'free') {
            $activeCount = JadwalTanam::where('user_id', $user->id)
                ->where('status', '!=', 'dipanen')
                ->count();

            if ($activeCount >= 2) {
                $message = 'Paket Gratis maksimal mendukung 2 jadwal tanam aktif. Hapus jadwal lama atau upgrade paket.';
                return $request->expectsJson()
                    ? response()->json(['ok' => false, 'message' => $message], 422)
                    : redirect()->route('petani.jadwal')->with('error', $message);
            }
        }

        $validated = $this->validateJadwalRequest($request);
        $validated['user_id'] = $user->id;
        $validated['status'] = \Carbon\Carbon::parse($validated['tgl_panen'])->startOfDay()->lte(now()->startOfDay())
            ? 'siap_panen'
            : 'aktif';

        $jadwal = JadwalTanam::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Jadwal tanam berhasil ditambahkan.',
                'jadwal' => $jadwal,
            ], 201);
        }

        return redirect()->route('petani.jadwal')->with('success', 'Jadwal tanam berhasil ditambahkan.');
    }

    public function updateJadwal(Request $request, $id)
    {
        $user = Auth::user();

        if (! $user->hasFeatureAccess('jadwal')) {
            $message = 'Masa trial gratis 7 hari Anda telah berakhir. Silakan pilih paket langganan untuk melanjutkan.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $message], 403)
                : redirect()->route('petani.paket')->with('error', $message);
        }

        $jadwal = JadwalTanam::where('user_id', $user->id)->findOrFail($id);
        $validated = $this->validateJadwalRequest($request);

        if ($jadwal->status !== 'dipanen') {
            $validated['status'] = \Carbon\Carbon::parse($validated['tgl_panen'])->startOfDay()->lte(now()->startOfDay())
                ? 'siap_panen'
                : 'aktif';
        }

        $jadwal->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Jadwal tanam berhasil diperbarui.',
                'jadwal' => $jadwal->fresh(),
            ]);
        }

        return redirect()->route('petani.jadwal')->with('success', 'Jadwal tanam berhasil diperbarui.');
    }

    public function destroyJadwal(Request $request, $id)
    {
        $user = Auth::user();

        if (! $user->hasFeatureAccess('jadwal')) {
            $message = 'Masa trial gratis 7 hari Anda telah berakhir. Silakan pilih paket langganan untuk melanjutkan.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $message], 403)
                : redirect()->route('petani.paket')->with('error', $message);
        }

        $jadwal = JadwalTanam::where('user_id', $user->id)->findOrFail($id);
        $jadwal->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Jadwal tanam berhasil dihapus.',
            ]);
        }

        return redirect()->route('petani.jadwal')->with('success', 'Jadwal tanam berhasil dihapus.');
    }

    private function validateJadwalRequest(Request $request): array
    {
        $validated = $request->validate([
            'komoditas' => 'required|string|max:255',
            'blok' => 'required|string|max:255',
            'tgl_tanam' => 'required|date',
            'tgl_pupuk' => 'required|date',
            'jenis_pupuk' => 'required|string|max:255',
            'tgl_panen' => 'required|date|after_or_equal:tgl_tanam',
            'fase_label' => 'required|string|max:255',
            'pemupukan_detail' => 'nullable',
            'penyemprotan_detail' => 'nullable',
            'fase_detail' => 'nullable',
        ]);

        foreach (['pemupukan_detail', 'penyemprotan_detail', 'fase_detail'] as $field) {
            $raw = $validated[$field] ?? null;
            if (is_string($raw)) {
                $decoded = $raw !== '' ? json_decode($raw, true) : null;
                $validated[$field] = is_array($decoded) ? $decoded : null;
            } elseif (! is_array($raw)) {
                $validated[$field] = null;
            }
        }

        return $validated;
    }

    public function inputPanen($id)
    {
        $user = Auth::user();
        $jadwal = JadwalTanam::where('user_id', $user->id)->findOrFail($id);

        if (!$jadwal->isSiapPanen() && !$jadwal->isDipanen()) {
            return redirect()->route('petani.jadwal')->with('error', 'Belum waktunya panen untuk jadwal ini.');
        }

        if ($jadwal->panen) {
            return redirect()->route('petani.jadwal')->with('error', 'Data panen sudah diinput untuk jadwal ini.');
        }

        return view('petani.input_panen', compact('jadwal'));
    }

    public function storePanen(Request $request, $id)
    {
        $user = Auth::user();
        $jadwal = JadwalTanam::where('user_id', $user->id)->findOrFail($id);

        if (!$jadwal->isSiapPanen() && !$jadwal->isDipanen()) {
            return redirect()->route('petani.jadwal')->with('error', 'Belum waktunya panen untuk jadwal ini.');
        }

        if ($jadwal->panen) {
            return redirect()->route('petani.jadwal')->with('error', 'Data panen sudah diinput untuk jadwal ini.');
        }

        $validated = $request->validate([
            'hasil_kg' => 'required|numeric|min:0|max:999999.99',
            'kualitas' => 'nullable|string|max:50',
            'catatan' => 'nullable|string',
        ]);

        $validated['user_id'] = $user->id;
        $validated['jadwal_tanam_id'] = $jadwal->id;
        $validated['komoditas'] = $jadwal->komoditas;
        $validated['blok'] = $jadwal->blok;
        $validated['tgl_tanam'] = $jadwal->tgl_tanam;
        $validated['tgl_panen'] = now()->toDateString();

        Panen::create($validated);

        $jadwal->status = 'dipanen';
        $jadwal->save();

        $redirectRoute = $user->hasFeatureAccess('laporan') ? 'petani.laporan' : 'petani.jadwal';

        return redirect()->route($redirectRoute)->with('success', 'Data panen berhasil disimpan dan pindah ke riwayat panen.');
    }

    public function laporan()
    {
        $user = Auth::user();
        $rekomendasiList = $this->getRekomendasiForCurrentPetani();
        $panenList = Panen::where('user_id', $user->id)
            ->orderBy('tgl_panen', 'desc')
            ->get();

        return view('petani.laporan', compact('rekomendasiList', 'panenList'));
    }

    public function tandaiDiterapkan($id)
    {
        $user = Auth::user();
        $userName = trim((string) ($user->name ?? ''));
        $ownedLahanIds = $this->notificationService->getOwnedLahanIds($user?->id);

        if (Schema::hasTable('rekomendasis')) {
            $rekomendasi = Rekomendasi::findOrFail($id);

            if (! $this->notificationService->belongsToPetani(
                (string) $rekomendasi->target,
                $userName,
                (string) ($rekomendasi->lahan_id ?? ''),
                $ownedLahanIds
            )) {
                abort(403, 'Anda tidak memiliki akses untuk catatan ini.');
            }

            $rekomendasi->update([
                'sudah_diterapkan' => true,
                'diterapkan_at' => now(),
            ]);
        } else {
            $sessionList = PenyuluhDashboardController::ensureSessionRekomendasi();
            $updated = false;

            foreach ($sessionList as &$item) {
                if ((string) $item['id'] === (string) $id) {
                    if (! $this->notificationService->belongsToPetani(
                        (string) ($item['target'] ?? ''),
                        $userName,
                        (string) ($item['lahan_id'] ?? ''),
                        $ownedLahanIds
                    )) {
                        abort(403, 'Anda tidak memiliki akses untuk catatan ini.');
                    }

                    $item['sudah_diterapkan'] = true;
                    $updated = true;
                    break;
                }
            }
            unset($item);

            if (! $updated) {
                return redirect()
                    ->route('petani.laporan')
                    ->with('error', 'Catatan penyuluh tidak ditemukan.');
            }

            session()->put('penyuluh_rekomendasi', $sessionList);
        }

        return redirect()
            ->route('petani.laporan')
            ->with('success', 'Catatan penyuluh ditandai sudah diterapkan.');
    }

    public function notifications()
    {
        return response()->json(
            $this->notificationService->getNotificationsFor(Auth::user())
        );
    }

    public function markNotificationRead(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:120'],
        ]);

        $user = Auth::user();
        $this->notificationService->markAsRead($user, $validated['key']);
        $data = $this->notificationService->getNotificationsFor($user);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => $data['unread_count'],
            ]);
        }

        return back();
    }

    public function markAllNotificationsRead(Request $request)
    {
        $user = Auth::user();
        $this->notificationService->markAllAsRead($user);
        $data = $this->notificationService->getNotificationsFor($user);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => $data['unread_count'],
            ]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    private function getRekomendasiForCurrentPetani(): array
    {
        return $this->notificationService->getRekomendasiForPetani(Auth::user());
    }
}