<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iot_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('device_id', 64)->unique();
            $table->string('api_token', 64)->nullable()->unique();
            $table->string('name', 100)->nullable();
            $table->unsignedTinyInteger('moisture_min')->default(50);
            $table->unsignedTinyInteger('moisture_max')->default(75);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iot_devices');
    }
};
