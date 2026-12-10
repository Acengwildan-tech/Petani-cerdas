<?php

namespace App\Http\Controllers;

use App\Models\Rekomendasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PetaniController extends Controller
{
    public function dashboard()
    {
        $rekomendasiList = $this->getRekomendasiForCurrentPetani();
        $latestRekomendasi = $rekomendasiList[0] ?? null;

        return view('petani.dashboard', compact('latestRekomendasi'));
    }

    public function laporan()
    {
        $rekomendasiList = $this->getRekomendasiForCurrentPetani();

        return view('petani.laporan', compact('rekomendasiList'));
    }

    public function tandaiDiterapkan($id)
    {
        $userName = Auth::user()->name ?? '';

        if (Schema::hasTable('rekomendasis')) {
            $rekomendasi = Rekomendasi::findOrFail($id);

            if (! $this->belongsToPetani($rekomendasi->target, $userName)) {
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
                    if (! $this->belongsToPetani($item['target'] ?? '', $userName)) {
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
        $userName = Auth::user()->name ?? '';
        $all = PenyuluhDashboardController::getRekomendasiList();

        return array_values(array_filter(
            $all,
            fn (array $item) => $this->belongsToPetani($item['target'] ?? '', $userName)
        ));
    }

    private function belongsToPetani(string $target, string $petaniName): bool
    {
        if ($petaniName === '') {
            return true;
        }

        return str_contains(strtolower($target), strtolower($petaniName));
    }
}
