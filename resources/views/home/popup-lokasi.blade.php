{{-- popup pilih asal / tujuan: per kota (semua terminal) atau terminal tertentu --}}
    <dialog id="modalLokasi" class="modal">
        <div class="modal-box">
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-3 top-3" aria-label="Tutup">&times;</button>
            </form>

            <h3 id="judulModal" class="font-bold text-lg">Pilih asal</h3>
            <input type="text" id="cariLokasi" class="input w-full my-3" placeholder="Cari kota atau terminal">

            <div class="max-h-96 overflow-y-auto">
                @foreach ($daftarTerminal->groupBy('kota') as $kota => $terminalKota)
                    <div class="grup-kota border-b border-base-300 py-2"
                         data-cari="{{ strtolower($kota . ' ' . $terminalKota->pluck('nama_terminal')->implode(' ')) }}">
                        <button type="button" class="pilihan w-full text-left p-2 rounded hover:bg-base-200"
                                data-nilai="{{ $kota }}" data-label="{{ $kota }}">
                            <span class="font-bold text-secondary">{{ $kota }}</span>
                            <span class="block text-xs text-base-content/60">Semua terminal di kota {{ $kota }}</span>
                        </button>

                        @foreach ($terminalKota as $terminal)
                            <button type="button" class="pilihan w-full text-left p-2 pl-6 rounded hover:bg-base-200"
                                    data-nilai="{{ $terminal->nama_terminal }}"
                                    data-label="Terminal {{ $terminal->nama_terminal }}, {{ $kota }}">
                                Terminal {{ $terminal->nama_terminal }}
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>tutup</button></form>
    </dialog>
