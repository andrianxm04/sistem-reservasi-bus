{{-- banner: judul, form pencarian, dan rute yang sering dipesan --}}
    <section class="bg-secondary text-secondary-content">
        <div class="max-w-6xl mx-auto px-4 pt-10 pb-8">
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight max-w-2xl text-balance">
                Pesan tiket bus Kanina Trans dari rumah
            </h1>
            <p class="mt-2 text-white/80 max-w-xl">
                Pilih rute dan kursi, bayar, lalu tunjukkan e-ticket ke kru saat naik.
            </p>

            <form action="{{ route('home') }}" method="GET" class="bar-cari mt-6">
                {{-- tombol pilih asal dan tujuan (lewat popup) --}}
                @foreach (['Asal' => 'Dari', 'Tujuan' => 'Ke'] as $jenis => $judul)
                    <input type="hidden" name="{{ strtolower($jenis) }}" id="input{{ $jenis }}"
                           value="{{ request(strtolower($jenis)) }}">
                    <button type="button" class="bagian pilih-lokasi hover:bg-base-200" data-jenis="{{ $jenis }}">
                        <svg class="w-6 h-6 shrink-0 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.8" aria-hidden="true">
                            <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"/>
                            <circle cx="12" cy="11" r="2.2"/>
                        </svg>
                        <span class="min-w-0">
                            <span class="judul-bagian">{{ $judul }}</span>
                            <span id="label{{ $jenis }}" class="isi-bagian">
                                {{ request(strtolower($jenis)) ?: 'Pilih kota atau terminal' }}
                            </span>
                        </span>
                    </button>
                @endforeach

                {{-- tanggal: dipilih dari kalender, tidak diketik --}}
                <div class="bagian">
                    <svg class="w-6 h-6 shrink-0 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="1.8" aria-hidden="true">
                        <rect x="3.5" y="5" width="17" height="15" rx="2"/>
                        <path d="M3.5 10h17M8 3v4M16 3v4"/>
                    </svg>
                    <label class="min-w-0 flex-1 cursor-pointer">
                        <span class="judul-bagian">Tanggal berangkat</span>
                        <input type="text" name="tanggal" id="inputTanggal" value="{{ request('tanggal') }}">
                    </label>
                    <div class="flex gap-1">
                        <button type="button" class="btn btn-xs btn-ghost bg-base-200" data-hari="0">Hari ini</button>
                        <button type="button" class="btn btn-xs btn-ghost bg-base-200" data-hari="1">Besok</button>
                    </div>
                </div>

                <div class="p-2">
                    <button class="btn btn-primary w-full md:h-full px-8">Cari jadwal</button>
                </div>
            </form>

            {{-- rute yang sering dipesan: sekali klik langsung mencari --}}
            <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-white/70">Sering dipesan:</span>
                                @foreach ([['Jakarta', 'Kendal'], ['Jakarta', 'Semarang'], ['Jakarta', 'Surabaya'], ['Bandung', 'Malang']] as [$dari, $ke])
                    <a href="{{ route('home', ['asal' => $dari, 'tujuan' => $ke]) }}"
                       class="px-3 py-1 rounded-full border border-white/30 hover:bg-white hover:text-secondary transition-colors">
                        {{ $dari }} – {{ $ke }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="garis-livery"></div>
    </section>