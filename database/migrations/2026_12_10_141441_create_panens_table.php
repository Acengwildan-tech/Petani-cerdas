<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('jadwal_tanam_id')->constrained()->onDelete('cascade');
            $table->string('komoditas');
            $table->string('blok');
            $table->date('tgl_tanam');
            $table->date('tgl_panen');
            $table->decimal('hasil_kg', 10, 2);
            $table->string('kualitas')->nullable(); // Grade A, B, C
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panens');
    }
};