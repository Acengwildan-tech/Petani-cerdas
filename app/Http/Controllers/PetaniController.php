<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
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