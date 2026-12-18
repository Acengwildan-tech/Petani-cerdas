<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Sistem',
            'username' => 'admin',
            'email' => 'admin@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'plan' => 'iot',
            'status' => 'Aktif',
        ]);
    }

    public function test_admin_can_view_users_on_dashboard(): void
    {
        $admin = $this->createAdmin();
        $petani = User::create([
            'name' => 'Budi Santoso',
            'username' => 'petani',
            'email' => 'petani@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'petani',
            'plan' => 'free',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee($admin->name);
        $response->assertSee($petani->name);
        $response->assertSee('Tambah Akun Baru');
        $response->assertSee('id="adminUserSearch"', false);
        $response->assertSee('id="adminUserSearchClear"', false);
    }

    public function test_login_accepts_username_and_email_case_insensitively(): void
    {
        $petani = User::create([
            'name' => 'Budi Santoso',
            'username' => 'petani-budi',
            'email' => 'budi@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'petani',
            'plan' => 'free',
            'status' => 'Aktif',
        ]);

        $this->post(route('login.process'), [
            'email' => 'PETANI-BUDI',
            'password' => '123456',
        ])->assertRedirect(route('petani.dashboard'));

        $this->post(route('logout'));

        $this->post(route('login.process'), [
            'email' => 'BUDI@PETANICERDAS.ID',
            'password' => '123456',
        ])->assertRedirect(route('petani.dashboard'));

        $this->assertAuthenticatedAs($petani);
    }

    public function test_non_admin_cannot_access_admin_user_endpoints(): void
    {
        $petani = User::create([
            'name' => 'Budi Santoso',
            'username' => 'petani',
            'email' => 'petani@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'petani',
            'plan' => 'free',
            'status' => 'Aktif',
        ]);

        $this->actingAs($petani)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($petani)
            ->post(route('admin.users.store'), [
                'name' => 'Akun Ilegal',
                'username' => 'ilegal',
                'password' => '123456',
                'role' => 'petani',
                'plan' => 'free',
                'status' => 'Aktif',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_create_new_petani_account_and_it_can_login(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Dedi Supriadi',
            'username' => 'dedi',
            'email' => '',
            'password' => 'rahasia123',
            'role' => 'petani',
            'plan' => 'iot',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('admin.dashboard', ['halaman' => 'pengguna']));
        $response->assertSessionHas('success');

        $created = User::where('username', 'dedi')->first();
        $this->assertNotNull($created);
        $this->assertSame('Dedi Supriadi', $created->name);
        $this->assertSame('petani', $created->role);
        $this->assertSame('iot', $created->plan);
        $this->assertSame('Aktif', $created->status);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        $this->post(route('logout'));

        $loginResponse = $this->post(route('login.process'), [
            'email' => 'dedi',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect(route('petani.dashboard'));
        $this->assertAuthenticatedAs($created);
    }

    public function test_admin_can_create_penyuluh_account_with_internal_plan(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Dr. Ahmad',
            'username' => 'ahmad@petanicerdas.id',
            'password' => '123456',
            'role' => 'penyuluh',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('admin.dashboard', ['halaman' => 'pengguna']));

        $this->assertDatabaseHas('users', [
            'username' => 'ahmad@petanicerdas.id',
            'email' => 'ahmad@petanicerdas.id',
            'role' => 'penyuluh',
            'plan' => 'pro',
            'status' => 'Aktif',
        ]);
    }

    public function test_admin_store_user_validates_duplicate_username(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.users.store'), [
                'name' => 'Duplikat Admin',
                'username' => 'admin',
                'password' => '123456',
                'role' => 'petani',
                'plan' => 'free',
                'status' => 'Aktif',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasErrors('username');
    }

    public function test_admin_can_update_petani_plan_and_delete_other_user_but_not_self(): void
    {
        $admin = $this->createAdmin();
        $petani = User::create([
            'name' => 'Budi Santoso',
            'username' => 'petani',
            'email' => 'petani@petanicerdas.id',
            'password' => Hash::make('123456'),
            'role' => 'petani',
            'plan' => 'free',
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-plan', $petani), ['plan' => 'basic'])
            ->assertRedirect(route('admin.dashboard', ['halaman' => 'pengguna']));

        $this->assertDatabaseHas('users', ['id' => $petani->id, 'plan' => 'basic']);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $petani))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $petani->id]);
    }
}
