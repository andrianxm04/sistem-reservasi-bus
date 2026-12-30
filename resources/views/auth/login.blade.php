@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <form action="{{ route('login') }}" method="POST" class="card-body">
            @csrf
            <h1 class="text-2xl font-bold text-center">Masuk</h1>
            <p class="text-center text-sm text-base-content/60 mb-2">Untuk pengguna, kru, dan admin</p>

            <label class="font-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="input w-full" required autofocus>

            <label class="font-semibold mt-2">Password</label>
            <input type="password" name="password" class="input w-full" required>

            @error('email')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <button class="btn btn-primary mt-4">Masuk</button>
            <p class="text-center text-sm mt-2">Belum punya akun? <a href="{{ route('register') }}" class="link link-primary">Daftar</a></p>
        </form>
    </div>
@endsection
