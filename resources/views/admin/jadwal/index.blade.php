@extends('layouts.admin')

@section('title', 'Kelola Jadwal')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Kelola Jadwal</h1>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            Tambah jadwal
        </a>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body overflow-x-auto">
            <table id="tabelJadwal" class="table table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Armada</th>
                        <th>Rute</th>
                        <th>Berangkat</th>
                        <th>Tiba</th>
                        <th>Harga</th>
                        <th>Terisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarJadwal as $jadwal)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $jadwal->bus->kode_armada }}<br><span
                                    class="text-xs">{{ $jadwal->bus->namaKelas() }}</span></td>
                            <td>{{ $jadwal->asal->kota }} &rarr; {{ $jadwal->tujuan->kota }}</td>
                            <td data-order="{{ $jadwal->waktu_berangkat->timestamp }}">
                                {{ $jadwal->waktu_berangkat->format('d/m/Y H:i') }}</td>
                            <td>{{ $jadwal->waktu_tiba->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</td>
                            <td>{{ $jadwal->kursi_count }}/{{ $jadwal->bus->kapasitas }}</td>
                            <td class="flex gap-1">
                                <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-sm btn-garis">Edit</a>
                                
                                <form action="{{ route('admin.jadwal.destroy', $jadwal) }}" method="POST"
                                    class="form-konfirmasi" data-pesan="Jadwal ini akan dihapus">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-bahaya">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('#tabelJadwal').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json'
            }
        });
    </script>
@endpush
