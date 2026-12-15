<?php

namespace App\Services;

use App\Http\Controllers\PenyuluhDashboardController;
use App\Models\JadwalTanam;
use App\Models\Lahan;
use App\Models\PetaniNotificationRead;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PetaniNotificationService
{
    public function getNotificationsFor(User $user): array
    {
        $readKeys = $this->getReadKeys($user);
        $items = [];

        // 1. Rekomendasi / Catatan Penyuluh untuk petani ini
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

        // 2. Jadwal Tanam: Siap Panen & Jadwal Pemupukan (0-7 hari ke depan)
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
                    $whenLabel = match (true) {
                        $diffDays === 0 => 'Hari Ini',
                        $diffDays === 1 => 'Besok',
                        default => 'Dalam ' . $diffDays . ' Hari',
                    };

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

        // 3. Status Paket / Trial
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
        return 'petani_read_notifications_' . $userId;
    }

    private function formatKomoditasName(string $komoditas): string
    {
        $configured = config('komoditas.komoditas.' . $komoditas . '.nama');

        return $configured ?: ucwords(str_replace('_', ' ', $komoditas));
    }
}
