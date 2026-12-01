<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['petani', 'penyuluh', 'admin'])->default('petani')->after('password');
            $table->enum('plan', ['free', 'basic', 'pro', 'iot'])->default('free')->after('role');
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif')->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'plan', 'status']);
        });
    }
};