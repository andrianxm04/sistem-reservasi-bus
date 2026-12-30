<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // mencocokkan email dan password, lalu mengarahkan sesuai role
    public function login(Request $request): RedirectResponse
    {
        $dataLogin = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($dataLogin)) {
            return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kru' => redirect()->route('cek-tiket.index'),
            default => redirect()->intended(route('home')),
        };
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    // registrasi akun pengguna baru, lalu langsung login
    public function register(Request $request): RedirectResponse
    {
        $dataBaru = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'no_hp' => 'required|max:15',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create($dataBaru + ['role' => 'pengguna']);
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $user->name);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
