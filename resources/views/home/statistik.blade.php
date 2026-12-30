{{-- statistik armada dan rute, angka diambil dari database --}}
    <section class="mt-14 bg-secondary text-secondary-content rounded-box overflow-hidden">
        <div class="p-6 md:p-8 md:flex md:items-center md:justify-between gap-8">
            <div class="max-w-sm">
                <h2 class="text-xl font-bold">Menghubungkan {{ $statistik['kota'] }} kota di Pulau Jawa setiap hari</h2>
                <p class="text-sm text-white/75 mt-2">Berangkat dari garasi Brangsong, Kendal, dengan jadwal pagi dan malam.</p>
            </div>
            <dl class="mt-6 md:mt-0 grid grid-cols-2 md:grid-cols-4 gap-6 tabular-nums">
                @foreach ([
                    'armada' => 'unit armada',
                    'rute' => 'rute perjalanan',
                    'terminal' => 'terminal',
                    'kota' => 'kota terlayani',
                ] as $kunci => $teks)
                    <div class="border-l-2 border-accent pl-3">
                        <dt class="text-sm text-white/75">{{ $teks }}</dt>
                        <dd class="text-3xl font-extrabold">{{ $statistik[$kunci] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
        <div class="garis-livery"></div>
    </section>