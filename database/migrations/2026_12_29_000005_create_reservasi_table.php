<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 20)->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('jadwal_id')->constrained('jadwal');
            $table->string('nama_penumpang', 100);
            $table->string('no_hp', 15);
            $table->integer('total_harga');
            $table->enum('metode_pembayaran', ['transfer_bank', 'e_wallet'])->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status', ['menunggu_pembayaran', 'menunggu_konfirmasi', 'lunas', 'sudah_naik', 'dibatalkan'])
                ->default('menunggu_pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
