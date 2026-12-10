<?php

namespace Database\Seeders;

use App\Models\Rekomendasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Sistem',
                'email' => 'admin@petanicerdas.id',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'plan' => 'iot',
                'status' => 'Aktif',
            ]
        );

        $penyuluh = User::updateOrCreate(
            ['username' => 'penyuluh'],
            [
                'name' => 'Ir. Siti Aminah',
                'email' => 'penyuluh@petanicerdas.id',
                'password' => Hash::make('123456'),
                'role' => 'penyuluh',
                'plan' => 'pro',
                'status' => 'Aktif',
            ]
        );

        User::updateOrCreate(
            ['username' => 'petani'],
            [
                'name' => 'Budi Santoso',
                'email' => 'petani@petanicerdas.id',
                'password' => Hash::make('123456'),
                'role' => 'petani',
                'plan' => 'free',
                'status' => 'Aktif',
            ]
        );

        if (Schema::hasTable('rekomendasis') && Rekomendasi::count() === 0) {
            Rekomendasi::create([
                'user_id' => $penyuluh->id,
                'lahan_id' => '1',
                'target' => 'Budi Santoso (Blok A - Cabai Merah)',
                'kategori' => 'Anjuran Dosis Pemupukan',
                'pesan' => 'Kelembapan tanah sempat turun ke 45%. Pastikan penyiraman otomatis mencapai 70% terlebih dahulu sebelum aplikasi pupuk NPK 16-16-16 dengan dosis 10 gram/tanaman pada jadwal 25 Maret.',
                'sudah_diterapkan' => false,
            ]);

            Rekomendasi::create([
                'user_id' => $penyuluh->id,
                'lahan_id' => '2',
                'target' => 'Budi Santoso (Blok B - Tomat)',
                'kategori' => 'Saran Penanganan Hama & Pestisida',
                'pesan' => 'Tanaman sudah masuk fase berbuah. Lakukan penyemprotan pestisida organik melalui Jalur 2 (Manual) pada sore hari dan pastikan area lahan steril dari warga sebelum menekan saklar.',
                'sudah_diterapkan' => true,
                'diterapkan_at' => now()->subDay(),
            ]);
        }
    }
}