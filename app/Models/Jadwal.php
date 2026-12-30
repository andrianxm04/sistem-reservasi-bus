<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = ['bus_id', 'asal_id', 'tujuan_id', 'waktu_berangkat', 'waktu_tiba', 'harga'];

    protected $casts = [
        'waktu_berangkat' => 'datetime',
        'waktu_tiba' => 'datetime',
    ];

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function asal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'asal_id');
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'tujuan_id');
    }

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    public function kursi(): HasMany
    {
        return $this->hasMany(ReservasiKursi::class);
    }
    
    // lama perjalanan
    public function durasi(): string
    {
        $menit = (int) abs($this->waktu_berangkat->diffInMinutes($this->waktu_tiba));

        return intdiv($menit, 60).'j '.($menit % 60).'m';
    }
    
    // true bila bus tiba di tanggal yang berbeda dengan tanggal berangkat.
    public function tibaHariBerikutnya(): bool
    {
        return ! $this->waktu_tiba->isSameDay($this->waktu_berangkat);
    }

    // daftar nomor kursi yang sudah dipesan pada jadwal ini.
    public function kursiTerisi(): array
    {
        return $this->kursi()->pluck('nomor_kursi')->all();
    }

    // sisa kursi = kapasitas bus - kursi yang sudah dipesan.
    public function sisaKursi(): int
    {
        // Pakai hasil withCount('kursi') bila ada, supaya tidak query ulang
        $kursiTerisi = $this->kursi_count ?? $this->kursi()->count();

        return $this->bus->kapasitas - $kursiTerisi;
    }
}
