<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Jadwal;
use App\Models\Terminal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    // list jadwal dengan tombol tambah, edit, dan hapus
    public function index(): View
    {
        $daftarJadwal = Jadwal::with(['bus', 'asal', 'tujuan'])->withCount('kursi')->orderBy('waktu_berangkat')->get();

        return view('admin.jadwal.index', compact('daftarJadwal'));
    }

    // form tambah jadwal
    public function create(): View
    {
        return view('admin.jadwal.form', $this->dataForm(new Jadwal()));
    }

    public function store(Request $request): RedirectResponse
    {
        Jadwal::create($this->validasi($request));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('admin.jadwal.form', $this->dataForm($jadwal));
    }

    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($this->validasi($request));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diubah');
    }

    // jadwal yang sudah memiliki reservasi tidak boleh dihapus
    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        if ($jadwal->reservasi()->exists()) {
            return back()->with('error', 'Jadwal tidak bisa dihapus karena sudah ada reservasi');
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus');
    }

    // aturan validasi untuk tambah dan ubah
    private function validasi(Request $request): array
    {
        return $request->validate([
            'bus_id' => 'required|exists:bus,id',
            'asal_id' => 'required|exists:terminal,id',
            'tujuan_id' => 'required|exists:terminal,id|different:asal_id',
            'waktu_berangkat' => 'required|date',
            'waktu_tiba' => 'required|date|after:waktu_berangkat',
            'harga' => 'required|integer|min:0',
        ], [
            'tujuan_id.different' => 'Terminal tujuan harus berbeda dengan terminal asal',
            'waktu_tiba.after' => 'Waktu tiba harus setelah waktu berangkat',
        ]);
    }

    private function dataForm(Jadwal $jadwal): array
    {
        return [
            'jadwal' => $jadwal,
            'daftarBus' => Bus::orderBy('kode_armada')->get(),
            'daftarTerminal' => Terminal::orderBy('kota')->get(),
        ];
    }
}
