{{-- cara pesan: urutan langkah dari cari sampai naik bus --}}
    <section class="mt-14">
        <h2 class="text-xl font-bold">Cara pesan</h2>
        <ol class="mt-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['Cari jadwal', 'Pilih kota atau terminal asal, tujuan, dan tanggal berangkat.'],
                ['Pilih kursi', 'Klik kursi kosong di denah, maksimal 4 kursi, lalu isi biodata.'],
                ['Bayar', 'Transfer bank atau e-wallet, lalu unggah bukti pembayaran.'],
                ['Naik bus', 'Setelah diverifikasi, tunjukkan QR di e-ticket kepada kru.'],
            ] as $nomor => [$judul, $isi])
                <li class="border-t-2 border-secondary pt-3">
                    <p class="text-sm font-bold text-primary">Langkah {{ $nomor + 1 }}</p>
                    <p class="font-bold mt-1">{{ $judul }}</p>
                    <p class="text-sm text-base-content/70 mt-1">{{ $isi }}</p>
                </li>
            @endforeach
        </ol>
    </section>