<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Reservasi;
use App\Models\ReservasiKursi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // dashboard admin: ringkasan operasional hari ini, pembayaran yang perlu dicek, dan keberangkatan berikutnya
    public function index(): View
    {
        $jadwalHariIni = Jadwal::whereDate('waktu_berangkat', today());

        $ringkasan = [
            'keberangkatan' => (clone $jadwalHariIni)->count(),
            'penumpang' => ReservasiKursi::whereIn('jadwal_id', (clone $jadwalHariIni)->select('id'))->count(),
            'kapasitas' => (clone $jadwalHariIni)->join('bus', 'bus.id', '=', 'jadwal.bus_id')->sum('bus.kapasitas'),
            'perluVerifikasi' => Reservasi::where('status', 'menunggu_konfirmasi')->count(),
            'pendapatan' => Reservasi::whereIn('status', ['lunas', 'sudah_naik'])->sum('total_harga'),
        ];

        // pembayaran paling lama menunggu didahulukan
        $perluVerifikasi = Reservasi::with(['jadwal.asal', 'jadwal.tujuan', 'jadwal.bus', 'kursi'])
            ->where('status', 'menunggu_konfirmasi')
            ->oldest()
            ->limit(6)
            ->get();

        $keberangkatanBerikutnya = Jadwal::with(['bus', 'asal', 'tujuan'])
            ->withCount('kursi')
            ->where('waktu_berangkat', '>', now())
            ->orderBy('waktu_berangkat')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('ringkasan', 'perluVerifikasi', 'keberangkatanBerikutnya'));
    }
}