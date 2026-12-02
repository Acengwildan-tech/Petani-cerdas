<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PenyuluhDashboardController extends Controller
{
    public function index()
    {
        $lahanBinaan = $this->getLahanBinaan();
        $rekomendasiList = $this->getRekomendasiList();

        return view('penyuluh.dashboard', compact('lahanBinaan', 'rekomendasiList'));
    }

    public function storeRekomendasi(Request $request)
    {
        $validated = $request->validate([
            'lahan_id' => ['nullable', 'string', 'max:50'],
            'target'   => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'pesan'    => ['required', 'string', 'max:2000'],
        ]);

        // Jika tabel 'rekomendasis' sudah ada di database, simpan ke sana
        if (Schema::hasTable('rekomendasis')) {
            \App\Models\Rekomendasi::create([
                'user_id'  => auth()->id(),
                'lahan_id' => $validated['lahan_id'] ?? null,
                'target'   => $validated['target'],
                'kategori' => $validated['kategori'],
                'pesan'    => $validated['pesan'],
            ]);
        } else {
            // Sementara sebelum tabel dibuat, simpan ke session agar tetap muncul setelah redirect
            $sessionList = session()->get('penyuluh_rekomendasi', []);
            array_unshift($sessionList, [
                'target'   => $validated['target'],
                'waktu'    => 'Baru saja',
                'kategori' => $validated['kategori'],
                'pesan'    => $validated['pesan'],
            ]);
            session()->put('penyuluh_rekomendasi', $sessionList);
        }

        return redirect()
            ->route('penyuluh.dashboard')
            ->with('success', 'Catatan dan rekomendasi berhasil dikirim untuk ' . $validated['target'] . '.');
    }

    private function getLahanBinaan(): array
    {
        // Jika tabel 'lahans' dan relasi 'user' sudah siap, ambil dari database
        if (Schema::hasTable('lahans') && class_exists(\App\Models\Lahan::class)) {
            $rows = \App\Models\Lahan::with('petani')->get();
            if ($rows->isNotEmpty()) {
                return $rows->map(function ($lahan) {
                    $kelembapan = (int) ($lahan->kelembapan ?? 0);
                    $isTomat = strtolower((string) $lahan->komoditas) === 'tomat';

                    return [
                        'id'             => (string) $lahan->id,
                        'petani'         => $lahan->petani->name ?? ($lahan->nama_petani ?? 'Petani Binaan'),
                        'blok'           => $lahan->nama_blok ?? 'Blok A',
                        'perangkat'      => $lahan->perangkat_id ?? 'Arduino #01',
                        'komoditas'      => $lahan->komoditas ?? 'Cabai Merah',
                        'warna_dot'      => $isTomat ? 'bg-blue-500' : 'bg-emerald-500',
                        'tgl_tanam'      => $lahan->tgl_tanam ?? '-',
                        'fase'           => $lahan->fase_pertumbuhan ?? 'Fase Vegetatif',
                        'badge_fase'     => $isTomat ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700',
                        'kelembapan'     => $kelembapan,
                        'jadwal_pupuk'   => $lahan->jadwal_pemupukan ?? '-',
                        'pupuk_selesai'  => (bool) ($lahan->pupuk_selesai ?? false),
                        'estimasi_panen' => $lahan->estimasi_panen ?? '-',
                    ];
                })->toArray();
            }
        }

        // Data awal (dummy) sesuai contoh lahan & komoditas di proposal
        return [
            [
                'id'             => '1',
                'petani'         => 'Budi Santoso',
                'blok'           => 'Blok A',
                'perangkat'      => 'Arduino #01',
                'komoditas'      => 'Cabai Merah',
                'warna_dot'      => 'bg-emerald-500',
                'tgl_tanam'      => '10 Mar 2026',
                'fase'           => 'Fase Vegetatif (12 Hari)',
                'badge_fase'     => 'bg-emerald-50 text-emerald-700',
                'kelembapan'     => 45,
                'jadwal_pupuk'   => '25 Mar 2026 (NPK)',
                'pupuk_selesai'  => false,
                'estimasi_panen' => '10 Jun 2026',
            ],
            [
                'id'             => '2',
                'petani'         => 'Budi Santoso',
                'blok'           => 'Blok B',
                'perangkat'      => 'Arduino #02',
                'komoditas'      => 'Tomat',
                'warna_dot'      => 'bg-blue-500',
                'tgl_tanam'      => '01 Feb 2026',
                'fase'           => 'Fase Generatif / Buah',
                'badge_fase'     => 'bg-blue-50 text-blue-700',
                'kelembapan'     => 74,
                'jadwal_pupuk'   => 'Selesai (15 Mar)',
                'pupuk_selesai'  => true,
                'estimasi_panen' => '20 Apr 2026',
            ],
            [
                'id'             => '3',
                'petani'         => 'Dedi Supriadi',
                'blok'           => 'Blok C',
                'perangkat'      => 'Arduino #03',
                'komoditas'      => 'Cabai Rawit',
                'warna_dot'      => 'bg-emerald-500',
                'tgl_tanam'      => '20 Feb 2026',
                'fase'           => 'Fase Vegetatif (30 Hari)',
                'badge_fase'     => 'bg-emerald-50 text-emerald-700',
                'kelembapan'     => 78,
                'jadwal_pupuk'   => '27 Mar 2026 (KCL)',
                'pupuk_selesai'  => false,
                'estimasi_panen' => '25 Mei 2026',
            ],
        ];
    }

    private function getRekomendasiList(): array
    {
        if (Schema::hasTable('rekomendasis') && class_exists(\App\Models\Rekomendasi::class)) {
            $items = \App\Models\Rekomendasi::latest()->get();
            if ($items->isNotEmpty()) {
                return $items->map(function ($row) {
                    return [
                        'target'   => $row->target,
                        'waktu'    => $row->created_at ? $row->created_at->diffForHumans() : 'Baru saja',
                        'kategori' => $row->kategori,
                        'pesan'    => $row->pesan,
                    ];
                })->toArray();
            }
        }

        $defaultList = [
            [
                'target'   => 'Budi Santoso (Blok A - Cabai Merah)',
                'waktu'    => 'Hari ini, 08:30',
                'kategori' => 'Anjuran Dosis Pemupukan NPK Susulan',
                'pesan'    => 'Kelembapan tanah sempat turun ke 45%. Pastikan penyiraman otomatis mencapai 70% terlebih dahulu sebelum aplikasi pupuk NPK 16-16-16 dengan dosis 10 gram/tanaman pada jadwal 25 Maret.',
            ],
            [
                'target'   => 'Budi Santoso (Blok B - Tomat)',
                'waktu'    => 'Kemarin',
                'kategori' => 'Saran Pencegahan Hama Fase Generatif',
                'pesan'    => 'Tanaman sudah masuk fase berbuah. Lakukan penyemprotan pestisida organik melalui Jalur 2 (Manual) pada sore hari dan pastikan area lahan steril dari warga sebelum menekan saklar.',
            ],
        ];

        $sessionList = session()->get('penyuluh_rekomendasi', []);

        return array_merge($sessionList, $defaultList);
    }
}