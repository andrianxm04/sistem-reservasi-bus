<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Jadwal;
use App\Models\Terminal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    // beranda: daftar jadwal, pencarian berdasarkan asal, tujuan, dan tanggal
    public function index(Request $request): View
    {
        $query = Jadwal::with(['bus', 'asal', 'tujuan'])
            ->withCount('kursi') // jumlah kursi terisi dihitung dalam 1 query
            ->where('waktu_berangkat', '>', now());

        // asal dan tujuan boleh diisi nama kota atau nama terminal
        if ($request->filled('asal')) {
            $query->whereHas('asal', fn ($terminal) => $this->cocokkanLokasi($terminal, $request->asal));
        }

        if ($request->filled('tujuan')) {
            $query->whereHas('tujuan', fn ($terminal) => $this->cocokkanLokasi($terminal, $request->tujuan));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_berangkat', $request->tanggal);
        }

        // urutan: harga termurah atau waktu berangkat paling awal (bawaan)
        $urutan = $request->input('urut') === 'harga' ? 'harga' : 'waktu';

        if ($urutan === 'harga') {
            $query->orderBy('harga');
        }

        $query->orderBy('waktu_berangkat'); // jadwal dengan harga sama diurutkan dari yang paling awal
        
        // halaman awal cukup 4 jadwal, hasil pencarian sampai 30
        $sedangMencari = $request->hasAny(['asal', 'tujuan', 'tanggal']);
        $totalJadwal = (clone $query)->count();
        $daftarJadwal = $query->limit($sedangMencari ? 30 : 4)->get();

        $daftarTerminal = Terminal::orderBy('kota')->get();

        // angka untuk bagian statistik
        $statistik = [
            'armada' => Bus::count(),
            'rute' => Jadwal::select('asal_id', 'tujuan_id')->distinct()->get()->count(),
            'terminal' => $daftarTerminal->count(),
            'kota' => $daftarTerminal->pluck('kota')->unique()->count(),
        ];

        // kelas armada: kapasitas dan jumlah unit diambil dari tabel bus
        $daftarKelas = Bus::selectRaw('kelas, MAX(kapasitas) as kapasitas, COUNT(*) as jumlah_unit')
            ->groupBy('kelas')
            ->orderBy('kelas') // urutan enum: executive, vip, sleeper
            ->get();

         return view('home', compact(
            'daftarJadwal', 'daftarTerminal', 'totalJadwal', 'sedangMencari', 'urutan', 'statistik', 'daftarKelas'
        ));
    }

    // mencocokkan terminal berdasarkan nama kota atau nama terminal
    private function cocokkanLokasi(Builder $terminal, string $lokasi): void
    {
        $terminal->where(function ($query) use ($lokasi) {
            $query->where('kota', $lokasi)->orWhere('nama_terminal', $lokasi);
        });
    }
}
