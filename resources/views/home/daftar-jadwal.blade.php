 {{-- daftar jadwal yang dapat direservasi --}}
 <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
     <div>
         <h2 class="text-xl font-bold">{{ $sedangMencari ? 'Hasil pencarian' : 'Berangkat dalam waktu dekat' }}</h2>
         <p class="text-sm text-base-content/60">
             @if ($sedangMencari)
                 {{ $totalJadwal }} jadwal ditemukan
             @else
                 {{ $daftarJadwal->count() }} jadwal paling awal dari {{ $totalJadwal }} jadwal tersedia
             @endif
         </p>
     </div>

     {{-- pilihan urutan, parameter pencarian lain tetap terbawa --}}
     <div class="flex items-center gap-1 text-sm">
         <span class="text-base-content/60 mr-1">Urutkan:</span>
         @foreach (['waktu' => 'Waktu berangkat', 'harga' => 'Harga termurah'] as $kunci => $teks)
             <a href="{{ request()->fullUrlWithQuery(['urut' => $kunci]) }}"
                 class="btn btn-sm {{ $urutan === $kunci ? 'btn-secondary' : 'btn-ghost' }}">{{ $teks }}</a>
         @endforeach
     </div>
 </div>

 <div class="space-y-3">
     @forelse ($daftarJadwal as $jadwal)
         <article class="tiket">
             {{-- bagian isi: armada, tanggal, jam, dan terminal --}}
             <div class="p-5">
                 <div class="grid grid-cols-2 md:grid-cols-[1fr_auto_1fr] items-baseline gap-x-4 gap-y-1">
                     <p>
                         <span class="font-bold text-secondary">{{ $jadwal->bus->kode_armada }}</span>
                         <span class="text-sm text-base-content/60 ml-2">{{ $jadwal->bus->namaKelas() }}</span>
                     </p>
                     <p class="order-3 col-span-2 md:order-0 md:col-span-1 text-sm text-base-content/60 md:text-center">
                         {{ $jadwal->waktu_berangkat->translatedFormat('l, d M Y') }}
                     </p>
                     <p class="text-right">
                         @if ($jadwal->tibaHariBerikutnya())
                             <span class="text-xs font-semibold text-secondary bg-accent/30 rounded px-2 py-0.5">
                                 Tiba {{ $jadwal->waktu_tiba->translatedFormat('l, d M') }}
                             </span>
                         @endif
                     </p>
                 </div>

                 <div class="mt-3 flex items-center gap-3 tabular-nums">
                     <p class="text-2xl font-bold">{{ $jadwal->waktu_berangkat->format('H:i') }}</p>
                     <div class="flex-1 flex items-center gap-2 text-xs text-base-content/60 whitespace-nowrap">
                         <span class="flex-1 border-t border-base-300"></span>
                         {{ $jadwal->durasi() }}
                         <span class="flex-1 border-t border-base-300"></span>
                     </div>
                     <p class="text-2xl font-bold">{{ $jadwal->waktu_tiba->format('H:i') }}</p>
                 </div>

                 <div class="mt-1 flex justify-between gap-4 text-sm text-base-content/70">
                     <p>{{ $jadwal->asal->nama_terminal }}, {{ $jadwal->asal->kota }}</p>
                     <p class="text-right">{{ $jadwal->tujuan->nama_terminal }}, {{ $jadwal->tujuan->kota }}</p>
                 </div>
             </div>

             {{-- potongan tiket: harga, sisa kursi, tombol pesan --}}
             <div
                 class="tiket-stub p-5 flex md:flex-col md:justify-center items-center md:items-stretch justify-between gap-3">
                 <div class="md:text-right">
                     <p class="text-xl font-extrabold text-primary tabular-nums">
                         Rp {{ number_format($jadwal->harga, 0, ',', '.') }}
                     </p>
                     <p class="text-xs text-base-content/60">per kursi, sisa {{ $jadwal->sisaKursi() }}</p>
                 </div>
                 <a href="{{ route('reservasi.create', ['jadwal' => $jadwal->id]) }}" class="btn btn-primary">Pilih
                     kursi</a>
             </div>
         </article>
     @empty
         <div class="bg-base-100 border border-base-300 rounded-box p-8 text-center">
             <p class="font-semibold">Belum ada jadwal untuk pencarian ini.</p>
             <p class="text-sm text-base-content/60 mt-1">Coba ganti tanggal, atau pilih kota agar semua terminalnya
                 ikut dicari.</p>
             <a href="{{ route('home') }}" class="btn btn-sm btn-outline mt-4">Kembali ke beranda</a>
         </div>
     @endforelse
 </div>

 @unless ($sedangMencari)
     <p class="mt-4 text-sm text-base-content/60">Untuk jadwal lain, pilih asal, tujuan, atau tanggal di kotak pencarian.
     </p>
 @endunless
