<?php

namespace Tests\Feature;

use App\Models\JadwalTanam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JadwalTaniTest extends TestCase
{
    use RefreshDatabase;

    private function createPetani(string $plan = 'free', string $username = 'petani'): User
    {
        return User::create([
            'name' => 'Budi Santoso',
            'username' => $username,
            'email' => $username . '@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'petani',
            'plan' => $plan,
            'status' => 'Aktif',
        ]);
    }

    public function test_petani_can_create_update_and_delete_jadwal_via_json_and_details_are_arrays(): void
    {
        $petani = $this->createPetani('free');

        $storeResponse = $this->actingAs($petani)->postJson(route('petani.jadwal.store'), [
            'komoditas' => 'bawang_merah',
            'blok' => 'Blok Bawang',
            'tgl_tanam' => now()->toDateString(),
            'tgl_pupuk' => now()->addDays(7)->toDateString(),
            'jenis_pupuk' => 'Urea',
            'tgl_panen' => now()->addDays(70)->toDateString(),
            'fase_label' => 'Fase Vegetatif & Pembentukan Umbi (1-30 HST)',
            'pemupukan_detail' => [
                ['hst' => 7, 'tgl' => now()->addDays(7)->toDateString(), 'jenis' => 'Urea', 'dosis' => '50 kg/ha', 'catatan' => 'Pertumbuhan daun'],
            ],
            'penyemprotan_detail' => [
                ['hst' => 10, 'tgl' => now()->addDays(10)->toDateString(), 'jenis' => 'Insektisida', 'target' => 'Ulat', 'catatan' => 'Pencegahan'],
            ],
            'fase_detail' => [
                ['key' => 'vegetatif', 'label' => 'Fase Vegetatif & Pembentukan Umbi (1-30 HST)', 'mulai_hst' => 1, 'selesai_hst' => 30, 'tgl_mulai' => now()->toDateString(), 'tgl_selesai' => now()->addDays(29)->toDateString()],
            ],
        ]);

        $storeResponse->assertCreated()->assertJson(['ok' => true]);

        $jadwal = JadwalTanam::first();
        $this->assertNotNull($jadwal);
        $this->assertIsArray($jadwal->pemupukan_detail);
        $this->assertSame('Urea', $jadwal->pemupukan_detail[0]['jenis']);

        // View formats commodity name and Y-m-d dates for edit modal
        $pageResponse = $this->actingAs($petani)->get(route('petani.jadwal'));
        $pageResponse->assertOk();
        $pageResponse->assertSee('Bawang Merah (Blok Bawang)');
        $pageResponse->assertSee('"tgl_tanam":"' . now()->toDateString() . '"', false);

        // Update via JSON
        $updateResponse = $this->actingAs($petani)->putJson(route('petani.jadwal.update', $jadwal->id), [
            'komoditas' => 'bawang_merah',
            'blok' => 'Blok Bawang Updated',
            'tgl_tanam' => now()->toDateString(),
            'tgl_pupuk' => now()->addDays(10)->toDateString(),
            'jenis_pupuk' => 'NPK 16-16-16',
            'tgl_panen' => now()->addDays(70)->toDateString(),
            'fase_label' => 'Fase Pembesaran Umbi (31-55 HST)',
            'pemupukan_detail' => json_encode([
                ['hst' => 10, 'tgl' => now()->addDays(10)->toDateString(), 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Susulan'],
            ]),
        ]);

        $updateResponse->assertOk()->assertJson(['ok' => true]);
        $jadwal->refresh();
        $this->assertSame('Blok Bawang Updated', $jadwal->blok);
        $this->assertIsArray($jadwal->pemupukan_detail);
        $this->assertSame('NPK 16-16-16', $jadwal->pemupukan_detail[0]['jenis']);

        // Delete via JSON
        $deleteResponse = $this->actingAs($petani)->deleteJson(route('petani.jadwal.destroy', $jadwal->id));
        $deleteResponse->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseMissing('jadwal_tanams', ['id' => $jadwal->id]);
    }

    public function test_free_plan_is_limited_to_two_active_schedules_while_paid_plan_is_unlimited(): void
    {
        $freePetani = $this->createPetani('free', 'petani_free');

        for ($i = 1; $i <= 2; $i++) {
            JadwalTanam::create([
                'user_id' => $freePetani->id,
                'komoditas' => 'cabai_merah',
                'blok' => 'Blok ' . $i,
                'tgl_tanam' => now()->toDateString(),
                'tgl_pupuk' => now()->addDays(7)->toDateString(),
                'jenis_pupuk' => 'Urea',
                'tgl_panen' => now()->addDays(75)->toDateString(),
                'fase_label' => 'Fase Vegetatif',
                'status' => 'aktif',
            ]);
        }

        $this->actingAs($freePetani)->postJson(route('petani.jadwal.store'), [
            'komoditas' => 'tomat',
            'blok' => 'Blok 3',
            'tgl_tanam' => now()->toDateString(),
            'tgl_pupuk' => now()->addDays(7)->toDateString(),
            'jenis_pupuk' => 'Urea',
            'tgl_panen' => now()->addDays(90)->toDateString(),
            'fase_label' => 'Fase Vegetatif',
        ])->assertStatus(422);

        $paidPetani = $this->createPetani('iot', 'petani_iot');

        for ($i = 1; $i <= 3; $i++) {
            $this->actingAs($paidPetani)->postJson(route('petani.jadwal.store'), [
                'komoditas' => 'cabai_merah',
                'blok' => 'Blok IoT ' . $i,
                'tgl_tanam' => now()->toDateString(),
                'tgl_pupuk' => now()->addDays(7)->toDateString(),
                'jenis_pupuk' => 'Urea',
                'tgl_panen' => now()->addDays(75)->toDateString(),
                'fase_label' => 'Fase Vegetatif',
            ])->assertCreated();
        }

        $this->actingAs($paidPetani)
            ->get(route('petani.jadwal'))
            ->assertOk()
            ->assertSee('const isFreeTrial = false', false);
    }

    public function test_siap_panen_schedule_can_be_harvested(): void
    {
        $petani = $this->createPetani('iot');

        $jadwal = JadwalTanam::create([
            'user_id' => $petani->id,
            'komoditas' => 'cabai_merah',
            'blok' => 'Blok Panen',
            'tgl_tanam' => now()->subDays(75)->toDateString(),
            'tgl_pupuk' => now()->subDays(15)->toDateString(),
            'jenis_pupuk' => 'NPK',
            'tgl_panen' => now()->toDateString(),
            'fase_label' => 'Fase Buah & Panen',
            'status' => 'aktif',
        ]);

        // Visiting jadwal transitions status to siap_panen
        $this->actingAs($petani)->get(route('petani.jadwal'))->assertOk();
        $jadwal->refresh();
        $this->assertSame('siap_panen', $jadwal->status);

        // Input panen form must be accessible when status is siap_panen
        $this->actingAs($petani)
            ->get(route('petani.jadwal.panen', $jadwal->id))
            ->assertOk()
            ->assertSee('Cabai Merah');

        // Store panen marks schedule as dipanen
        $this->actingAs($petani)
            ->post(route('petani.jadwal.panen.store', $jadwal->id), [
                'hasil_kg' => 350.5,
                'kualitas' => 'Grade A',
                'catatan' => 'Hasil bagus',
            ])
            ->assertRedirect(route('petani.laporan'));

        $jadwal->refresh();
        $this->assertSame('dipanen', $jadwal->status);
        $this->assertDatabaseHas('panens', [
            'jadwal_tanam_id' => $jadwal->id,
            'user_id' => $petani->id,
            'hasil_kg' => 350.5,
        ]);
    }
}
