<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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

        User::updateOrCreate(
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
    }
}