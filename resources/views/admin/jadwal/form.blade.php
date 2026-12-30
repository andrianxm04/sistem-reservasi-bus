@extends('layouts.admin')

@php $modeEdit = $jadwal->exists; @endphp

@section('title', $modeEdit ? 'Edit Jadwal' : 'Tambah Jadwal')

@section('content')
    <div class="card bg-base-100 shadow-sm max-w-2xl mx-auto">
        <form action="{{ $modeEdit ? route('admin.jadwal.update', $jadwal) : route('admin.jadwal.store') }}" method="POST" class="card-body">
            @csrf
            @if ($modeEdit)
                @method('PUT')
            @endif

            <h1 class="text-2xl font-bold mb-2">{{ $modeEdit ? 'Edit Jadwal' : 'Tambah Jadwal' }}</h1>

            <label class="font-semibold">Armada</label>
            <select name="bus_id" class="select w-full" required>
                <option value="">- Pilih armada -</option>
                @foreach ($daftarBus as $bus)
                    <option value="{{ $bus->id }}" @selected(old('bus_id', $jadwal->bus_id) == $bus->id)>
                        {{ $bus->kode_armada }} - {{ $bus->namaKelas() }} ({{ $bus->kapasitas }} kursi)
                    </option>
                @endforeach
            </select>
            @error('bus_id') <p class="text-error text-sm">{{ $message }}</p> @enderror

            <div class="grid md:grid-cols-2 gap-4 mt-2">
                <div>
                    <label class="font-semibold">Terminal asal</label>
                    <select name="asal_id" class="select w-full" required>
                        <option value="">- Pilih terminal -</option>
                        @foreach ($daftarTerminal as $terminal)
                            <option value="{{ $terminal->id }}" @selected(old('asal_id', $jadwal->asal_id) == $terminal->id)>
                                {{ $terminal->kota }} - {{ $terminal->nama_terminal }}
                            </option>
                        @endforeach
                    </select>
                    @error('asal_id') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="font-semibold">Terminal tujuan</label>
                    <select name="tujuan_id" class="select w-full" required>
                        <option value="">- Pilih terminal -</option>
                        @foreach ($daftarTerminal as $terminal)
                            <option value="{{ $terminal->id }}" @selected(old('tujuan_id', $jadwal->tujuan_id) == $terminal->id)>
                                {{ $terminal->kota }} - {{ $terminal->nama_terminal }}
                            </option>
                        @endforeach
                    </select>
                    @error('tujuan_id') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="font-semibold">Waktu berangkat</label>
                    <input type="text" name="waktu_berangkat" class="input w-full pilih-waktu" required
                           value="{{ old('waktu_berangkat', $jadwal->waktu_berangkat?->format('Y-m-d H:i')) }}">
                    @error('waktu_berangkat') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="font-semibold">Waktu tiba</label>
                    <input type="text" name="waktu_tiba" class="input w-full pilih-waktu" required
                           value="{{ old('waktu_tiba', $jadwal->waktu_tiba?->format('Y-m-d H:i')) }}">
                    @error('waktu_tiba') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>
            </div>

            <label class="font-semibold mt-2">Harga per kursi (Rp)</label>
            <input type="number" name="harga" min="0" step="1000" class="input w-full" required value="{{ old('harga', $jadwal->harga) }}">
            @error('harga') <p class="text-error text-sm">{{ $message }}</p> @enderror

            <div class="flex justify-end gap-2 mt-4">
                                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-garis">Kembali</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        flatpickr('.pilih-waktu', { locale: 'id', enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i' });
    </script>
@endpush
