@extends('layouts.app')

@section('title', 'Konfirmasi Pemesanan')

@section('content')
    @include('partials.langkah', ['langkah' => 2])
    <h1 class="text-2xl font-bold mb-6">Konfirmasi Pemesanan</h1>

    <div class="grid md:grid-cols-5 gap-6">
        <div class="card bg-base-100 shadow-sm md:col-span-3">
            <div class="card-body">
                @include('partials.detail-reservasi')
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm md:col-span-2 h-fit">
            <div class="card-body">
                @if ($reservasi->status === 'menunggu_pembayaran')
                    <h2 class="font-bold">Pembayaran</h2>
                    <p class="text-sm">Transfer sebesar <b>Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</b> ke:</p>
                    <ul class="text-sm list-disc ml-5">
                        <li>Bank BRI 0123-01-000123-30 a.n. PT Kanina Transportasi Nusantara</li>
                        <li>DANA / OVO 0812-3456-7890 a.n. Kanina Trans</li>
                    </ul>

                    <form action="{{ route('reservasi.bayar', $reservasi->kode_booking) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                        @csrf
                        <label class="font-semibold text-sm">Metode pembayaran</label>
                        <select name="metode_pembayaran" class="select w-full" required>
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="e_wallet">E-Wallet</option>
                        </select>

                        <label class="font-semibold text-sm mt-2 block">Bukti pembayaran (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" name="bukti_pembayaran" accept="image/*" class="file-input w-full" required>
                        @error('bukti_pembayaran') <p class="text-error text-sm">{{ $message }}</p> @enderror

                        <button class="btn btn-primary w-full mt-4">Kirim Bukti Pembayaran</button>
                    </form>

                    <form action="{{ route('reservasi.batal', $reservasi->kode_booking) }}" method="POST"
                          class="form-konfirmasi" data-pesan="Reservasi {{ $reservasi->kode_booking }} akan dibatalkan">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-ghost text-error w-full">Batalkan Reservasi</button>
                    </form>
                @else
                    <p>Pembayaran sudah dikirim.</p>
                    <a href="{{ route('tiket.show', $reservasi->kode_booking) }}" class="btn btn-primary">Lihat Tiket</a>
                @endif
            </div>
        </div>
    </div>
@endsection
