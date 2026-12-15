<?php

namespace Tests\Feature;

use App\Models\JadwalTanam;
use App\Models\Rekomendasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PetaniNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createPetani(string $plan = 'iot'): User
    {
        return User::create([
            'name' => 'Budi Santoso',
            'username' => 'petani',
            'email' => 'petani@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'petani',
            'plan' => $plan,
            'status' => 'Aktif',
        ]);
    }

    public function test_petani_receives_rekomendasi_and_jadwal_notifications_in_layout(): void
    {
        $penyuluh = User::create([
            'name' => 'Ir. Siti Aminah',
            'username' => 'penyuluh',
            'email' => 'penyuluh@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'penyuluh',
            'plan' => 'pro',
            'status' => 'Aktif',
        ]);

        $petani = $this->createPetani('iot');

        Rekomendasi::create([
            'user_id' => $penyuluh->id,
            'lahan_id' => '1',
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Segera berikan pupuk NPK 16-16-16.',
            'sudah_diterapkan' => false,
        ]);

        JadwalTanam::create([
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

        JadwalTanam::create([
            'user_id' => $petani->id,
            'komoditas' => 'tomat',
            'blok' => 'Blok B',
            'tgl_tanam' => now()->subDays(90)->toDateString(),
            'tgl_pupuk' => now()->subDays(15)->toDateString(),
            'jenis_pupuk' => 'KCL',
            'tgl_panen' => now()->toDateString(),
            'fase_label' => 'Fase Panen',
            'status' => 'siap_panen',
        ]);

        $response = $this->actingAs($petani)->get(route('petani.dashboard'));

        $response->assertOk();
        $response->assertSee('petaniNotifDropdown');
        $response->assertSee('Anjuran Dosis Pemupukan');
        $response->assertSee('Pemupukan Besok: Cabai Merah');
        $response->assertSee('Tanaman Siap Panen: Tomat');
        $response->assertSee('3 baru');
    }

    public function test_petani_can_mark_single_and_all_notifications_as_read(): void
    {
        $petani = $this->createPetani('free');

        JadwalTanam::create([
            'user_id' => $petani->id,
            'komoditas' => 'bawang_merah',
            'blok' => 'Blok C',
            'tgl_tanam' => now()->subDays(10)->toDateString(),
            'tgl_pupuk' => now()->toDateString(),
            'jenis_pupuk' => 'Urea',
            'tgl_panen' => now()->addDays(60)->toDateString(),
            'fase_label' => 'Fase Vegetatif',
            'status' => 'aktif',
        ]);

        $listResponse = $this->actingAs($petani)
            ->getJson(route('petani.notifikasi.index'));

        $listResponse->assertOk();
        $items = $listResponse->json('items');
        $this->assertGreaterThanOrEqual(2, count($items));
        $initialUnread = $listResponse->json('unread_count');
        $this->assertSame(count($items), $initialUnread);

        $firstKey = $items[0]['key'];

        $markOne = $this->actingAs($petani)
            ->postJson(route('petani.notifikasi.read'), ['key' => $firstKey]);

        $markOne->assertOk()
            ->assertJson([
                'ok' => true,
                'unread_count' => $initialUnread - 1,
            ]);

        $this->assertDatabaseHas('petani_notification_reads', [
            'user_id' => $petani->id,
            'notification_key' => $firstKey,
        ]);

        $markAll = $this->actingAs($petani)
            ->postJson(route('petani.notifikasi.read-all'));

        $markAll->assertOk()
            ->assertJson([
                'ok' => true,
                'unread_count' => 0,
            ]);
    }

    public function test_non_petani_cannot_access_petani_notification_endpoints(): void
    {
        $admin = User::create([
            'name' => 'Admin Sistem',
            'username' => 'admin',
            'email' => 'admin@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'plan' => 'iot',
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin)
            ->getJson(route('petani.notifikasi.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->postJson(route('petani.notifikasi.read'), ['key' => 'abc'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->postJson(route('petani.notifikasi.read-all'))
            ->assertForbidden();
    }
}
