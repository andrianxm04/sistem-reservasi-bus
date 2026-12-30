<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Reservasi;
use App\Models\ReservasiKursi;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    
    // halaman reservasi: pilih tanggal, pilih waktu keberangkatan, pilih kursi, isi biodata.
     
    public function create(Request $request): View
    {
        $jadwalDipilih = Jadwal::with(['bus', 'asal', 'tujuan'])->findOrFail($request->jadwal);
        $tanggal = $request->input('tanggal', $jadwalDipilih->waktu_berangkat->toDateString());

        // semua pilihan waktu untuk rute yang sama pada tanggal yang dipilih
        $pilihanWaktu = Jadwal::with('bus')
            ->where('asal_id', $jadwalDipilih->asal_id)
            ->where('tujuan_id', $jadwalDipilih->tujuan_id)
            ->whereDate('waktu_berangkat', $tanggal)
            ->where('waktu_berangkat', '>', now())
            ->orderBy('waktu_berangkat')
            ->get();

        // bila tanggal diganti, otomatis pilih jadwal pertama di tanggal tersebut
        if ($jadwalDipilih->waktu_berangkat->toDateString() !== $tanggal && $pilihanWaktu->isNotEmpty()) {
            $jadwalDipilih = $pilihanWaktu->first()->load(['asal', 'tujuan']);
        }

        $kursiTerisi = $jadwalDipilih->kursiTerisi();

        return view('reservasi.create', compact('jadwalDipilih', 'tanggal', 'pilihanWaktu', 'kursiTerisi'));
    }

    // menyimpan reservasi beserta kursinya, lalu menuju halaman konfirmasi.
    public function store(Request $request): RedirectResponse
    {
        $jadwal = Jadwal::with('bus')->findOrFail($request->jadwal_id);

        $dataValid = $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id',
            'nama_penumpang' => 'required|max:100',
            'no_hp' => 'required|max:15',
            'kursi' => 'required|array|min:1|max:4',
            'kursi.*' => 'integer|min:1|max:' . $jadwal->bus->kapasitas,
        ], [
            'kursi.required' => 'Pilih minimal 1 kursi',
            'kursi.max' => 'Maksimal 4 kursi dalam satu reservasi',
        ]);

        if ($jadwal->waktu_berangkat->isPast()) {
            return back()->with('error', 'Jadwal ini sudah berangkat');
        }

        $pesanKursiTerisi = 'Kursi yang dipilih sudah dipesan orang lain, silakan pilih kursi lain';

        $kursiBentrok = ReservasiKursi::where('jadwal_id', $jadwal->id)
            ->whereIn('nomor_kursi', $dataValid['kursi'])
            ->exists();

        if ($kursiBentrok) {
            return back()->withInput()->with('error', $pesanKursiTerisi);
        }

        try {
            // reservasi dan kursinya disimpan bersamaan: kalau salah satu gagal, semuanya dibatalkan
            $reservasi = DB::transaction(function () use ($dataValid, $jadwal, $request) {
                $reservasi = Reservasi::create([
                    'kode_booking' => $this->buatKodeBooking(),
                    'user_id' => $request->user()->id,
                    'jadwal_id' => $jadwal->id,
                    'nama_penumpang' => $dataValid['nama_penumpang'],
                    'no_hp' => $dataValid['no_hp'],
                    'total_harga' => $jadwal->harga * count($dataValid['kursi']),
                ]);

                foreach ($dataValid['kursi'] as $nomor) {
                    ReservasiKursi::create([
                        'reservasi_id' => $reservasi->id,
                        'jadwal_id' => $jadwal->id,
                        'nomor_kursi' => $nomor,
                    ]);
                }

                return $reservasi;
            });
        } catch (QueryException $e) {
            // terjadi bila dua orang memesan kursi yang sama di detik yang sama dicegah UNIQUE di database)
            return back()->withInput()->with('error', $pesanKursiTerisi);
        }

        return redirect()->route('reservasi.konfirmasi', $reservasi->kode_booking);
    }

    
    // halaman konfirmasi pemesanan keterangan reservasi dan form pembayaran.
    
    public function konfirmasi(Reservasi $reservasi): View
    {
        $this->cekPemilik($reservasi);
        $reservasi->load(['jadwal.bus', 'jadwal.asal', 'jadwal.tujuan', 'kursi']);

        return view('reservasi.konfirmasi', compact('reservasi'));
    }

    
    // menyimpan metode dan bukti pembayaran. Status menjadi menunggu konfirmasi admin.
    
    public function bayar(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $this->cekPemilik($reservasi);

        if ($reservasi->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Reservasi ini tidak sedang menunggu pembayaran');
        }

        $request->validate([
            'metode_pembayaran' => 'required|in:transfer_bank,e_wallet',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $reservasi->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $request->file('bukti_pembayaran')->store('bukti', 'public'),
            'status' => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('tiket.show', $reservasi->kode_booking)
            ->with('success', 'Bukti pembayaran terkirim, tunggu verifikasi admin');
    }

    
    // pengguna membatalkan reservasi yang belum dibayar. Kursinya otomatis tersedia lagi.
     
    public function batal(Reservasi $reservasi): RedirectResponse
    {
        $this->cekPemilik($reservasi);

        if ($reservasi->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Reservasi yang sudah dibayar tidak bisa dibatalkan');
        }

        $reservasi->kursi()->delete();
        $reservasi->update(['status' => 'dibatalkan']);

        return redirect()->route('tiket.index')
            ->with('success', 'Reservasi ' . $reservasi->kode_booking . ' dibatalkan');
    }

    
    // membuat kode booking unik, contoh: KNT8F3K2Q
    
    private function buatKodeBooking(): string
    {
        do {
            $kode = 'KNT' . strtoupper(Str::random(6));
        } while (Reservasi::where('kode_booking', $kode)->exists());

        return $kode;
    }

    // hanya pemilik reservasi yang boleh membuka, membayar, dan membatalkan
    private function cekPemilik(Reservasi $reservasi): void
    {
        if ((int) $reservasi->user_id !== (int) Auth::id()) {
            abort(403, 'Ini bukan reservasi Anda');
        }
    }
}
