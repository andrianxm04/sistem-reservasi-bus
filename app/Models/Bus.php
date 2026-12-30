<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $table = 'bus';

    protected $fillable = ['kode_armada', 'kelas', 'plat_nomor', 'kapasitas', 'foto'];

    // nama kelas armada untuk ditampilkan
    public function namaKelas(): string
    {
        return match ($this->kelas) {
            'executive' => 'Executive Class (2-2)',
            'vip' => 'VIP Class (2-1)',
            'sleeper' => 'Sleeper Suite',
        };
    }

    // jumlah kursi di sisi kiri dan kanan lorong, untuk denah kursi
    public function susunanKursi(): array
    {
        return $this->kelas === 'executive' ? [2, 2] : [2, 1];
    }

    // nomor kursi di database diubah jadi label baris + huruf
    public function labelKursi(int $nomor): string
    {
        $kursiPerBaris = array_sum($this->susunanKursi());
        $baris = intdiv($nomor - 1, $kursiPerBaris) + 1;
        $huruf = chr(ord('A') + ($nomor - 1) % $kursiPerBaris);

        return $baris . $huruf;
    }
}
