@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <form action="{{ route('register') }}" method="POST" class="card-body">
            @csrf
            <h1 class="text-2xl font-bold text-center mb-2">Daftar Akun</h1>

            <label class="font-semibold">Nama lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" class="input w-full" required>
            @error('name') <p class="text-error text-sm">{{ $message }}</p> @enderror

            <label class="font-semibold mt-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="input w-full" required>
            @error('email') <p class="text-error text-sm">{{ $message }}</p> @enderror

            <label class="font-semibold mt-2">No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="input w-full" required>
            @error('no_hp') <p class="text-error text-sm">{{ $message }}</p> @enderror

            <label class="font-semibold mt-2">Password</label>
            <input type="password" name="password" class="input w-full" required>
            @error('password') <p class="text-error text-sm">{{ $message }}</p> @enderror

            <label class="font-semibold mt-2">Ulangi password</label>
            <input type="password" name="password_confirmation" class="input w-full" required>

            <button class="btn btn-primary mt-4">Daftar</button>
            <p class="text-center text-sm mt-2">Sudah punya akun? <a href="{{ route('login') }}" class="link link-primary">Masuk</a></p>
        </form>
    </div>
@endsection
