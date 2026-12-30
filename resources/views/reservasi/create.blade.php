@extends('layouts.app')

@section('title', 'Reservasi')

@section('content')
    @include('partials.langkah', ['langkah' => 1])

    <h1 class="text-2xl font-bold mb-1">Reservasi Tiket</h1>
    <p class="mb-6 text-base-content/70">{{ $jadwalDipilih->asal->kota }} &rarr; {{ $jadwalDipilih->tujuan->kota }}</p>

    {{-- tampilan langkah 1 pilih tanggal dan waktu keberangkatan --}}
    <div class="card bg-base-100 shadow-sm mb-6">
        <div class="card-body">
            <h2 class="font-bold">1. Tanggal dan waktu keberangkatan</h2>

            <form action="{{ route('reservasi.create') }}" method="GET" id="formTanggal">
                <input type="hidden" name="jadwal" value="{{ $jadwalDipilih->id }}">
                <input type="text" name="tanggal" value="{{ $tanggal }}" class="input w-full md:w-64 pilih-tanggal">
            </form>

            <div class="flex flex-wrap gap-2 mt-2">
                @forelse ($pilihanWaktu as $waktu)
                    <a href="{{ route('reservasi.create', ['jadwal' => $waktu->id, 'tanggal' => $tanggal]) }}"
                       class="btn {{ $waktu->id === $jadwalDipilih->id ? 'btn-primary' : 'btn-outline' }}">
                        {{ $waktu->waktu_berangkat->format('H:i') }} &middot; {{ $waktu->bus->namaKelas() }}
                        &middot; Rp {{ number_format($waktu->harga, 0, ',', '.') }}
                    </a>
                @empty
                    <p class="text-error">Tidak ada jadwal pada tanggal ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if ($pilihanWaktu->isNotEmpty())
        <form action="{{ route('reservasi.store') }}" method="POST" class="grid md:grid-cols-3 gap-6">
            @csrf
            <input type="hidden" name="jadwal_id" value="{{ $jadwalDipilih->id }}">

            {{-- tampilan langkah 2: pilih kursi --}}
            <div class="card bg-base-100 shadow-sm md:col-span-2">
                <div class="card-body">
                    <h2 class="font-bold">2. Pilih kursi (maks. 4)</h2>
                    <p class="text-sm text-base-content/60">
                        {{ $jadwalDipilih->bus->kode_armada }} &middot; {{ $jadwalDipilih->bus->namaKelas() }}
                    </p>

                    <div class="flex gap-4 text-sm my-2">
                        <span><span class="inline-block w-4 h-4 border rounded align-middle"></span> Tersedia</span>
                        <span><span class="inline-block w-4 h-4 bg-primary rounded align-middle"></span> Dipilih</span>
                        <span><span class="inline-block w-4 h-4 bg-base-300 rounded align-middle"></span> Terisi</span>
                    </div>

                    @php
                        [$kiri, $kanan] = $jadwalDipilih->bus->susunanKursi();
                        $kursiPerBaris = $kiri + $kanan;
                    @endphp

                    {{-- Denah kursi: kiri | lorong | kanan --}}
                    <div class="mx-auto space-y-2">
                        @foreach (array_chunk(range(1, $jadwalDipilih->bus->kapasitas), $kursiPerBaris) as $baris)
                            <div class="flex gap-2">
                                @foreach ($baris as $urutan => $nomor)
                                    @if ($urutan === $kiri)
                                        <div class="w-8"></div>
                                    @endif

                                    @php
                                        $terisi = in_array($nomor, $kursiTerisi);
                                        $label = $jadwalDipilih->bus->labelKursi($nomor);
                                    @endphp
                                    <label>
                                        <input type="checkbox" name="kursi[]" value="{{ $nomor }}" data-label="{{ $label }}"
                                               class="hidden peer pilih-kursi"
                                               @disabled($terisi) @checked(in_array($nomor, old('kursi', [])))>
                                        <span class="w-11 h-11 flex items-center justify-center rounded-lg border text-sm cursor-pointer
                                                     peer-checked:bg-primary peer-checked:text-primary-content
                                                     peer-disabled:bg-base-300 peer-disabled:cursor-not-allowed peer-disabled:text-base-content/40">
                                            {{ $label }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    @error('kursi') <p class="text-error text-sm mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- tampilan langkah 3: biodata pemesan --}}
            <div class="card bg-base-100 shadow-sm h-fit">
                <div class="card-body">
                    <h2 class="font-bold">3. Biodata penumpang</h2>

                    <label class="font-semibold text-sm">Nama penumpang</label>
                    <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang', auth()->user()->name) }}" class="input w-full" required>
                    @error('nama_penumpang') <p class="text-error text-sm">{{ $message }}</p> @enderror

                    <label class="font-semibold text-sm mt-2">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" class="input w-full" required>
                    @error('no_hp') <p class="text-error text-sm">{{ $message }}</p> @enderror

                    <div class="divider my-2"></div>

                    <h2 class="font-bold">Rincian Harga</h2>
                    <p class="text-sm">{{ $jadwalDipilih->bus->namaKelas() }}</p>
                    <div class="flex justify-between text-sm">
                        <span>Kursi <span id="teksKursi" class="font-semibold">-</span></span>
                        <span>Rp {{ number_format($jadwalDipilih->harga, 0, ',', '.') }} &times; <span id="teksJumlah">0</span></span>
                    </div>
                    <div class="flex justify-between text-lg border-t pt-2 mt-1">
                        <span>Total</span>
                        <span id="teksTotal" class="font-bold text-primary">Rp 0</span>
                    </div>

                    <button class="btn btn-primary mt-2">Lanjut ke Konfirmasi</button>
                </div>
            </div>
        </form>
    @endif
@endsection

@push('scripts')
    <script>
        const harga = {{ $jadwalDipilih->harga }};

        // ganti tanggal = muat ulang halaman dengan pilihan waktu di tanggal tersebut
        flatpickr('.pilih-tanggal', {
            locale: 'id', minDate: 'today', dateFormat: 'Y-m-d', altInput: true, altFormat: 'd F Y',
            onChange: () => document.getElementById('formTanggal').submit(),
        });

        // hitung total setiap kali kursi dipilih, maksimal 4 kursi
        $('.pilih-kursi').on('change', function () {
            const dipilih = $('.pilih-kursi:checked');

            if (dipilih.length > 4) {
                this.checked = false;
                Swal.fire({ icon: 'info', text: 'Maksimal 4 kursi dalam satu reservasi' });
                return;
            }

            const label = dipilih.map((i, el) => $(el).data('label')).get();
            $('#teksKursi').text(label.length ? label.join(', ') : '-');
            $('#teksJumlah').text(label.length);
            $('#teksTotal').text('Rp ' + (harga * label.length).toLocaleString('id-ID'));
        }).first().trigger('change');
    </script>
@endpush
