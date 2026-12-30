<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservasiKursi extends Model
{
    protected $table = 'reservasi_kursi';

    protected $fillable = ['reservasi_id', 'jadwal_id', 'nomor_kursi'];
}
