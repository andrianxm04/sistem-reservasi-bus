{{-- rincian reservasi, dipakai di halaman konfirmasi, tiket, dan cek tiket --}}
@php [$label, $warna] = $reservasi->labelStatus(); @endphp

<div class="flex justify-between items-center">
    <div>
        <p class="text-xs text-base-content/60">Kode booking</p>
        <p class="text-2xl font-bold tracking-wider">{{ $reservasi->kode_booking }}</p>
    </div>
    <span class="badge {{ $warna }}">{{ $label }}</span>
</div>

<div class="grid grid-cols-2 gap-3 mt-4 text-sm">
    <div>
        <p class="text-base-content/60">Berangkat</p>
        <p class="font-semibold">{{ $reservasi->jadwal->asal->kota }} - {{ $reservasi->jadwal->asal->nama_terminal }}</p>
        <p>{{ $reservasi->jadwal->waktu_berangkat->translatedFormat('l, d F Y H:i') }}</p>
    </div>
    <div>
        <p class="text-base-content/60">Tiba</p>
        <p class="font-semibold">{{ $reservasi->jadwal->tujuan->kota }} - {{ $reservasi->jadwal->tujuan->nama_terminal }}</p>
        <p>{{ $reservasi->jadwal->waktu_tiba->translatedFormat('l, d F Y H:i') }}</p>
    </div>
    <div>
        <p class="text-base-content/60">Penumpang</p>
        <p class="font-semibold">{{ $reservasi->nama_penumpang }}</p>
        <p>{{ $reservasi->no_hp }}</p>
    </div>
    <div>
        <p class="text-base-content/60">Bus &amp; kursi</p>
        <p class="font-semibold">{{ $reservasi->jadwal->bus->kode_armada }} &middot; {{ $reservasi->jadwal->bus->namaKelas() }}</p>
        <p>Kursi {{ $reservasi->daftarKursi() }}</p>
    </div>
</div>

<p class="font-bold border-t mt-4 pt-3">Rincian Harga</p>
<div class="flex justify-between items-center">
    <span>Total ({{ $reservasi->kursi->count() }} kursi &times; Rp {{ number_format($reservasi->jadwal->harga, 0, ',', '.') }})</span>
    <span class="text-xl font-bold text-primary">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
</div>
