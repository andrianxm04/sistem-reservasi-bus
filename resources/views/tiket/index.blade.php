@extends('layouts.app')

@section('title', 'Tiket Saya')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Tiket Saya</h1>

    <div class="space-y-3">
        @forelse ($daftarReservasi as $reservasi)
            @php [$label, $warna] = $reservasi->labelStatus(); @endphp
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body flex-row items-center justify-between py-4">
                    <div>
                        <p class="font-bold">{{ $reservasi->kode_booking }}
                            <span class="badge {{ $warna }} badge-sm ml-2">{{ $label }}</span>
                        </p>
                        <p class="text-sm">{{ $reservasi->jadwal->asal->kota }} &rarr; {{ $reservasi->jadwal->tujuan->kota }}
                            &middot; {{ $reservasi->jadwal->waktu_berangkat->translatedFormat('d M Y H:i') }}
                            &middot; Kursi {{ $reservasi->daftarKursi() ?: '-' }}</p>
                    </div>

                    @if ($reservasi->status === 'menunggu_pembayaran')
                        <a href="{{ route('reservasi.konfirmasi', $reservasi->kode_booking) }}" class="btn btn-primary btn-sm">Bayar</a>
                    @elseif ($reservasi->status !== 'dibatalkan')
                        <a href="{{ route('tiket.show', $reservasi->kode_booking) }}" class="btn btn-outline btn-sm">Lihat</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="alert">Belum ada reservasi. <a href="{{ route('home') }}" class="link link-primary">Cari jadwal</a></div>
        @endforelse
    </div>
@endsection
