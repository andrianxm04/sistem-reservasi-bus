@extends('layouts.app')

@section('title', 'Jadwal saya')

@section('content')
    <h1 class="text-2xl font-bold">Jadwal saya</h1>

    @if (!$bus)
        <div class="mt-4 bg-base-100 border border-base-300 rounded-box p-6">
            Akun ini belum terhubung dengan unit armada. Hubungi admin.
        </div>
    @else
        {{-- data unit armada --}}
        <p class="text-base-content/70 mt-1">
            Unit {{ $bus->kode_armada }} &middot; {{ $bus->namaKelas() }} &middot; {{ $bus->plat_nomor }} &middot; {{ $bus->kapasitas }} kursi
        </p>

        {{-- jadwal dikelompokkan per tanggal berangkat --}}
        @forelse ($daftarJadwal->groupBy(fn ($jadwal) => $jadwal->waktu_berangkat->toDateString()) as $tanggal => $jadwalHariIni)
            <h2 class="font-bold mt-8 mb-3">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</h2>

            <div class="space-y-3">
                @foreach ($jadwalHariIni as $jadwal)
                    <div class="bg-base-100 border border-base-300 rounded-box p-5 grid md:grid-cols-[1fr_auto] gap-3 items-center">
                        <div class="flex items-center gap-3 tabular-nums">
                            <div>
                                <p class="text-xl font-bold">{{ $jadwal->waktu_berangkat->format('H:i') }}</p>
                                <p class="text-sm text-base-content/70">{{ $jadwal->asal->nama_terminal }}, {{ $jadwal->asal->kota }}</p>
                            </div>
                            <div class="flex-1 flex items-center gap-2 text-xs text-base-content/60 whitespace-nowrap">
                                <span class="flex-1 border-t border-base-300"></span>
                                {{ $jadwal->durasi() }}
                                <span class="flex-1 border-t border-base-300"></span>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold">{{ $jadwal->waktu_tiba->format('H:i') }}</p>
                                <p class="text-sm text-base-content/70">{{ $jadwal->tujuan->nama_terminal }}, {{ $jadwal->tujuan->kota }}</p>
                            </div>
                        </div>

                        <p class="text-sm md:text-right">
                            <span class="font-bold">{{ $jadwal->kursi_count }}</span> dari {{ $bus->kapasitas }} kursi terisi
                        </p>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="mt-4 bg-base-100 border border-base-300 rounded-box p-6">Belum ada jadwal untuk unit ini.</div>
        @endforelse
    @endif
@endsection