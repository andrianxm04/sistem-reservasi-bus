<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Dompdf\Dompdf;
use Endroid\QrCode\Builder\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TiketController extends Controller
{
    // menu tiket saya: daftar semua reservasi milik pengguna
    public function index(): View
    {
        $daftarReservasi = Reservasi::with(['jadwal.bus','jadwal.asal', 'jadwal.tujuan', 'kursi'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('tiket.index', compact('daftarReservasi'));
    }

    // form cetak tiket untuk tamu tanpa login: kode booking + email atau no HP
    public function formCetak(): View
    {
        return view('tiket.cetak');
    }

    public function cetak(Request $request): RedirectResponse
    {
        $request->validate([
            'kode_booking' => 'required',
            'kontak' => 'required',
        ]);

        $kontak = trim($request->kontak);

        $reservasi = Reservasi::where('kode_booking', strtoupper(trim($request->kode_booking)))
            ->where(function ($query) use ($kontak) {
                $query->where('no_hp', $kontak)
                    ->orWhereHas('user', fn ($user) => $user->where('email', $kontak));
            })
            ->first();

        if (!$reservasi) {
            return back()->withInput()->with('error', 'Tiket tidak ditemukan. Periksa kode booking dan email / no. HP');
        }

        // kode booking disimpan di session, tanda tamu ini boleh membuka tiketnya
        Session::push('tiket_tamu', $reservasi->kode_booking);

        return redirect()->route('tiket.show', $reservasi->kode_booking);
    }

    // halaman berhasil reservasi : tagihan bila belum lunas, e-ticket dengan QR bila sudah lunas.
    public function show(Reservasi $reservasi): View
    {
        $this->cekAksesTiket($reservasi);
        $reservasi->load(['jadwal.bus', 'jadwal.asal', 'jadwal.tujuan', 'kursi']);
        $qrCode = $this->buatQrCode($reservasi);

        return view('tiket.show', compact('reservasi', 'qrCode'));
    }
    
    // mengubah e-ticket menjadi file PDF ukuran kecil memakai library Dompdf.
    public function pdf(Reservasi $reservasi): Response|RedirectResponse
    {
        $this->cekAksesTiket($reservasi);

        if (!in_array($reservasi->status, ['lunas', 'sudah_naik'], true)) {
            return back()->with('error', 'Tiket PDF tersedia setelah pembayaran lunas');
        }

        $reservasi->load(['jadwal.bus', 'jadwal.asal', 'jadwal.tujuan', 'kursi']);
        $qrCode = $this->buatQrCode($reservasi);

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('tiket.pdf', compact('reservasi', 'qrCode'))->render());
        $dompdf->setPaper([0, 0, 227, 400]); // sekitar 8 x 14 cm
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="tiket-' . $reservasi->kode_booking . '.pdf"',
        ]);
    }

    // QR code berisi link halaman cek tiket untuk kru.
    private function buatQrCode(Reservasi $reservasi): string
    {
        $linkCekTiket = route('cek-tiket.show', $reservasi->kode_booking);

        return (new Builder(data: $linkCekTiket, size: 160, margin: 5))->build()->getDataUri();
    }

    
    // tiket boleh dibuka oleh pemiliknya, admin, atau tamu yang sudah lolos cetak tiket.
    
    private function cekAksesTiket(Reservasi $reservasi): void
    {
        $user = Auth::user();
        $pemilikAtauAdmin = Auth::user() && ((int) $reservasi->user_id === (int) $user->id || $user->role === 'admin');
        $tamuTerverifikasi = in_array($reservasi->kode_booking, Session::get('tiket_tamu', []), true);

        if (!$pemilikAtauAdmin && !$tamuTerverifikasi) {
            abort(403, 'Ini bukan tiket Anda');
        }
    }
}