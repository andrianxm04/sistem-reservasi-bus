@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')

@section('title', 'Cek Tiket ' . $reservasi->kode_booking)

@section('content')
    <div class="max-w-2xl mx-auto">
        @if ($reservasi->status === 'lunas')
            <div class="alert alert-success mb-4">Tiket valid. Penumpang boleh naik.</div>
        @elseif ($reservasi->status === 'sudah_naik')
            <div class="alert alert-warning mb-4">Tiket ini sudah digunakan.</div>
        @else
            <div class="alert alert-error mb-4">Tiket tidak valid ({{ $reservasi->labelStatus()[0] }}).</div>
        @endif

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                @include('partials.detail-reservasi')

                @if ($reservasi->status === 'lunas')
                    <form action="{{ route('cek-tiket.naik', $reservasi->kode_booking) }}" method="POST"
                        class="form-konfirmasi mt-4" data-pesan="Tandai {{ $reservasi->nama_penumpang }} sudah naik?">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-secondary w-full">Tandai sudah naik</button>
                    </form>
                @endif
            </div>
        </div>

        <a href="{{ route('cek-tiket.index') }}" class="btn btn-garis mt-4">Cek tiket lain</a>
    </div>
@endsection
