<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesRoleNotifications;
use App\Models\JadwalTanam;
use App\Models\Lahan;
use App\Models\Rekomendasi;
use App\Models\User;
use App\Services\RoleNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PenyuluhDashboardController extends Controller
{
    use HandlesRoleNotifications;

    public function __construct(
        private readonly RoleNotificationService $notificationService
    ) {}

    public const KATEGORI_OPTIONS = [
        'Anjuran Dosis Pemupukan',
        'Saran Penanganan Hama & Pestisida',
        'Evaluasi Kelembapan & Penyiraman',
    ];

    public function index()
    {
        $lahanBinaan = $this->getLahanBinaan();
        $rekomendasiList = self::getRekomendasiList();

        return view('penyuluh.dashboard', compact('lahanBinaan', 'rekomendasiList'));
    }

    public function petaniBinaan()
    {
        $lahanBinaan = $this->getLahanBinaan();

        return view('penyuluh.petani-binaan', compact('lahanBinaan'));
    }

    public function riwayatAnjuran()
    {
        $lahanBinaan = $this->getLahanBinaan();
        $rekomendasiList = self::getRekomendasiList();
        $targetOptions = $this->getTargetOptions($lahanBinaan);
        $kategoriOptions = self::KATEGORI_OPTIONS;

        return view('penyuluh.riwayat_anjuran', compact(
            'lahanBinaan',
            'rekomendasiList',
            'targetOptions',
            'kategoriOptions'
        ));
    }

    public function storeRekomendasi(Request $request)
    {
        $validated = $this->validateRekomendasi($request);
        $lahanId = $validated['lahan_id'] ?? $this->resolveLahanId($validated['target']);

        if (Schema::hasTable('rekomendasis')) {
            Rekomendasi::create([
                'user_id' => auth()->id(),
                'lahan_id' => $lahanId,
                'target' => $validated['target'],
                'kategori' => $validated['kategori'],
                'pesan' => $validated['pesan'],
                'sudah_diterapkan' => false,
            ]);
        } else {
            $sessionList = self::ensureSessionRekomendasi();
            array_unshift($sessionList, [
                'id' => 'sess-'.uniqid(),
                'lahan_id' => $lahanId,
                'target' => $validated['target'],
                'waktu' => 'Baru saja',
                'tanggal' => now()->translatedFormat('d M Y'),
                'kategori' => $validated['kategori'],
                'pesan' => $validated['pesan'],
                'sudah_diterapkan' => false,
                'penyuluh_nama' => auth()->user()->name ?? 'Ir. Siti Aminah',
            ]);
            session()->put('penyuluh_rekomendasi', $sessionList);
        }

        return redirect()
            ->route('penyuluh.riwayat_anjuran')
            ->with('success', 'Catatan dan rekomendasi berhasil dikirim untuk '.$validated['target'].'.');
    }

    public function updateRekomendasi(Request $request, $id)
    {
        $validated = $this->validateRekomendasi($request);
        $lahanId = $validated['lahan_id'] ?? $this->resolveLahanId($validated['target']);

        if (Schema::hasTable('rekomendasis')) {
            $rekomendasi = Rekomendasi::where('user_id', auth()->id())->findOrFail($id);
            $rekomendasi->update([
                'lahan_id' => $lahanId ?? $rekomendasi->lahan_id,
                'target' => $validated['target'],
                'kategori' => $validated['kategori'],
                'pesan' => $validated['pesan'],
            ]);
        } else {
            $sessionList = self::ensureSessionRekomendasi();
            $found = false;

            foreach ($sessionList as &$item) {
                if ((string) $item['id'] === (string) $id) {
                    $item['lahan_id'] = $lahanId ?? ($item['lahan_id'] ?? null);
                    $item['target'] = $validated['target'];
                    $item['kategori'] = $validated['kategori'];
                    $item['pesan'] = $validated['pesan'];
                    $item['waktu'] = 'Diperbarui baru saja';
                    $found = true;
                    break;
                }
            }
            unset($item);

            if (! $found) {
                return redirect()
                    ->route('penyuluh.riwayat_anjuran')
                    ->with('error', 'Catatan penyuluh tidak ditemukan.');
            }

            session()->put('penyuluh_rekomendasi', $sessionList);
        }

        return redirect()
            ->route('penyuluh.riwayat_anjuran')
            ->with('success', 'Catatan dan rekomendasi untuk '.$validated['target'].' berhasil diperbarui.');
    }

    public function destroyRekomendasi($id)
    {
        if (Schema::hasTable('rekomendasis')) {
            $rekomendasi = Rekomendasi::where('user_id', auth()->id())->findOrFail($id);
            $rekomendasi->delete();
        } else {
            $sessionList = self::ensureSessionRekomendasi();
            $filtered = array_values(array_filter(
                $sessionList,
                fn (array $item) => (string) $item['id'] !== (string) $id
            ));

            if (count($filtered) === count($sessionList)) {
                return redirect()
                    ->route('penyuluh.riwayat_anjuran')
                    ->with('error', 'Catatan penyuluh tidak ditemukan.');
            }

            session()->put('penyuluh_rekomendasi', $filtered);
        }

        return redirect()
            ->route('penyuluh.riwayat_anjuran')
            ->with('success', 'Catatan anjuran berhasil dihapus.');
    }

    public function notifications()
    {
        return $this->handleNotificationsIndex($this->notificationService);
    }

    public function markNotificationRead(Request $request)
    {
        return $this->handleMarkNotificationRead($request, $this->notificationService);
    }

    public function markAllNotificationsRead(Request $request)
    {
        return $this->handleMarkAllNotificationsRead($request, $this->notificationService);
    }

    public static function getRekomendasiList(): array
    {
        if (Schema::hasTable('rekomendasis') && class_exists(Rekomendasi::class)) {
            return Rekomendasi::with('penyuluh')
                ->latest('created_at')
                ->latest('id')
                ->get()
                ->map(function (Rekomendasi $row) {
                    return [
                        'id' => (string) $row->id,
                        'lahan_id' => $row->lahan_id,
                        'target' => $row->target,
                        'waktu' => $row->created_at ? $row->created_at->diffForHumans() : 'Baru saja',
                        'tanggal' => $row->created_at ? $row->created_at->format('d M Y') : now()->format('d M Y'),
                        'kategori' => $row->kategori,
                        'pesan' => $row->pesan,
                        'sudah_diterapkan' => (bool) $row->sudah_diterapkan,
                        'penyuluh_nama' => $row->penyuluh->name ?? 'Ir. Siti Aminah',
                    ];
                })
                ->toArray();
        }

        return self::ensureSessionRekomendasi();
    }

    public static function ensureSessionRekomendasi(): array
    {
        if (! session()->has('penyuluh_rekomendasi')) {
            session()->put('penyuluh_rekomendasi', [
                [
                    'id' => '1',
                    'lahan_id' => '1',
                    'target' => 'Budi Santoso (Blok A - Cabai Merah)',
                    'waktu' => 'Hari ini, 08:30',
                    'tanggal' => '22 Mar 2026',
                    'kategori' => 'Anjuran Dosis Pemupukan',
                    'pesan' => 'Kelembapan tanah sempat turun ke 45%. Pastikan penyiraman otomatis mencapai 70% terlebih dahulu sebelum aplikasi pupuk NPK 16-16-16 dengan dosis 10 gram/tanaman pada jadwal 25 Maret.',
                    'sudah_diterapkan' => false,
                    'penyuluh_nama' => 'Ir. Siti Aminah',
                ],
                [
                    'id' => '2',
                    'lahan_id' => '2',
                    'target' => 'Budi Santoso (Blok B - Tomat)',
                    'waktu' => 'Kemarin',
                    'tanggal' => '19 Mar 2026',
                    'kategori' => 'Saran Penanganan Hama & Pestisida',
                    'pesan' => 'Tanaman sudah masuk fase berbuah. Lakukan penyemprotan pestisida organik melalui Jalur 2 (Manual) pada sore hari dan pastikan area lahan steril dari warga sebelum menekan saklar.',
                    'sudah_diterapkan' => true,
                    'penyuluh_nama' => 'Ir. Siti Aminah',
                ],
            ]);
        }

        return session()->get('penyuluh_rekomendasi', []);
    }

    private function validateRekomendasi(Request $request): array
    {
        return $request->validate([
            'lahan_id' => ['nullable', 'string', 'max:50'],
            'target' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'pesan' => ['required', 'string', 'max:2000'],
        ], [
            'target.required' => 'Petani dan lahan tujuan wajib dipilih.',
            'kategori.required' => 'Kategori anjuran wajib dipilih.',
            'pesan.required' => 'Isi catatan atau rekomendasi tidak boleh kosong.',
        ]);
    }

    private function resolveLahanId(string $target): ?string
    {
        foreach ($this->getLahanBinaan() as $lahan) {
            $label = $lahan['petani'].' ('.$lahan['blok'].' - '.$lahan['komoditas'].')';
            if ($label === $target) {
                return (string) $lahan['id'];
            }
        }

        return null;
    }

    private function getTargetOptions(array $lahanBinaan): array
    {
        $options = collect($lahanBinaan)
            ->map(fn (array $item) => $item['petani'].' ('.$item['blok'].' - '.$item['komoditas'].')')
            ->values();

        if (Schema::hasTable('users')) {
            $petaniNames = User::where('role', 'petani')->pluck('name');
            foreach ($petaniNames as $name) {
                $alreadyListed = $options->contains(
                    fn (string $opt) => str_starts_with(strtolower($opt), strtolower($name).' (')
                );
                if (! $alreadyListed) {
                    $options->push($name.' (Lahan Utama)');
                }
            }
        }

        return $options->unique()->values()->toArray();
    }

    private function getLahanBinaan(): array
    {
        if (Schema::hasTable('jadwal_tanams') && class_exists(JadwalTanam::class)) {
            $jadwalRows = JadwalTanam::with('user')
                ->where('status', '!=', 'dipanen')
                ->orderBy('tgl_panen', 'asc')
                ->get();

            if ($jadwalRows->isNotEmpty()) {
                return $jadwalRows->map(function ($jadwal, $idx) {
                    $isTomat = strtolower((string) $jadwal->komoditas) === 'tomat';
                    $tglPupukFormatted = $jadwal->tgl_pupuk
                        ? $jadwal->tgl_pupuk->format('d M Y').($jadwal->jenis_pupuk ? ' ('.$jadwal->jenis_pupuk.')' : '')
                        : ($jadwal->jenis_pupuk ?? '-');

                    return [
                        'id' => (string) $jadwal->id,
                        'petani' => $jadwal->user->name ?? 'Petani Binaan',
                        'blok' => $jadwal->blok,
                        'perangkat' => 'Arduino #'.str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                        'komoditas' => $jadwal->komoditas,
                        'warna_dot' => $isTomat ? 'bg-blue-500' : 'bg-emerald-500',
                        'tgl_tanam' => $jadwal->tgl_tanam ? $jadwal->tgl_tanam->format('d M Y') : '-',
                        'fase' => $jadwal->fase_label ?? 'Fase Vegetatif',
                        'badge_fase' => $isTomat ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700',
                        'kelembapan' => 65,
                        'jadwal_pupuk' => $tglPupukFormatted,
                        'pupuk_selesai' => false,
                        'estimasi_panen' => $jadwal->tgl_panen ? $jadwal->tgl_panen->format('d M Y') : '-',
                    ];
                })->toArray();
            }
        }

        // Jika tabel 'lahans' dan relasi 'user' sudah siap, ambil dari database
        if (Schema::hasTable('lahans') && class_exists(Lahan::class)) {
            $rows = Lahan::with('petani')->get();
            if ($rows->isNotEmpty()) {
                return $rows->map(function ($lahan) {
                    $kelembapan = (int) ($lahan->kelembapan ?? 0);
                    $isTomat = strtolower((string) $lahan->komoditas) === 'tomat';

                    return [
                        'id' => (string) $lahan->id,
                        'petani' => $lahan->petani->name ?? ($lahan->nama_petani ?? 'Petani Binaan'),
                        'blok' => $lahan->nama_blok ?? 'Blok A',
                        'perangkat' => $lahan->perangkat_id ?? 'Arduino #01',
                        'komoditas' => $lahan->komoditas ?? 'Cabai Merah',
                        'warna_dot' => $isTomat ? 'bg-blue-500' : 'bg-emerald-500',
                        'tgl_tanam' => $lahan->tgl_tanam ?? '-',
                        'fase' => $lahan->fase_pertumbuhan ?? 'Fase Vegetatif',
                        'badge_fase' => $isTomat ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700',
                        'kelembapan' => $kelembapan,
                        'jadwal_pupuk' => $lahan->jadwal_pemupukan ?? '-',
                        'pupuk_selesai' => (bool) ($lahan->pupuk_selesai ?? false),
                        'estimasi_panen' => $lahan->estimasi_panen ?? '-',
                    ];
                })->toArray();
            }
        }

        // Data awal (dummy) sesuai contoh lahan & komoditas di proposal
        return [
            [
                'id' => '1',
                'petani' => 'Budi Santoso',
                'blok' => 'Blok A',
                'perangkat' => 'Arduino #01',
                'komoditas' => 'Cabai Merah',
                'warna_dot' => 'bg-emerald-500',
                'tgl_tanam' => '10 Mar 2026',
                'fase' => 'Fase Vegetatif (12 Hari)',
                'badge_fase' => 'bg-emerald-50 text-emerald-700',
                'kelembapan' => 45,
                'jadwal_pupuk' => '25 Mar 2026 (NPK)',
                'pupuk_selesai' => false,
                'estimasi_panen' => '10 Jun 2026',
            ],
            [
                'id' => '2',
                'petani' => 'Budi Santoso',
                'blok' => 'Blok B',
                'perangkat' => 'Arduino #02',
                'komoditas' => 'Tomat',
                'warna_dot' => 'bg-blue-500',
                'tgl_tanam' => '01 Feb 2026',
                'fase' => 'Fase Generatif / Buah',
                'badge_fase' => 'bg-blue-50 text-blue-700',
                'kelembapan' => 74,
                'jadwal_pupuk' => 'Selesai (15 Mar)',
                'pupuk_selesai' => true,
                'estimasi_panen' => '20 Apr 2026',
            ],
            [
                'id' => '3',
                'petani' => 'Dedi Supriadi',
                'blok' => 'Blok C',
                'perangkat' => 'Arduino #03',
                'komoditas' => 'Cabai Rawit',
                'warna_dot' => 'bg-emerald-500',
                'tgl_tanam' => '20 Feb 2026',
                'fase' => 'Fase Vegetatif (30 Hari)',
                'badge_fase' => 'bg-emerald-50 text-emerald-700',
                'kelembapan' => 78,
                'jadwal_pupuk' => '27 Mar 2026 (KCL)',
                'pupuk_selesai' => false,
                'estimasi_panen' => '25 Mei 2026',
            ],
        ];
    }
}
