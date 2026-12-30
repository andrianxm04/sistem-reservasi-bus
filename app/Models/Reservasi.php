<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'kode_booking', 'user_id', 'jadwal_id', 'nama_penumpang', 'no_hp',
        'total_harga', 'metode_pembayaran', 'bukti_pembayaran', 'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function kursi(): HasMany
    {
        return $this->hasMany(ReservasiKursi::class);
    }

    
    // label kursi dalam bentuk teks, contoh: "1C, 1D".
    
    public function daftarKursi(): string
    {
        return $this->kursi->pluck('nomor_kursi')->sort()
            ->map(fn ($nomor) => $this->jadwal->bus->labelKursi($nomor))
            ->implode(', ');
    }

    // label dan warna badge untuk setiap status.
    public function labelStatus(): array
    {
        return match ($this->status) {
            'menunggu_pembayaran' => ['Menunggu Pembayaran', 'badge-warning'],
            'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'badge-info'],
            'lunas' => ['Lunas', 'badge-success'],
            'sudah_naik' => ['Sudah Digunakan', 'badge-neutral'],
            'dibatalkan' => ['Dibatalkan', 'badge-error'],
        };
    }
}
