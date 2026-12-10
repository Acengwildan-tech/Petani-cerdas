<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_tanams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('komoditas');
            $table->string('blok');
            $table->date('tgl_tanam');
            $table->date('tgl_pupuk');
            $table->string('jenis_pupuk');
            $table->date('tgl_panen');
            $table->string('fase_label');
            $table->enum('status', ['aktif', 'siap_panen', 'dipanen'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_tanams');
    }
};