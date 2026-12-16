<?php

namespace Tests\Feature;

use App\Models\JadwalTanam;
use App\Models\Panen;
use App\Models\Rekomendasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenyuluhAndAdminNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $username, string $name, string $plan = 'pro', string $status = 'Aktif'): User
    {
        return User::create([
            'name' => $name,
            'username' => $username,
            'email' => $username . '@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => $role,
            'plan' => $plan,
            'status' => $status,
        ]);
    }

    public function test_penyuluh_receives_and_can_mark_notifications_as_read(): void
    {
        $penyuluh = $this->createUser('penyuluh', 'penyuluh', 'Ir. Siti Aminah', 'pro');
        $petani = $this->createUser('petani', 'petani', 'Budi Santoso', 'iot');

        $jadwal = JadwalTanam::create([
            'user_id' => $petani->id,
            'komoditas' => 'cabai_merah',
            'blok' => 'Blok A',
            'tgl_tanam' => now()->subDays(14)->toDateString(),
            'tgl_pupuk' => now()->addDay()->toDateString(),
            'jenis_pupuk' => 'NPK 16-16-16',
            'tgl_panen' => now()->addDays(60)->toDateString(),
            'fase_label' => 'Fase Vegetatif',
            'status' => 'aktif',
        ]);

        Rekomendasi::create([
            'user_id' => $penyuluh->id,
            'lahan_id' => (string) $jadwal->id,
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Gunakan NPK 16-16-16.',
            'sudah_diterapkan' => true,
            'diterapkan_at' => now(),
        ]);

        $dashboard = $this->actingAs($penyuluh)->get(route('penyuluh.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('penyuluhNotifDropdown');
        $dashboard->assertSee('Pemupukan Besok: Budi Santoso');
        $dashboard->assertSee('Diterapkan: Anjuran Dosis Pemupukan');
        $dashboard->assertSee('Petani Binaan Baru: Budi Santoso');

        $list = $this->actingAs($penyuluh)->getJson(route('penyuluh.notifikasi.index'));
        $list->assertOk();
        $items = $list->json('items');
        $this->assertGreaterThanOrEqual(3, count($items));

        $firstKey = $items[0]['key'];
        $unreadBefore = $list->json('unread_count');

        $this->actingAs($penyuluh)
            ->postJson(route('penyuluh.notifikasi.read'), ['key' => $firstKey])
            ->assertOk()
            ->assertJson(['ok' => true, 'unread_count' => $unreadBefore - 1]);

        $this->actingAs($penyuluh)
            ->postJson(route('penyuluh.notifikasi.read-all'))
            ->assertOk()
            ->assertJson(['ok' => true, 'unread_count' => 0]);
    }

    public function test_admin_receives_and_can_mark_notifications_across_admin_pages(): void
    {
        $admin = $this->createUser('admin', 'admin', 'Admin Sistem', 'iot');
        $inactivePetani = $this->createUser('petani', 'nonaktif', 'Dedi Nonaktif', 'free', 'Non-Aktif');
        $inactivePetani->forceFill(['created_at' => now()->subDays(10)])->save();

        $expiredPetani = $this->createUser('petani', 'expired', 'Rudi Expired', 'free', 'Aktif');
        $expiredPetani->forceFill(['created_at' => now()->subDays(9)])->save();

        $activePetani = $this->createUser('petani', 'baru', 'Sari Petani Baru', 'basic', 'Aktif');

        $jadwal = JadwalTanam::create([
            'user_id' => $activePetani->id,
            'komoditas' => 'tomat',
            'blok' => 'Blok B',
            'tgl_tanam' => now()->subDays(90)->toDateString(),
            'tgl_pupuk' => now()->subDays(20)->toDateString(),
            'jenis_pupuk' => 'KCL',
            'tgl_panen' => now()->toDateString(),
            'fase_label' => 'Fase Panen',
            'status' => 'dipanen',
        ]);

        Panen::create([
            'user_id' => $activePetani->id,
            'jadwal_tanam_id' => $jadwal->id,
            'komoditas' => 'tomat',
            'blok' => 'Blok B',
            'tgl_tanam' => now()->subDays(90)->toDateString(),
            'tgl_panen' => now()->toDateString(),
            'hasil_kg' => 250.0,
            'kualitas' => 'Grade A',
        ]);

        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('adminDashboardNotifDropdown');
        $dashboard->assertSee('Akun Non-Aktif: Dedi Nonaktif');
        $dashboard->assertSee('Trial Habis: Rudi Expired');
        $dashboard->assertSee('Akun Terdaftar: Sari Petani Baru');
        $dashboard->assertSee('Panen Tercatat: Tomat');

        // Also works on admin.layout pages (pengguna, hardware, log)
        $this->actingAs($admin)
            ->get(route('admin.hardware'))
            ->assertOk()
            ->assertSee('adminNotifDropdown')
            ->assertSee('Akun Non-Aktif: Dedi Nonaktif');

        $list = $this->actingAs($admin)->getJson(route('admin.notifikasi.index'));
        $list->assertOk();
        $items = $list->json('items');
        $this->assertGreaterThanOrEqual(4, count($items));

        $firstKey = $items[0]['key'];
        $unreadBefore = $list->json('unread_count');

        $this->actingAs($admin)
            ->postJson(route('admin.notifikasi.read'), ['key' => $firstKey])
            ->assertOk()
            ->assertJson(['ok' => true, 'unread_count' => $unreadBefore - 1]);

        $this->actingAs($admin)
            ->postJson(route('admin.notifikasi.read-all'))
            ->assertOk()
            ->assertJson(['ok' => true, 'unread_count' => 0]);
    }

    public function test_role_isolation_is_enforced_for_penyuluh_and_admin_notifications(): void
    {
        $petani = $this->createUser('petani', 'petani', 'Budi Santoso', 'free');
        $penyuluh = $this->createUser('penyuluh', 'penyuluh', 'Ir. Siti Aminah', 'pro');

        $this->actingAs($petani)->getJson(route('penyuluh.notifikasi.index'))->assertForbidden();
        $this->actingAs($petani)->postJson(route('penyuluh.notifikasi.read'), ['key' => 'k'])->assertForbidden();
        $this->actingAs($petani)->postJson(route('penyuluh.notifikasi.read-all'))->assertForbidden();

        $this->actingAs($penyuluh)->getJson(route('admin.notifikasi.index'))->assertForbidden();
        $this->actingAs($penyuluh)->postJson(route('admin.notifikasi.read'), ['key' => 'k'])->assertForbidden();
        $this->actingAs($penyuluh)->postJson(route('admin.notifikasi.read-all'))->assertForbidden();
    }
}
