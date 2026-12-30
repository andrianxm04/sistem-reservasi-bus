@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')

@section('title', 'Cek Tiket')

@section('content')
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <form action="{{ route('cek-tiket.cari') }}" method="POST" class="card-body">
            @csrf
            <h1 class="text-2xl font-bold">Cek Tiket Penumpang</h1>
            <p class="text-sm text-base-content/70">Pindai QR code di tiket dengan kamera HP, atau ketik kode booking.</p>

            <input type="text" name="kode_booking" class="input w-full uppercase mt-2" placeholder="Contoh: KNT0001" required autofocus>
            <button class="btn btn-primary mt-2">Cek</button>
        </form>
    </div>
@endsection
