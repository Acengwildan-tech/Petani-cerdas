<?php

namespace App\Http\Controllers;

use App\Models\JadwalTanam;
use App\Models\Lahan;
use App\Models\Panen;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PetaniController extends Controller
{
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

        return view('petani.dashboard', compact('latestRekomendasi', 'nearestJadwal'));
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

        $validated = $request->validate([
            'komoditas' => 'required|string|max:255',
            'blok' => 'required|string|max:255',
            'tgl_tanam' => 'required|date',
            'tgl_pupuk' => 'required|date',
            'jenis_pupuk' => 'required|string|max:255',
            'tgl_panen' => 'required|date|after_or_equal:tgl_tanam',
            'fase_label' => 'required|string|max:255',
            'pemupukan_detail' => 'nullable|json',
            'penyemprotan_detail' => 'nullable|json',
            'fase_detail' => 'nullable|json',
        ]);

        $validated['user_id'] = $user->id;
        $validated['status'] = 'aktif';

        JadwalTanam::create($validated);

        return redirect()->route('petani.jadwal')->with('success', 'Jadwal tanam berhasil ditambahkan.');
    }

    public function updateJadwal(Request $request, $id)
    {
        $user = Auth::user();
        $jadwal = JadwalTanam::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'komoditas' => 'required|string|max:255',
            'blok' => 'required|string|max:255',
            'tgl_tanam' => 'required|date',
            'tgl_pupuk' => 'required|date',
            'jenis_pupuk' => 'required|string|max:255',
            'tgl_panen' => 'required|date|after_or_equal:tgl_tanam',
            'fase_label' => 'required|string|max:255',
            'pemupukan_detail' => 'nullable|json',
            'penyemprotan_detail' => 'nullable|json',
            'fase_detail' => 'nullable|json',
        ]);

        $jadwal->update($validated);

        return redirect()->route('petani.jadwal')->with('success', 'Jadwal tanam berhasil diperbarui.');
    }

    public function destroyJadwal($id)
    {
        $user = Auth::user();
        $jadwal = JadwalTanam::where('user_id', $user->id)->findOrFail($id);
        $jadwal->delete();

        return redirect()->route('petani.jadwal')->with('success', 'Jadwal tanam berhasil dihapus.');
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
        $ownedLahanIds = $this->getOwnedLahanIds($user?->id);

        if (Schema::hasTable('rekomendasis')) {
            $rekomendasi = Rekomendasi::findOrFail($id);

            if (! $this->belongsToPetani(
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
                    if (! $this->belongsToPetani(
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

    private function getRekomendasiForCurrentPetani(): array
    {
        $user = Auth::user();
        $userName = trim((string) ($user->name ?? ''));
        $ownedLahanIds = $this->getOwnedLahanIds($user?->id);
        $all = PenyuluhDashboardController::getRekomendasiList();

        return array_values(array_filter(
            $all,
            fn (array $item) => $this->belongsToPetani(
                (string) ($item['target'] ?? ''),
                $userName,
                (string) ($item['lahan_id'] ?? ''),
                $ownedLahanIds
            )
        ));
    }

    private function getOwnedLahanIds(?int $userId): array
    {
        if (! $userId || ! Schema::hasTable('lahans') || ! class_exists(Lahan::class)) {
            return [];
        }

        return Lahan::where('user_id', $userId)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();
    }

    private function belongsToPetani(
        string $target,
        string $petaniName,
        string $lahanId = '',
        array $ownedLahanIds = []
    ): bool {
        if ($petaniName === '') {
            return true;
        }

        if ($lahanId !== '' && in_array($lahanId, $ownedLahanIds, true)) {
            return true;
        }

        $targetLower = strtolower($target);
        $nameLower = strtolower($petaniName);

        if (str_contains($targetLower, $nameLower)) {
            return true;
        }

        $firstName = explode(' ', $nameLower)[0] ?? '';

        return strlen($firstName) >= 3 && str_contains($targetLower, $firstName);
    }
}