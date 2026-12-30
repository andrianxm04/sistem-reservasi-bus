@extends('layouts.admin')

@section('title', 'Reservasi')

@section('content')
    {{-- tab filter status, angka diambil dari database --}}
    <nav class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.reservasi.index') }}"
           class="btn btn-sm {{ $statusAktif ? 'btn-ghost bg-base-100' : 'btn-secondary' }}">
            Semua <span class="tabular-nums opacity-70">{{ $jumlahPerStatus->sum() }}</span>
        </a>
        @foreach ($daftarStatus as $kunci => $teks)
            <a href="{{ route('admin.reservasi.index', ['status' => $kunci]) }}"
               class="btn btn-sm {{ $statusAktif === $kunci ? 'btn-secondary' : 'btn-ghost bg-base-100' }}">
                {{ $teks }} <span class="tabular-nums opacity-70">{{ $jumlahPerStatus[$kunci] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <section class="bg-base-100 border border-base-300 rounded-box p-5">
        <table id="tabelReservasi" class="table table-sm w-full">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Penumpang</th>
                    <th>Rute</th>
                    <th>Berangkat</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarReservasi as $reservasi)
                    @php [$label, $warna] = $reservasi->labelStatus(); @endphp
                    <tr>
                        <td class="font-semibold">{{ $reservasi->kode_booking }}</td>
                        <td>{{ $reservasi->nama_penumpang }}</td>
                        <td>{{ $reservasi->jadwal->asal->kota }} – {{ $reservasi->jadwal->tujuan->kota }}</td>
                        <td data-order="{{ $reservasi->jadwal->waktu_berangkat->timestamp }}" class="tabular-nums">
                            {{ $reservasi->jadwal->waktu_berangkat->format('d/m/Y H:i') }}
                        </td>
                        <td>{{ $reservasi->daftarKursi() ?: '-' }}</td>
                        <td class="tabular-nums">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge badge-sm {{ $warna }}">{{ $label }}</span></td>
                        <td>
                            <div class="flex gap-1">
                                @if ($reservasi->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $reservasi->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-garis">Bukti</a>
                                @endif

                                @if ($reservasi->status === 'menunggu_konfirmasi')
                                    <form action="{{ route('admin.reservasi.verifikasi', $reservasi) }}" method="POST"
                                          class="form-konfirmasi" data-pesan="Pembayaran {{ $reservasi->kode_booking }} akan ditandai lunas">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-secondary">Verifikasi</button>
                                    </form>
                                @endif

                                @if (in_array($reservasi->status, ['menunggu_pembayaran', 'menunggu_konfirmasi']))
                                    <form action="{{ route('admin.reservasi.batal', $reservasi) }}" method="POST"
                                          class="form-konfirmasi" data-pesan="Reservasi {{ $reservasi->kode_booking }} akan dibatalkan">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-bahaya">Batalkan</button>
                                    </form>
                                @endif

                                @if (in_array($reservasi->status, ['lunas', 'sudah_naik']))
                                    <a href="{{ route('tiket.show', $reservasi->kode_booking) }}" class="btn btn-sm btn-garis">Tiket</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $('#tabelReservasi').DataTable({
            responsive: true,
            order: [],
            language: { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json' },
        });
    </script>
@endpush