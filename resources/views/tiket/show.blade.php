@extends(Auth::user()?->role === 'admin' ? 'layouts.admin' : 'layouts.app')

@section('title', 'Tiket ' . $reservasi->kode_booking)

@section('content')
    @php
        $lunas = in_array($reservasi->status, ['lunas', 'sudah_naik']);
        $admin = Auth::user()?->role === 'admin';
    @endphp

    <div class="max-w-2xl {{ $admin ? '' : 'mx-auto' }}">
        {{-- langkah dan judul hanya untuk pemesan, admin sudah punya judul di bar atas panel --}}
        @unless ($admin)
            @include('partials.langkah', ['langkah' => 3])

            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold">{{ $lunas ? 'E-Ticket Kanina Trans' : 'Reservasi Berhasil Dibuat' }}</h1>
                <p class="text-base-content/70">
                    {{ $lunas ? 'Tunjukkan QR code ini kepada kru saat naik bus.' : 'Ini tagihan Anda. E-ticket terbit setelah pembayaran diverifikasi admin.' }}
                </p>
            </div>
        @endunless

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                @include('partials.detail-reservasi')

                @if ($lunas)
                    <div class="flex flex-col items-center border-t border-base-300 mt-4 pt-4">
                        <img src="{{ $qrCode }}" alt="QR Code tiket" class="w-40">
                        <p class="text-xs text-base-content/60">Pindai untuk cek tiket</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex gap-2 mt-6 {{ $admin ? '' : 'justify-center' }}">
            @if ($lunas)
                <a href="{{ route('tiket.pdf', $reservasi->kode_booking) }}" target="_blank" class="btn btn-primary">Unduh tiket PDF</a>
            @endif

            @if ($admin)
                <a href="{{ route('admin.reservasi.index') }}" class="btn btn-garis">Kembali ke reservasi</a>
            @else
                <a href="{{ route('home') }}" class="btn btn-garis">Kembali ke beranda</a>
            @endif
        </div>
    </div>
@endsection