<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    // daftar status beserta label yang tampil di tab filter
    private const DAFTAR_STATUS = [
        'menunggu_konfirmasi' => 'Menunggu konfirmasi',
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'lunas' => 'Lunas',
        'sudah_naik' => 'Sudah naik',
        'dibatalkan' => 'Dibatalkan',
    ];

    // daftar semua reservasi, bisa disaring per status lewat ?status=
    public function index(Request $request): View
    {
        $status = array_key_exists($request->status, self::DAFTAR_STATUS) ? $request->status : null;

        $daftarReservasi = Reservasi::with(['jadwal.bus', 'jadwal.asal', 'jadwal.tujuan', 'kursi'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        // jumlah per status untuk angka di tab filter
        $jumlahPerStatus = Reservasi::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.reservasi.index', [
            'daftarReservasi' => $daftarReservasi,
            'jumlahPerStatus' => $jumlahPerStatus,
            'daftarStatus' => self::DAFTAR_STATUS,
            'statusAktif' => $status,
        ]);
    }

    // verifikasi pembayaran: menunggu konfirmasi menjadi lunas
    public function verifikasi(Reservasi $reservasi): RedirectResponse
    {
        if ($reservasi->status !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Reservasi ini tidak sedang menunggu konfirmasi');
        }

        $reservasi->update(['status' => 'lunas']);

        return back()->with('success', 'Pembayaran ' . $reservasi->kode_booking . ' diverifikasi');
    }

    // admin membatalkan reservasi yang belum lunas, misalnya bukti pembayaran tidak valid
    public function batal(Reservasi $reservasi): RedirectResponse
    {
        if (!in_array($reservasi->status, ['menunggu_pembayaran', 'menunggu_konfirmasi'], true)) {
            return back()->with('error', 'Reservasi yang sudah lunas tidak bisa dibatalkan');
        }

        $reservasi->kursi()->delete();
        $reservasi->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Reservasi ' . $reservasi->kode_booking . ' dibatalkan');
    }
}