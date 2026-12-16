<?php

namespace App\Services;

use App\Http\Controllers\PenyuluhDashboardController;
use App\Models\IotProblem;
use App\Models\JadwalTanam;
use App\Models\Lahan;
use App\Models\Panen;
use App\Models\PetaniNotificationRead;
use App\Models\Rekomendasi;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class RoleNotificationService
{
    public function getNotificationsFor(User $user): array
    {
        return match ($user->role) {
            'penyuluh' => $this->getPenyuluhNotifications($user),
            'admin' => $this->getAdminNotifications($user),
            default => $this->getPetaniNotifications($user),
        };
    }

    public function getPetaniNotifications(User $user): array
    {
        $readKeys = $this->getReadKeys($user);
        $items = [];

        $rekomendasiList = $this->getRekomendasiForPetani($user);
        foreach (array_slice($rekomendasiList, 0, 6) as $rek) {
            $key = 'rek_' . ($rek['id'] ?? md5(($rek['target'] ?? '') . ($rek['pesan'] ?? '')));
            $sudahDiterapkan = (bool) ($rek['sudah_diterapkan'] ?? false);
            $isRead = $sudahDiterapkan || in_array($key, $readKeys, true);

            $url = $user->hasFeatureAccess('laporan')
                ? route('petani.laporan') . '#daftarRekomendasi'
                : route('petani.dashboard');

            $items[] = [
                'key' => $key,
                'type' => 'rekomendasi',
                'badge' => $sudahDiterapkan ? 'Anjuran Diterapkan' : 'Anjuran Penyuluh',
                'title' => $rek['kategori'] ?? 'Rekomendasi Penyuluh',
                'message' => Str::limit((string) ($rek['pesan'] ?? ''), 105) . ' (' . ($rek['target'] ?? 'Lahan Anda') . ')',
                'time' => $rek['waktu'] ?? 'Baru saja',
                'url' => $url,
                'is_read' => $isRead,
                'priority' => $sudahDiterapkan ? 4 : 1,
            ];
        }

        if (Schema::hasTable('jadwal_tanams')) {
            $today = now()->startOfDay();
            $upcomingLimit = now()->addDays(7)->endOfDay();

            $jadwals = JadwalTanam::where('user_id', $user->id)
                ->where('status', '!=', 'dipanen')
                ->orderBy('tgl_panen', 'asc')
                ->get();

            foreach ($jadwals as $jadwal) {
                $komoditasNama = $this->formatKomoditasName((string) $jadwal->komoditas);

                if ($jadwal->status === 'siap_panen' || $jadwal->isSiapPanen()) {
                    $key = 'panen_' . $jadwal->id . '_' . ($jadwal->tgl_panen?->format('Ymd') ?? 'now');
                    $items[] = [
                        'key' => $key,
                        'type' => 'panen',
                        'badge' => 'Siap Panen',
                        'title' => 'Tanaman Siap Panen: ' . $komoditasNama,
                        'message' => 'Lahan ' . $jadwal->blok . ' mencapai estimasi panen (' . ($jadwal->tgl_panen?->format('d M Y') ?? '-') . '). Catat hasil panen sekarang.',
                        'time' => $jadwal->tgl_panen?->format('d M Y') ?? 'Hari ini',
                        'url' => $user->hasFeatureAccess('jadwal')
                            ? route('petani.jadwal.panen', $jadwal->id)
                            : route('petani.paket'),
                        'is_read' => in_array($key, $readKeys, true),
                        'priority' => 1,
                    ];
                }

                if ($jadwal->status === 'aktif' && $jadwal->tgl_pupuk && $jadwal->tgl_pupuk->between($today, $upcomingLimit)) {
                    $diffDays = (int) $today->diffInDays($jadwal->tgl_pupuk->copy()->startOfDay(), false);
                    $whenLabel = $this->formatRelativeDaysLabel($diffDays);

                    $key = 'pupuk_' . $jadwal->id . '_' . $jadwal->tgl_pupuk->format('Ymd');
                    $items[] = [
                        'key' => $key,
                        'type' => 'pupuk',
                        'badge' => 'Jadwal Pemupukan',
                        'title' => 'Pemupukan ' . $whenLabel . ': ' . $komoditasNama,
                        'message' => 'Lahan ' . $jadwal->blok . ' dijadwalkan pemupukan ' . $jadwal->jenis_pupuk . ' pada ' . $jadwal->tgl_pupuk->format('d M Y') . '.',
                        'time' => $jadwal->tgl_pupuk->format('d M Y'),
                        'url' => $user->hasFeatureAccess('jadwal')
                            ? route('petani.jadwal')
                            : route('petani.paket'),
                        'is_read' => in_array($key, $readKeys, true),
                        'priority' => $diffDays <= 1 ? 1 : 2,
                    ];
                }
            }
        }

        if ($user->isTrialExpired()) {
            $key = 'trial_expired_' . $user->id;
            $items[] = [
                'key' => $key,
                'type' => 'paket_urgent',
                'badge' => 'Langganan',
                'title' => 'Masa Trial Gratis Berakhir',
                'message' => 'Masa trial 7 hari Anda sudah habis. Pilih paket langganan untuk membuka kembali seluruh fitur.',
                'time' => 'Penting',
                'url' => route('petani.paket'),
                'is_read' => in_array($key, $readKeys, true),
                'priority' => 0,
            ];
        } elseif ($user->plan === 'free') {
            $daysLeft = $user->trialDaysRemaining();
            $key = 'trial_active_' . $user->id . '_' . $daysLeft;
            $items[] = [
                'key' => $key,
                'type' => 'paket',
                'badge' => 'Info Paket',
                'title' => 'Sisa Masa Trial ' . $daysLeft . ' Hari',
                'message' => 'Anda menggunakan Paket Gratis. Upgrade ke Premium Basic atau IoT untuk akses laporan & kontrol sensor.',
                'time' => $daysLeft . ' hari tersisa',
                'url' => route('petani.paket'),
                'is_read' => in_array($key, $readKeys, true),
                'priority' => 3,
            ];
        }

        if (Schema::hasTable('iot_problems')) {
            $respondedProblems = IotProblem::where('user_id', $user->id)
                ->where(function ($query) {
                    $query->where('status', '!=', 'Menunggu')
                        ->orWhereNotNull('catatan_admin');
                })
                ->latest('updated_at')
                ->take(4)
                ->get();

            foreach ($respondedProblems as $problem) {
                $key = 'petani_iot_problem_' . $problem->id . '_' . $problem->status . '_' . md5((string) $problem->catatan_admin);
                $items[] = [
                    'key' => $key,
                    'type' => $problem->status === 'Selesai' ? 'rekomendasi' : 'pupuk',
                    'badge' => 'Tanggapan Admin',
                    'title' => 'Laporan IoT ' . $problem->status . ': ' . $problem->kategori,
                    'message' => $problem->catatan_admin
                        ? Str::limit($problem->catatan_admin, 105)
                        : 'Status laporan masalah IoT Anda diperbarui menjadi ' . $problem->status . '.',
                    'time' => $problem->updated_at ? $problem->updated_at->diffForHumans() : 'Baru saja',
                    'url' => $user->hasFeatureAccess('kontrol')
                        ? route('petani.kontrol') . '#riwayat-problem-iot'
                        : route('petani.dashboard'),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 1,
                ];
            }
        }

        return $this->finalizeItems($items);
    }

    public function getPenyuluhNotifications(User $user): array
    {
        $readKeys = $this->getReadKeys($user);
        $items = [];

        if (Schema::hasTable('jadwal_tanams')) {
            $today = now()->startOfDay();
            $upcomingLimit = now()->addDays(7)->endOfDay();

            $jadwals = JadwalTanam::with('user')
                ->where('status', '!=', 'dipanen')
                ->orderBy('tgl_panen', 'asc')
                ->get();

            foreach ($jadwals as $jadwal) {
                $petaniNama = $jadwal->user->name ?? 'Petani Binaan';
                $komoditasNama = $this->formatKomoditasName((string) $jadwal->komoditas);

                if ($jadwal->status === 'siap_panen' || $jadwal->isSiapPanen()) {
                    $key = 'penyuluh_panen_' . $jadwal->id . '_' . ($jadwal->tgl_panen?->format('Ymd') ?? 'now');
                    $items[] = [
                        'key' => $key,
                        'type' => 'panen',
                        'badge' => 'Siap Panen',
                        'title' => 'Siap Panen: ' . $komoditasNama . ' (' . $petaniNama . ')',
                        'message' => 'Lahan ' . $jadwal->blok . ' milik ' . $petaniNama . ' telah mencapai estimasi panen.',
                        'time' => $jadwal->tgl_panen?->format('d M Y') ?? 'Hari ini',
                        'url' => route('penyuluh.binaan'),
                        'is_read' => in_array($key, $readKeys, true),
                        'priority' => 1,
                    ];
                }

                if ($jadwal->status === 'aktif' && $jadwal->tgl_pupuk && $jadwal->tgl_pupuk->between($today, $upcomingLimit)) {
                    $diffDays = (int) $today->diffInDays($jadwal->tgl_pupuk->copy()->startOfDay(), false);
                    $whenLabel = $this->formatRelativeDaysLabel($diffDays);

                    $key = 'penyuluh_pupuk_' . $jadwal->id . '_' . $jadwal->tgl_pupuk->format('Ymd');
                    $items[] = [
                        'key' => $key,
                        'type' => 'pupuk',
                        'badge' => 'Jadwal Pemupukan',
                        'title' => 'Pemupukan ' . $whenLabel . ': ' . $petaniNama,
                        'message' => 'Lahan ' . $jadwal->blok . ' (' . $komoditasNama . ') dijadwalkan pemupukan ' . $jadwal->jenis_pupuk . '.',
                        'time' => $jadwal->tgl_pupuk->format('d M Y'),
                        'url' => route('penyuluh.binaan'),
                        'is_read' => in_array($key, $readKeys, true),
                        'priority' => $diffDays <= 1 ? 1 : 2,
                    ];
                }
            }
        }

        if (Schema::hasTable('rekomendasis')) {
            $appliedRekomendasis = Rekomendasi::where('sudah_diterapkan', true)
                ->latest('diterapkan_at')
                ->latest('id')
                ->take(5)
                ->get();

            foreach ($appliedRekomendasis as $rek) {
                $key = 'penyuluh_rek_done_' . $rek->id;
                $items[] = [
                    'key' => $key,
                    'type' => 'rekomendasi',
                    'badge' => 'Anjuran Diterapkan',
                    'title' => 'Diterapkan: ' . $rek->kategori,
                    'message' => $rek->target . ' telah menandai anjuran Anda sudah diterapkan.',
                    'time' => $rek->diterapkan_at ? $rek->diterapkan_at->diffForHumans() : 'Baru saja',
                    'url' => route('penyuluh.riwayat_anjuran'),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 2,
                ];
            }
        }

        if (Schema::hasTable('panens')) {
            $recentPanens = Panen::with('user')
                ->where('created_at', '>=', now()->subDays(7))
                ->latest('created_at')
                ->take(4)
                ->get();

            foreach ($recentPanens as $panen) {
                $key = 'penyuluh_panen_log_' . $panen->id;
                $komoditasNama = $this->formatKomoditasName((string) $panen->komoditas);
                $items[] = [
                    'key' => $key,
                    'type' => 'panen',
                    'badge' => 'Laporan Panen',
                    'title' => 'Panen Baru: ' . $komoditasNama,
                    'message' => ($panen->user->name ?? 'Petani') . ' mencatat panen ' . number_format((float) $panen->hasil_kg, 1) . ' kg di ' . $panen->blok . '.',
                    'time' => $panen->created_at ? $panen->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('penyuluh.binaan'),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 2,
                ];
            }
        }

        if (Schema::hasTable('iot_problems')) {
            $openProblems = IotProblem::with('user')
                ->where('status', '!=', 'Selesai')
                ->latest('created_at')
                ->take(8)
                ->get();

            foreach ($openProblems as $problem) {
                $key = 'admin_iot_problem_' . $problem->id;
                $petaniNama = $problem->user->name ?? 'Petani';
                $items[] = [
                    'key' => $key,
                    'type' => 'paket_urgent',
                    'badge' => 'Problem IoT',
                    'title' => 'Laporan IoT: ' . $problem->kategori . ' (' . $petaniNama . ')',
                    'message' => Str::limit($problem->pesan, 105),
                    'time' => $problem->created_at ? $problem->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('admin.dashboard', ['halaman' => 'log']),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 0,
                ];
            }
        }

        if (Schema::hasTable('users')) {
            $newPetanis = User::where('role', 'petani')
                ->where('created_at', '>=', now()->subDays(7))
                ->latest('created_at')
                ->take(4)
                ->get();

            foreach ($newPetanis as $petani) {
                $key = 'penyuluh_petani_baru_' . $petani->id;
                $items[] = [
                    'key' => $key,
                    'type' => 'user',
                    'badge' => 'Petani Baru',
                    'title' => 'Petani Binaan Baru: ' . $petani->name,
                    'message' => 'Akun ' . ($petani->email ?? $petani->username) . ' terdaftar (' . $petani->planLabel() . ').',
                    'time' => $petani->created_at ? $petani->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('penyuluh.binaan'),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 3,
                ];
            }
        }

        return $this->finalizeItems($items);
    }

    public function getAdminNotifications(User $user): array
    {
        $readKeys = $this->getReadKeys($user);
        $items = [];

        if (Schema::hasTable('iot_problems')) {
            $openProblems = IotProblem::with('user')
                ->where('status', '!=', 'Selesai')
                ->latest('created_at')
                ->take(8)
                ->get();

            foreach ($openProblems as $problem) {
                $key = 'admin_iot_problem_' . $problem->id;
                $petaniNama = $problem->user->name ?? 'Petani';
                $items[] = [
                    'key' => $key,
                    'type' => 'paket_urgent',
                    'badge' => 'Problem IoT',
                    'title' => 'Laporan IoT: ' . $problem->kategori . ' (' . $petaniNama . ')',
                    'message' => Str::limit($problem->pesan, 105),
                    'time' => $problem->created_at ? $problem->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('admin.dashboard', ['halaman' => 'log']),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 0,
                ];
            }
        }

        if (Schema::hasTable('users')) {
            $recentUsers = User::where('id', '!=', $user->id)
                ->where('created_at', '>=', now()->subDays(7))
                ->latest('created_at')
                ->take(6)
                ->get();

            foreach ($recentUsers as $account) {
                $roleLabel = match ($account->role) {
                    'admin' => 'Administrator',
                    'penyuluh' => 'Penyuluh Pertanian',
                    default => 'Petani Mandiri',
                };

                $key = 'admin_user_new_' . $account->id;
                $items[] = [
                    'key' => $key,
                    'type' => 'user',
                    'badge' => 'Akun Baru',
                    'title' => 'Akun Terdaftar: ' . $account->name,
                    'message' => 'Peran: ' . $roleLabel . ' • Paket: ' . $account->planLabel() . ' • Status: ' . $account->status,
                    'time' => $account->created_at ? $account->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('admin.dashboard', ['halaman' => 'pengguna']),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 2,
                ];
            }

            $inactiveUsers = User::where('status', '!=', 'Aktif')
                ->latest('updated_at')
                ->take(5)
                ->get();

            foreach ($inactiveUsers as $account) {
                $key = 'admin_user_inactive_' . $account->id;
                $items[] = [
                    'key' => $key,
                    'type' => 'paket_urgent',
                    'badge' => 'Akun Non-Aktif',
                    'title' => 'Akun Non-Aktif: ' . $account->name,
                    'message' => 'Akun ' . ($account->email ?? $account->username) . ' berstatus Non-Aktif dan tidak dapat login.',
                    'time' => 'Perlu Tinjauan',
                    'url' => route('admin.dashboard', ['halaman' => 'pengguna']),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 1,
                ];
            }

            $trialPetanis = User::where('role', 'petani')
                ->where('plan', 'free')
                ->get();

            foreach ($trialPetanis as $petani) {
                if ($petani->isTrialExpired()) {
                    $key = 'admin_trial_expired_' . $petani->id;
                    $items[] = [
                        'key' => $key,
                        'type' => 'paket_urgent',
                        'badge' => 'Trial Berakhir',
                        'title' => 'Trial Habis: ' . $petani->name,
                        'message' => 'Masa trial 7 hari untuk ' . $petani->name . ' sudah habis. Tindak lanjuti paket langganan.',
                        'time' => 'Penting',
                        'url' => route('admin.dashboard', ['halaman' => 'pengguna']),
                        'is_read' => in_array($key, $readKeys, true),
                        'priority' => 1,
                    ];
                } elseif ($petani->trialDaysRemaining() <= 3) {
                    $daysLeft = $petani->trialDaysRemaining();
                    $key = 'admin_trial_soon_' . $petani->id . '_' . $daysLeft;
                    $items[] = [
                        'key' => $key,
                        'type' => 'paket',
                        'badge' => 'Trial Hampir Habis',
                        'title' => 'Sisa Trial ' . $daysLeft . ' Hari: ' . $petani->name,
                        'message' => 'Akun ' . $petani->name . ' mendekati akhir masa trial gratis 7 hari.',
                        'time' => $daysLeft . ' hari lagi',
                        'url' => route('admin.dashboard', ['halaman' => 'pengguna']),
                        'is_read' => in_array($key, $readKeys, true),
                        'priority' => 2,
                    ];
                }
            }
        }

        if (Schema::hasTable('panens')) {
            $recentPanens = Panen::with('user')
                ->where('created_at', '>=', now()->subDays(7))
                ->latest('created_at')
                ->take(3)
                ->get();

            foreach ($recentPanens as $panen) {
                $key = 'admin_panen_' . $panen->id;
                $komoditasNama = $this->formatKomoditasName((string) $panen->komoditas);
                $items[] = [
                    'key' => $key,
                    'type' => 'panen',
                    'badge' => 'Aktivitas Panen',
                    'title' => 'Panen Tercatat: ' . $komoditasNama,
                    'message' => ($panen->user->name ?? 'Petani') . ' mencatat ' . number_format((float) $panen->hasil_kg, 1) . ' kg di ' . $panen->blok . '.',
                    'time' => $panen->created_at ? $panen->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('admin.dashboard', ['halaman' => 'log']),
                    'is_read' => in_array($key, $readKeys, true),
                    'priority' => 3,
                ];
            }
        }

        return $this->finalizeItems($items);
    }

    public function markAsRead(User $user, string $notificationKey): void
    {
        $notificationKey = trim($notificationKey);
        if ($notificationKey === '') {
            return;
        }

        if (Schema::hasTable('petani_notification_reads')) {
            PetaniNotificationRead::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'notification_key' => $notificationKey,
                ],
                [
                    'read_at' => now(),
                ]
            );

            return;
        }

        $sessionKey = $this->sessionReadKey($user->id);
        $readKeys = session()->get($sessionKey, []);
        if (! in_array($notificationKey, $readKeys, true)) {
            $readKeys[] = $notificationKey;
            session()->put($sessionKey, $readKeys);
        }
    }

    public function markAllAsRead(User $user): int
    {
        $data = $this->getNotificationsFor($user);
        $unreadKeys = collect($data['items'])
            ->where('is_read', false)
            ->pluck('key')
            ->values()
            ->all();

        foreach ($unreadKeys as $key) {
            $this->markAsRead($user, (string) $key);
        }

        return count($unreadKeys);
    }

    public function getRekomendasiForPetani(?User $user): array
    {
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

    public function belongsToPetani(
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

    public function getOwnedLahanIds(?int $userId): array
    {
        if (! $userId || ! Schema::hasTable('lahans') || ! class_exists(Lahan::class)) {
            return [];
        }

        return Lahan::where('user_id', $userId)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();
    }

    private function finalizeItems(array $items): array
    {
        usort($items, function (array $a, array $b) {
            if ($a['is_read'] !== $b['is_read']) {
                return $a['is_read'] <=> $b['is_read'];
            }

            return $a['priority'] <=> $b['priority'];
        });

        $items = array_slice($items, 0, 15);
        $unreadCount = count(array_filter($items, fn (array $item) => ! $item['is_read']));

        return [
            'items' => $items,
            'unread_count' => $unreadCount,
        ];
    }

    private function formatRelativeDaysLabel(int $diffDays): string
    {
        return match (true) {
            $diffDays === 0 => 'Hari Ini',
            $diffDays === 1 => 'Besok',
            default => 'Dalam ' . $diffDays . ' Hari',
        };
    }

    private function getReadKeys(User $user): array
    {
        if (Schema::hasTable('petani_notification_reads')) {
            return PetaniNotificationRead::where('user_id', $user->id)
                ->pluck('notification_key')
                ->all();
        }

        return session()->get($this->sessionReadKey($user->id), []);
    }

    private function sessionReadKey(int $userId): string
    {
        return 'user_read_notifications_' . $userId;
    }

    private function formatKomoditasName(string $komoditas): string
    {
        $configured = config('komoditas.komoditas.' . $komoditas . '.nama');

        return $configured ?: ucwords(str_replace('_', ' ', $komoditas));
    }
}
