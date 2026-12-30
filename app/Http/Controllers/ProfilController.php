<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    // halaman profil: data akun, ganti password, hapus akun
    public function show(Request $request): View
    {
        return view('profil.show', ['user' => $request->user()]);
    }

    // ubah nama, email, dan no hp
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $dataBaru = $request->validate([
            'name' => 'required|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'required|max:15',
        ]);

        $user->update($dataBaru);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    // ganti password, wajib memasukkan password lama
    public function password(Request $request): RedirectResponse
    {
        $request->validate([
            'password_lama' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ], [
            'password_lama.current_password' => 'Password lama salah',
        ]);

        $request->user()->update(['password' => $request->password]);

        return back()->with('success', 'Password berhasil diganti');
    }

    // hapus akun: hanya pengguna, konfirmasi password, dan belum punya riwayat reservasi
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'pengguna') {
            return back()->with('error', 'Akun admin dan kru tidak bisa dihapus dari halaman ini');
        }

        $request->validate(['password_hapus' => 'required|current_password'], [
            'password_hapus.current_password' => 'Password salah, akun tidak dihapus',
        ]);

        if (Reservasi::where('user_id', $user->id)->exists()) {
            $pesan = 'Akun yang sudah punya riwayat reservasi tidak bisa dihapus, karena data transaksi harus tetap tersimpan';

            return back()->with('error', $pesan);
        }

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Akun berhasil dihapus');
    }
}