<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_tanams', function (Blueprint $table) {
            $table->json('pemupukan_detail')->nullable()->after('fase_label');
            $table->json('penyemprotan_detail')->nullable()->after('pemupukan_detail');
            $table->json('fase_detail')->nullable()->after('penyemprotan_detail');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_tanams', function (Blueprint $table) {
            $table->dropColumn(['pemupukan_detail', 'penyemprotan_detail', 'fase_detail']);
        });
    }
};