<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi_kursi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->constrained('jadwal');
            $table->integer('nomor_kursi');
            $table->timestamps();

            // Satu kursi hanya bisa dipesan sekali pada satu jadwal
            $table->unique(['jadwal_id', 'nomor_kursi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_kursi');
    }
};
