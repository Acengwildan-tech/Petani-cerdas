<?php

namespace Tests\Feature;

use App\Models\IotProblem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_database_maintenance_and_existing_iot_reports(): void
    {
        $admin = $this->createUser('admin', 'admin-maintenance');
        $petani = $this->createUser('petani', 'petani-maintenance');

        IotProblem::create([
            'user_id' => $petani->id,
            'kategori' => 'Sensor',
            'pesan' => 'Sensor perlu diperiksa.',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.log'))
            ->assertOk()
            ->assertSee('Pemeliharaan Basis Data')
            ->assertSee('Backup & Unduh SQL')
            ->assertSee('Pembersihan dinonaktifkan')
            ->assertSee('Sensor perlu diperiksa.')
            ->assertSee('Pemeliharaan Sistem');
    }

    public function test_maintenance_is_visible_on_the_dashboard_iot_tab(): void
    {
        $admin = $this->createUser('admin', 'admin-dashboard-maintenance');

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['halaman' => 'hardware']))
            ->assertOk()
            ->assertSee('Daftar Kode IoT Petani')
            ->assertSee('Pesan Problem IoT dari Petani')
            ->assertDontSee('Pemeliharaan Basis Data');

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['halaman' => 'log']))
            ->assertOk()
            ->assertSee('Pemeliharaan Basis Data')
            ->assertSee('Backup & Unduh SQL')
            ->assertSee('Bersihkan Cache Sistem')
            ->assertSee('Riwayat Pemeliharaan')
            ->assertDontSee('Pesan Problem IoT dari Petani');
    }

    public function test_non_admin_cannot_access_database_maintenance_routes(): void
    {
        $petani = $this->createUser('petani', 'petani-route-guard');

        $this->actingAs($petani)
            ->get(route('admin.log'))
            ->assertForbidden();

        $this->actingAs($petani)
            ->post(route('admin.maintenance.backup'))
            ->assertForbidden();

        $this->actingAs($petani)
            ->post(route('admin.maintenance.logs.clean'), ['days' => 30])
            ->assertForbidden();

        $this->actingAs($petani)
            ->post(route('admin.maintenance.cache.clear'))
            ->assertForbidden();
    }

    public function test_log_cleanup_is_rejected_when_no_supported_log_table_exists(): void
    {
        $admin = $this->createUser('admin', 'admin-no-logs');

        $this->actingAs($admin)
            ->from(route('admin.log'))
            ->post(route('admin.maintenance.logs.clean'), ['days' => 30])
            ->assertRedirect(route('admin.log'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('log_pemeliharaan', [
            'jenis_aksi' => 'Pembersihan log lama',
            'status' => 'Gagal',
        ]);
        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(0, IotProblem::count());
    }

    public function test_log_cleanup_only_accepts_supported_day_ranges(): void
    {
        $admin = $this->createUser('admin', 'admin-invalid-days');

        $this->actingAs($admin)
            ->post(route('admin.maintenance.logs.clean'), ['days' => 10])
            ->assertSessionHasErrors('days');
    }

    public function test_cache_cleanup_keeps_iot_cache_data_intact(): void
    {
        $admin = $this->createUser('admin', 'admin-cache-cleanup');
        Cache::put('iot_relay1_IOT-KWL-001', 1);

        $this->actingAs($admin)
            ->from(route('admin.log'))
            ->post(route('admin.maintenance.cache.clear'))
            ->assertRedirect(route('admin.log'))
            ->assertSessionHas('success');

        $this->assertSame(1, Cache::get('iot_relay1_IOT-KWL-001'));
        $this->assertDatabaseHas('log_pemeliharaan', [
            'jenis_aksi' => 'Pembersihan cache sistem',
            'status' => 'Berhasil',
        ]);
    }

    private function createUser(string $role, string $username): User
    {
        return User::create([
            'name' => ucfirst($role).' Pemeliharaan',
            'username' => $username,
            'email' => $username.'@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => $role,
            'plan' => $role === 'admin' ? 'iot' : 'free',
            'status' => 'Aktif',
        ]);
    }
}
