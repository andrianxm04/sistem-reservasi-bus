@extends('layouts.app')

@section('title', 'Profil saya')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Profil saya</h1>
            <p class="text-sm text-base-content/60">Terdaftar sejak {{ $user->created_at->translatedFormat('d F Y') }}</p>
        </div>

        {{-- data akun --}}
        <form action="{{ route('profil.update') }}" method="POST" class="card bg-base-100 border border-base-300">
            @csrf
            @method('PUT')
            <div class="card-body">
                <h2 class="font-bold">Data akun</h2>

                <label class="font-semibold text-sm">Nama lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input w-full" required>
                @error('name') <p class="text-error text-sm">{{ $message }}</p> @enderror

                <label class="font-semibold text-sm mt-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input w-full" required>
                @error('email') <p class="text-error text-sm">{{ $message }}</p> @enderror

                <label class="font-semibold text-sm mt-2">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="input w-full" required>
                @error('no_hp') <p class="text-error text-sm">{{ $message }}</p> @enderror

                <div class="card-actions justify-end mt-2">
                    <button class="btn btn-primary">Simpan perubahan</button>
                </div>
            </div>
        </form>

        {{-- ganti password --}}
        <form action="{{ route('profil.password') }}" method="POST" class="card bg-base-100 border border-base-300">
            @csrf
            @method('PUT')
            <div class="card-body">
                <h2 class="font-bold">Ganti password</h2>

                <label class="font-semibold text-sm">Password lama</label>
                <input type="password" name="password_lama" class="input w-full" required>
                @error('password_lama') <p class="text-error text-sm">{{ $message }}</p> @enderror

                <label class="font-semibold text-sm mt-2">Password baru (minimal 8 karakter)</label>
                <input type="password" name="password" class="input w-full" required>
                @error('password') <p class="text-error text-sm">{{ $message }}</p> @enderror

                <label class="font-semibold text-sm mt-2">Ulangi password baru</label>
                <input type="password" name="password_confirmation" class="input w-full" required>

                <div class="card-actions justify-end mt-2">
                    <button class="btn btn-secondary">Ganti password</button>
                </div>
            </div>
        </form>

        {{-- hapus akun: hanya untuk pengguna --}}
        @if ($user->role === 'pengguna')
            <form action="{{ route('profil.destroy') }}" method="POST"
                  class="card bg-base-100 border border-error/40 form-konfirmasi"
                  data-pesan="Akun akan dihapus permanen dan tidak bisa dikembalikan">
                @csrf
                @method('DELETE')
                <div class="card-body">
                    <h2 class="font-bold text-error">Hapus akun</h2>
                    <p class="text-sm text-base-content/70">
                        Akun yang sudah punya riwayat reservasi tidak bisa dihapus, karena data transaksi harus tetap tersimpan.
                    </p>

                    <label class="font-semibold text-sm mt-2">Masukkan password untuk konfirmasi</label>
                    <input type="password" name="password_hapus" class="input w-full" required>
                    @error('password_hapus') <p class="text-error text-sm">{{ $message }}</p> @enderror

                    <div class="card-actions justify-end mt-2">
                        <button class="btn btn-error btn-outline">Hapus akun saya</button>
                    </div>
                </div>
            </form>
        @endif
    </div>
@endsection