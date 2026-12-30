@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $persenTerisi = $ringkasan['kapasitas'] ? round($ringkasan['penumpang'] / $ringkasan['kapasitas'] * 100) : 0;
    @endphp

    {{-- ringkasan hari ini: satu strip, dipisah garis --}}
    <section class="bg-base-100 border border-base-300 rounded-box grid sm:grid-cols-2 xl:grid-cols-4 divide-y sm:divide-y-0 xl:divide-x divide-base-300">
        <div class="p-5">
            <p class="text-sm text-base-content/60">Keberangkatan hari ini</p>
            <p class="text-3xl font-extrabold tabular-nums mt-1">{{ $ringkasan['keberangkatan'] }}</p>
            <p class="text-sm text-base-content/60">bus berangkat dari semua terminal</p>
        </div>

        <div class="p-5 sm:border-l xl:border-l-0 border-base-300">
            <p class="text-sm text-base-content/60">Penumpang hari ini</p>
            <p class="text-3xl font-extrabold tabular-nums mt-1">{{ number_format($ringkasan['penumpang'], 0, ',', '.') }}</p>
            <div class="mt-2 h-1.5 bg-base-200 rounded-full overflow-hidden">
                <div class="h-full bg-secondary" style="width: {{ $persenTerisi }}%"></div>
            </div>
            <p class="text-sm text-base-content/60 mt-1 tabular-nums">
                {{ $persenTerisi }}% dari {{ number_format($ringkasan['kapasitas'], 0, ',', '.') }} kursi terisi
            </p>
        </div>

        <div class="p-5">
            <p class="text-sm text-base-content/60">Pembayaran perlu dicek</p>
            <p class="text-3xl font-extrabold tabular-nums mt-1 {{ $ringkasan['perluVerifikasi'] ? 'text-primary' : '' }}">
                {{ $ringkasan['perluVerifikasi'] }}
            </p>
            <a href="{{ route('admin.reservasi.index', ['status' => 'menunggu_konfirmasi']) }}"
               class="text-sm font-semibold text-secondary hover:underline">Buka daftar verifikasi</a>
        </div>

        <div class="p-5 sm:border-l xl:border-l-0 border-base-300">
            <p class="text-sm text-base-content/60">Pendapatan tiket lunas</p>
            <p class="text-2xl font-extrabold tabular-nums mt-2">Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</p>
            <p class="text-sm text-base-content/60">total seluruh reservasi lunas</p>
        </div>
    </section>

    <div class="grid xl:grid-cols-[3fr_2fr] gap-6 mt-6 items-start">
        {{-- pembayaran yang menunggu verifikasi --}}
        <section class="bg-base-100 border border-base-300 rounded-box">
            <div class="flex items-center justify-between px-5 py-4 border-b border-base-300">
                <h2 class="font-bold">Menunggu verifikasi pembayaran</h2>
                <a href="{{ route('admin.reservasi.index', ['status' => 'menunggu_konfirmasi']) }}"
                   class="text-sm font-semibold text-secondary hover:underline whitespace-nowrap">Lihat semua</a>
            </div>

            <ul class="divide-y divide-base-300">
                @forelse ($perluVerifikasi as $reservasi)
                    <li class="px-5 py-4 flex flex-wrap items-center gap-x-4 gap-y-2">
                        <div class="min-w-0 basis-full sm:basis-0 sm:flex-1">
                            <p class="font-semibold">
                                {{ $reservasi->nama_penumpang }}
                                <span class="text-sm font-normal text-base-content/60 ml-1">{{ $reservasi->kode_booking }}</span>
                            </p>
                            <p class="text-sm text-base-content/70">
                                {{ $reservasi->jadwal->asal->kota }} – {{ $reservasi->jadwal->tujuan->kota }},
                                {{ $reservasi->jadwal->waktu_berangkat->translatedFormat('d M H:i') }},
                                kursi {{ $reservasi->daftarKursi() }}
                            </p>
                        </div>

                        <p class="font-bold tabular-nums sm:ml-auto">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>

                        <div class="flex gap-2">
                            @if ($reservasi->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $reservasi->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-ghost">Bukti</a>
                            @endif
                            <form action="{{ route('admin.reservasi.verifikasi', $reservasi) }}" method="POST"
                                  class="form-konfirmasi" data-pesan="Pembayaran {{ $reservasi->kode_booking }} akan ditandai lunas">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-secondary">Verifikasi</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-base-content/60">Semua pembayaran sudah diperiksa.</li>
                @endforelse
            </ul>
        </section>

        {{-- papan keberangkatan berikutnya --}}
        <section class="bg-base-100 border border-base-300 rounded-box">
            <div class="flex items-center justify-between px-5 py-4 border-b border-base-300">
                <h2 class="font-bold">Keberangkatan berikutnya</h2>
                <a href="{{ route('admin.jadwal.index') }}" class="text-sm font-semibold text-secondary hover:underline whitespace-nowrap">Semua jadwal</a>
            </div>

            <ul class="divide-y divide-base-300">
                @foreach ($keberangkatanBerikutnya as $jadwal)
                    @php $terisi = round($jadwal->kursi_count / $jadwal->bus->kapasitas * 100); @endphp
                    <li class="px-5 py-3 grid grid-cols-[4rem_1fr_auto] items-center gap-3">
                        <p class="text-lg font-bold tabular-nums">{{ $jadwal->waktu_berangkat->format('H:i') }}</p>
                        <div class="min-w-0">
                            <p class="font-semibold truncate">{{ $jadwal->asal->kota }} – {{ $jadwal->tujuan->kota }}</p>
                            <p class="text-xs text-base-content/60 truncate">
                                {{ $jadwal->bus->kode_armada }}, {{ $jadwal->bus->namaKelas() }}, {{ $jadwal->asal->nama_terminal }}
                            </p>
                        </div>
                        <div class="w-20 text-right">
                            <p class="text-sm font-semibold tabular-nums">{{ $jadwal->kursi_count }}/{{ $jadwal->bus->kapasitas }}</p>
                            <div class="mt-1 h-1 bg-base-200 rounded-full overflow-hidden">
                                <div class="h-full {{ $terisi >= 80 ? 'bg-primary' : 'bg-secondary' }}" style="width: {{ $terisi }}%"></div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection