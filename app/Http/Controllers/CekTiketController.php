<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CekTiketController extends Controller
{
    // halaman awal cek tiket: input kode booking, cadangan bila QR tidak bisa dipindai
    public function index(): View
    {
        return view('cek-tiket.index');
    }

    public function cari(Request $request): RedirectResponse
    {
        $request->validate(['kode_booking' => 'required']);

        return redirect()->route('cek-tiket.show', strtoupper(trim($request->kode_booking)));
    }

    // halaman yang terbuka saat kru memindai QR code tiket
    public function show(string $kodeBooking): View|RedirectResponse
    {
        $reservasi = Reservasi::with(['jadwal.bus', 'jadwal.asal', 'jadwal.tujuan', 'kursi'])
            ->where('kode_booking', $kodeBooking)
            ->first();

        if (!$reservasi) {
            return redirect()->route('cek-tiket.index')->with('error', 'Tiket ' . $kodeBooking . ' tidak ditemukan');
        }

        return view('cek-tiket.show', compact('reservasi'));
    }

    // halaman yang terbuka saat kru memindai QR code tiket
    public function naik(string $kodeBooking): RedirectResponse
    {
        $reservasi = Reservasi::where('kode_booking', $kodeBooking)->firstOrFail();

        if ($reservasi->status !== 'lunas') {
            return back()->with('error', 'Tiket tidak bisa dipakai (status: ' . $reservasi->labelStatus()[0] . ')');
        }

        $reservasi->update(['status' => 'sudah_naik']);

        return back()->with('success', 'Penumpang ' . $reservasi->nama_penumpang . ' sudah naik');
    }
}
