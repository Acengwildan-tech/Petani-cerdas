<?php

namespace Tests\Feature;

use App\Models\Rekomendasi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatatanPenyuluhTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $name, string $username): User
    {
        return User::create([
            'name' => $name,
            'username' => $username,
            'email' => $username.'@petanicerdas.id',
            'password' => bcrypt('123456'),
            'role' => $role,
            'plan' => $role === 'penyuluh' ? 'pro' : 'free',
            'status' => 'Aktif',
        ]);
    }

    public function test_penyuluh_can_create_update_and_delete_catatan(): void
    {
        $penyuluh = $this->createUser('penyuluh', 'Ir. Siti Aminah', 'penyuluh');

        // 1. Halaman daftar riwayat anjuran & petani binaan dapat diakses
        $this->actingAs($penyuluh)
            ->get(route('penyuluh.binaan'))
            ->assertOk()
            ->assertSee('Beri Catatan');

        $this->actingAs($penyuluh)
            ->get(route('penyuluh.riwayat_anjuran', [
                'petani' => 'Budi Santoso',
                'lahan' => 'Blok A - Cabai Merah',
            ]))
            ->assertOk()
            ->assertSee('Budi Santoso (Blok A - Cabai Merah)');

        // 2. Create catatan penyuluh
        $createResponse = $this->actingAs($penyuluh)
            ->post(route('rekomendasi.store'), [
                'target' => 'Budi Santoso (Blok A - Cabai Merah)',
                'kategori' => 'Anjuran Dosis Pemupukan',
                'pesan' => 'Berikan pupuk NPK 16-16-16 sebanyak 10 gram per tanaman.',
            ]);

        $createResponse->assertRedirect(route('penyuluh.riwayat_anjuran'));

        $rekomendasi = Rekomendasi::first();
        $this->assertNotNull($rekomendasi);
        $this->assertSame('Budi Santoso (Blok A - Cabai Merah)', $rekomendasi->target);
        $this->assertSame('Anjuran Dosis Pemupukan', $rekomendasi->kategori);

        // Terlihat di dashboard penyuluh dan halaman riwayat anjuran
        $this->actingAs($penyuluh)
            ->get(route('penyuluh.riwayat_anjuran'))
            ->assertOk()
            ->assertSee('Berikan pupuk NPK 16-16-16 sebanyak 10 gram per tanaman.');

        $this->actingAs($penyuluh)
            ->get(route('penyuluh.dashboard'))
            ->assertOk()
            ->assertSee('Berikan pupuk NPK 16-16-16 sebanyak 10 gram per tanaman.');

        // 3. Update catatan penyuluh
        $updateResponse = $this->actingAs($penyuluh)
            ->put(route('rekomendasi.update', $rekomendasi->id), [
                'target' => 'Budi Santoso (Blok B - Tomat)',
                'kategori' => 'Evaluasi Kelembapan & Penyiraman',
                'pesan' => 'Pastikan kelembapan tanah dijaga pada rentang 70% - 80%.',
            ]);

        $updateResponse->assertRedirect(route('penyuluh.riwayat_anjuran'));

        $rekomendasi->refresh();
        $this->assertSame('Budi Santoso (Blok B - Tomat)', $rekomendasi->target);
        $this->assertSame('Evaluasi Kelembapan & Penyiraman', $rekomendasi->kategori);
        $this->assertSame('Pastikan kelembapan tanah dijaga pada rentang 70% - 80%.', $rekomendasi->pesan);

        // 4. Delete catatan penyuluh
        $deleteResponse = $this->actingAs($penyuluh)
            ->delete(route('rekomendasi.destroy', $rekomendasi->id));

        $deleteResponse->assertRedirect(route('penyuluh.riwayat_anjuran'));
        $this->assertDatabaseCount('rekomendasis', 0);

        $this->actingAs($penyuluh)
            ->get(route('penyuluh.riwayat_anjuran'))
            ->assertOk()
            ->assertSee('Belum ada catatan anjuran yang dikirim.');
    }

    public function test_penyuluh_validation_rejects_empty_pesan(): void
    {
        $penyuluh = $this->createUser('penyuluh', 'Ir. Siti Aminah', 'penyuluh');

        $response = $this->actingAs($penyuluh)
            ->from(route('penyuluh.riwayat_anjuran'))
            ->post(route('rekomendasi.store'), [
                'target' => 'Budi Santoso (Blok A - Cabai Merah)',
                'kategori' => 'Anjuran Dosis Pemupukan',
                'pesan' => '',
            ]);

        $response->assertRedirect(route('penyuluh.riwayat_anjuran'));
        $response->assertSessionHasErrors('pesan');
        $this->assertDatabaseCount('rekomendasis', 0);
    }

    public function test_penyuluh_cannot_update_or_delete_another_penyuluh_catatan(): void
    {
        $owner = $this->createUser('penyuluh', 'Ir. Siti Aminah', 'penyuluh-siti');
        $other = $this->createUser('penyuluh', 'Ir. Ahmad', 'penyuluh-ahmad');
        $rekomendasi = Rekomendasi::create([
            'user_id' => $owner->id,
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Catatan milik penyuluh pemilik.',
        ]);

        $this->actingAs($other)
            ->put(route('rekomendasi.update', $rekomendasi->id), [
                'target' => 'Dedi Supriadi (Blok C - Cabai Rawit)',
                'kategori' => 'Evaluasi Kelembapan & Penyiraman',
                'pesan' => 'Percobaan ubah catatan orang lain.',
            ])
            ->assertNotFound();

        $this->actingAs($other)
            ->delete(route('rekomendasi.destroy', $rekomendasi->id))
            ->assertNotFound();

        $rekomendasi->refresh();
        $this->assertSame('Catatan milik penyuluh pemilik.', $rekomendasi->pesan);
        $this->assertDatabaseHas('rekomendasis', [
            'id' => $rekomendasi->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_non_penyuluh_cannot_access_penyuluh_catatan_routes(): void
    {
        $petani = $this->createUser('petani', 'Budi Santoso', 'petani');
        $rekomendasi = Rekomendasi::create([
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Catatan awal.',
        ]);

        $this->actingAs($petani)->get(route('penyuluh.riwayat_anjuran'))->assertForbidden();
        $this->actingAs($petani)->post(route('rekomendasi.store'), [
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Coba buat',
        ])->assertForbidden();
        $this->actingAs($petani)->put(route('rekomendasi.update', $rekomendasi->id), [
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Coba ubah',
        ])->assertForbidden();
        $this->actingAs($petani)->delete(route('rekomendasi.destroy', $rekomendasi->id))->assertForbidden();
    }

    public function test_petani_sees_own_catatan_and_can_mark_as_applied(): void
    {
        $penyuluh = $this->createUser('penyuluh', 'Ir. Siti Aminah', 'penyuluh');
        $budi = $this->createUser('petani', 'Budi Santoso', 'petani');
        $dedi = $this->createUser('petani', 'Dedi Supriadi', 'dedi');

        $catatanBudi = Rekomendasi::create([
            'user_id' => $penyuluh->id,
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
            'pesan' => 'Aplikasikan pupuk NPK untuk blok Budi.',
            'sudah_diterapkan' => false,
        ]);

        $catatanDedi = Rekomendasi::create([
            'user_id' => $penyuluh->id,
            'target' => 'Dedi Supriadi (Blok C - Cabai Rawit)',
            'kategori' => 'Saran Penanganan Hama & Pestisida',
            'pesan' => 'Semprot pestisida untuk blok Dedi.',
            'sudah_diterapkan' => false,
        ]);

        // Budi hanya melihat catatan miliknya di dashboard & laporan
        $this->actingAs($budi)
            ->get(route('petani.dashboard'))
            ->assertOk()
            ->assertSee('Aplikasikan pupuk NPK untuk blok Budi.')
            ->assertDontSee('Semprot pestisida untuk blok Dedi.');

        $this->actingAs($budi)
            ->get(route('petani.laporan'))
            ->assertOk()
            ->assertSee('Aplikasikan pupuk NPK untuk blok Budi.')
            ->assertDontSee('Semprot pestisida untuk blok Dedi.');

        // Budi tidak boleh menandai catatan milik Dedi
        $this->actingAs($budi)
            ->post(route('petani.rekomendasi.terapkan', $catatanDedi->id))
            ->assertForbidden();

        // Budi menandai catatannya sendiri sudah diterapkan
        $this->actingAs($budi)
            ->post(route('petani.rekomendasi.terapkan', $catatanBudi->id))
            ->assertRedirect(route('petani.laporan'));

        $catatanBudi->refresh();
        $this->assertTrue($catatanBudi->sudah_diterapkan);
        $this->assertNotNull($catatanBudi->diterapkan_at);

        // Status terlihat di halaman penyuluh dan laporan petani
        $this->actingAs($budi)
            ->get(route('petani.laporan'))
            ->assertOk()
            ->assertSee('Sudah Diterapkan');

        $this->actingAs($penyuluh)
            ->get(route('penyuluh.riwayat_anjuran'))
            ->assertOk()
            ->assertSee('Sudah Diterapkan');
    }

    public function test_seeder_creates_initial_rekomendasi_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('rekomendasis', 2);
        $this->assertDatabaseHas('rekomendasis', [
            'target' => 'Budi Santoso (Blok A - Cabai Merah)',
            'kategori' => 'Anjuran Dosis Pemupukan',
        ]);
    }
}
