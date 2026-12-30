    {{-- kelas armada: angka dari database, keterangan per kelas ditulis di sini --}}
    <section class="mt-14">
        <h2 class="text-xl font-bold">Kelas armada</h2>
        <div class="mt-4 bg-base-100 border border-base-300 rounded-box grid md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-base-300">
            @php
                $keteranganKelas = [
                    'executive' => 'Kursi reclining dengan sandaran kaki, cocok untuk perjalanan siang.',
                    'vip' => 'Kursi lebih lebar dan lega, satu sisi berisi kursi tunggal.',
                    'sleeper' => 'Kursi bisa direbahkan hampir datar untuk perjalanan malam.',
                ];
            @endphp

            @foreach ($daftarKelas as $kelas)
                <div class="p-5">
                    <p class="font-bold text-secondary">{{ $kelas->namaKelas() }}</p>
                    <p class="text-sm font-semibold text-primary">
                        {{ $kelas->kapasitas }} kursi per bus, {{ $kelas->jumlah_unit }} unit
                    </p>
                    <p class="text-sm text-base-content/70 mt-2">{{ $keteranganKelas[$kelas->kelas] }}</p>
                </div>
            @endforeach
        </div>
    </section>