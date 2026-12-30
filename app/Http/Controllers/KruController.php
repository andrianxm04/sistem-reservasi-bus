<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KruController extends Controller
{
    // jadwal unit armada milik kru yang sedang login, yang belum selesai perjalanannya
    public function jadwal(Request $request): View
    {
        $bus = $request->user()->armada();

        $daftarJadwal = $bus
            ? Jadwal::with(['asal', 'tujuan'])
                ->withCount('kursi')
                ->where('bus_id', $bus->id)
                ->where('waktu_tiba', '>', now())
                ->orderBy('waktu_berangkat')
                ->get()
            : collect();

        return view('kru.jadwal', compact('bus', 'daftarJadwal'));
    }
}