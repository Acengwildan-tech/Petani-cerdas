<?php

namespace Tests\Feature;

use App\Models\IotProblem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IotProblemTest extends TestCase
{
    use RefreshDatabase;

    public function test_iot_sync_returns_and_persists_pesticide_relay_status(): void
    {
        Cache::flush();

        $this->postJson('/api/iot/sync', [
            'device_id' => 'IOT-KWL-TEST',
            'moisture' => 72,
            'raw_value' => 510,
            'pompa_air' => 1,
            'pompa_pest' => 1,
            'mode_auto' => 0,
        ])
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'moisture' => 72,
                'mode_auto' => 0,
                'relay_air' => 1,
                'relay_pestisida' => 1,
            ]);

        $this->assertSame(1, Cache::get('iot_relay2_IOT-KWL-TEST'));
    }

    private function createUser(string $role, string $username, string $name, string $plan = 'iot'): User
    {
        return User::create([
            'name' => $name,
            'username' => $username,
            'email' => $username.'@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => $role,
            'plan' => $plan,
            'status' => 'Aktif',
        ]);
    }

    public function test_petani_can_report_iot_problem_and_admin_receives_it_in_log_page_and_notifications(): void
    {
        $petani = $this->createUser('petani', 'petani', 'Budi Santoso', 'iot');
        $admin = $this->createUser('admin', 'admin', 'Admin Sistem', 'iot');

        // Petani melihat form di halaman Kontrol IoT maupun Dashboard
        $this->actingAs($petani)
            ->get(route('petani.kontrol'))
            ->assertOk()
            ->assertSee('Laporkan Masalah Perangkat IoT ke Admin');

        $this->actingAs($petani)
            ->get(route('petani.dashboard'))
            ->assertOk()
            ->assertSee('Laporkan Masalah Perangkat IoT ke Admin');

        // Petani mengirim pesan masalah IoT
        $storeResponse = $this->actingAs($petani)
            ->from(route('petani.kontrol'))
            ->post(route('petani.iot-problem.store'), [
                'perangkat' => 'Sensor Kelembapan FC-28',
                'lokasi_lahan' => 'Blok A (Cabai Merah)',
                'kategori' => 'Pembacaan Sensor Tidak Akurat',
                'pesan' => 'Sensor FC-28 menampilkan angka 0% terus sejak pagi.',
            ]);

        $storeResponse->assertRedirect(route('petani.kontrol'));
        $storeResponse->assertSessionHas('success');

        $problem = IotProblem::first();
        $this->assertNotNull($problem);
        $this->assertSame($petani->id, $problem->user_id);
        $this->assertSame('Menunggu', $problem->status);

        // Admin menerima pesan di Hardware IoT dan halaman Pemeliharaan Sistem.
        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['halaman' => 'hardware']))
            ->assertOk()
            ->assertSee('Pesan Problem IoT dari Petani')
            ->assertSee('1 Baru')
            ->assertSee('Pembacaan Sensor Tidak Akurat')
            ->assertSee('Sensor FC-28 menampilkan angka 0% terus sejak pagi.')
            ->assertSee('Budi Santoso');

        $this->actingAs($admin)
            ->get(route('admin.log'))
            ->assertOk()
            ->assertSee('Pesan Problem IoT dari Petani')
            ->assertSee('1 Baru')
            ->assertSee('Sensor FC-28 menampilkan angka 0% terus sejak pagi.');

        $this->actingAs($admin)
            ->get(route('admin.pengguna'))
            ->assertOk()
            ->assertSee('1 Baru');

        // Admin juga mendapat notifikasi Problem IoT
        $this->actingAs($admin)
            ->getJson(route('admin.notifikasi.index'))
            ->assertOk()
            ->assertSee('Problem IoT')
            ->assertSee('Pembacaan Sensor Tidak Akurat');
    }

    public function test_admin_can_update_and_delete_iot_problem_and_petani_gets_notified(): void
    {
        $petani = $this->createUser('petani', 'petani', 'Budi Santoso', 'free');
        $admin = $this->createUser('admin', 'admin', 'Admin Sistem', 'iot');

        $problem = IotProblem::create([
            'user_id' => $petani->id,
            'perangkat' => 'Arduino Uno + ESP8266',
            'lokasi_lahan' => 'Blok B',
            'kategori' => 'Perangkat Offline / Tidak Merespons',
            'pesan' => 'ESP8266 tidak tersambung ke Wi-Fi.',
            'status' => 'Menunggu',
        ]);

        // Admin menanggapi dan menyelesaikan laporan
        $this->actingAs($admin)
            ->from(route('admin.dashboard', ['halaman' => 'hardware']))
            ->patch(route('admin.iot-problems.update', $problem), [
                'status' => 'Selesai',
                'catatan_admin' => 'Sudah dikonfigurasi ulang SSID dan IP perangkat.',
            ])
            ->assertRedirect(route('admin.dashboard', ['halaman' => 'hardware']))
            ->assertSessionHas('success');

        $problem->refresh();
        $this->assertSame('Selesai', $problem->status);
        $this->assertNotNull($problem->resolved_at);
        $this->assertSame('Sudah dikonfigurasi ulang SSID dan IP perangkat.', $problem->catatan_admin);

        $this->actingAs($admin)
            ->get(route('admin.log'))
            ->assertOk()
            ->assertDontSee('1 Baru');

        // Petani melihat tanggapan Admin di dashboard & notifikasinya
        $this->actingAs($petani)
            ->get(route('petani.dashboard'))
            ->assertOk()
            ->assertSee('Sudah dikonfigurasi ulang SSID dan IP perangkat.')
            ->assertSee('Selesai');

        $this->actingAs($petani)
            ->getJson(route('petani.notifikasi.index'))
            ->assertOk()
            ->assertSee('Tanggapan Admin')
            ->assertSee('Laporan IoT Selesai');

        // Admin bisa menghapus laporan
        $this->actingAs($admin)
            ->from(route('admin.log'))
            ->delete(route('admin.iot-problems.destroy', $problem))
            ->assertRedirect(route('admin.log'));

        $this->assertDatabaseMissing('iot_problems', ['id' => $problem->id]);
    }

    public function test_role_authorization_for_iot_problem_endpoints(): void
    {
        $petani = $this->createUser('petani', 'petani', 'Budi Santoso', 'iot');
        $admin = $this->createUser('admin', 'admin', 'Admin Sistem', 'iot');

        $problem = IotProblem::create([
            'user_id' => $petani->id,
            'kategori' => 'Lainnya',
            'pesan' => 'Masalah kabel sensor.',
            'status' => 'Menunggu',
        ]);

        // Admin tidak boleh submit via endpoint petani
        $this->actingAs($admin)
            ->post(route('petani.iot-problem.store'), [
                'kategori' => 'Lainnya',
                'pesan' => 'Test admin',
            ])
            ->assertForbidden();

        // Petani tidak boleh mengubah atau menghapus laporan di endpoint admin
        $this->actingAs($petani)
            ->patch(route('admin.iot-problems.update', $problem), [
                'status' => 'Selesai',
            ])
            ->assertForbidden();

        $this->actingAs($petani)
            ->delete(route('admin.iot-problems.destroy', $problem))
            ->assertForbidden();
    }
}
