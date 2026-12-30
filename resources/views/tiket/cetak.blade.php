@extends('layouts.app')

@section('title', 'Cetak Tiket')

@section('content')
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <form action="{{ route('tiket.cetak') }}" method="POST" class="card-body">
            @csrf
            <h1 class="text-2xl font-bold">Cetak Tiket</h1>
            <p class="text-sm text-base-content/70">Lihat dan cetak tiket tanpa login, cukup dengan kode booking.</p>

            <label class="font-semibold mt-2">Kode booking</label>
            <input type="text" name="kode_booking" value="{{ old('kode_booking') }}" class="input w-full uppercase"
                   placeholder="Contoh: KNT0001" required autofocus>

            <label class="font-semibold mt-2">Email pemesan atau no. HP penumpang</label>
            <input type="text" name="kontak" value="{{ old('kontak') }}" class="input w-full" required>

            <button class="btn btn-primary mt-4">Tampilkan Tiket</button>
        </form>
    </div>
@endsection