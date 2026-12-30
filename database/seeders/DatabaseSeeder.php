<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Jadwal;
use App\Models\Reservasi;
use App\Models\ReservasiKursi;
use App\Models\Terminal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    // data awal PO Kanina Trans: akun, terminal, jadwal hari demo beserta armadanya, dan contoh reservasi
    public function run(): void
    {
        $this->buatAkun();
        $this->buatTerminal();
        $this->buatJadwal();
        $this->buatKru();
        $this->buatContohReservasi();
    }

    private const JUMLAH_PENGGUNA = 300;
    
    // 2 admin dan 300 pengguna (kru dibuat di function buatKru
    private function buatAkun(): void
    {
        $password = Hash::make('password'); // di-hash sekali supaya seeder cepat
        $faker = fake('id_ID');

        // admin: admin1@kaninatrans.co.id, admin2@kaninatrans.co.id
        for ($i = 1; $i <= 2; $i++) {
            User::create([
                'name' => $faker->name(),
                'email' => "admin$i@kaninatrans.co.id",
                'no_hp' => $faker->numerify('08##########'),
                'password' => $password,
                'role' => 'admin',
            ]);
        }

        // pengguna demo: pemilik reservasi contoh KNT0001 dan KNT0002
        User::create([
            'name' => 'Tathip Nur K',
            'email' => 'tathipa5@gmail.com',
            'no_hp' => '082134630685',
            'password' => $password,
            'role' => 'pengguna',
        ]);

        // pengguna lain: email dari nama, angka di belakang supaya tidak kembar
        for ($i = 2; $i <= self::JUMLAH_PENGGUNA; $i++) {
            $nama = $faker->firstName() . ' ' . $faker->lastName();

            User::create([
                'name' => $nama,
                'email' => Str::slug($nama, '.') . $i . '@gmail.com',
                'no_hp' => $faker->numerify('08##########'),
                'password' => $password,
                'role' => 'pengguna',
            ]);
        }
    }

        // satu kru untuk setiap unit armada: KNT-001 -> kru1@kaninatrans.co.id
    private function buatKru(): void
    {
        $password = Hash::make('password');
        $faker = fake('id_ID');

        foreach (Bus::orderBy('id')->get() as $bus) {
            $nomorArmada = (int) substr($bus->kode_armada, 4); // "KNT-001" -> 1

            User::create([
                'name' => $faker->name(),
                'email' => "kru$nomorArmada@kaninatrans.co.id",
                'no_hp' => $faker->numerify('08##########'),
                'password' => $password,
                'role' => 'kru',
            ]);
        }
    }

     // terminal dan agen per kota (nama terminal asli di setiap kota)
    private const TERMINAL = [
        // jabodetabek dan jawa barat
        'Jakarta' => ['Pulo Gebang', 'Kalideres'],
        'Tangerang' => ['Poris Plawad'],
        'Bogor' => ['Baranangsiang'],
        'Depok' => ['Jatijajar'],
        'Bekasi' => ['Bekasi'],
        'Bandung' => ['Leuwi Panjang', 'Cicaheum'],
        // jawa tengah
        'Tegal' => ['Tegal'],
        'Pemalang' => ['Pemalang'],
        'Pekalongan' => ['Pekalongan'],
        'Batang' => ['Batang'],
        'Kendal' => ['Bahurekso', 'Weleri', 'Kaliwungu'],
        'Semarang' => ['Mangkang', 'Terboyo', 'Banyumanik'],
        'Demak' => ['Demak'],
        'Kudus' => ['Jati'],
        'Jepara' => ['Jepara'],
        'Pati' => ['Pati'],
        'Rembang' => ['Rembang'],
        // jawa timur
        'Surabaya' => ['Purabaya (Bungurasih)', 'Tambak Osowilangon'],
        'Malang' => ['Arjosari'],
        'Madiun' => ['Purboyo'],
        'Ponorogo' => ['Seloaji'],
        'Kediri' => ['Tamanan'],
        'Tulungagung' => ['Gayatri'],
        'Blitar' => ['Patria'],
        'Probolinggo' => ['Bayuangga'],
        'Banyuwangi' => ['Sritanjung'],
    ];

    private function buatTerminal(): void
    {
        foreach (self::TERMINAL as $kota => $daftarNama) {
            foreach ($daftarNama as $nama) {
                Terminal::create(['nama_terminal' => $nama, 'kota' => $kota]);
            }
        }
    }

       // rute AKAP: [kota asal, kota tujuan, jarak km lewat tol], jadwal dibuat pulang-pergi
    private const RUTE = [
        // 1. jabodetabek - jawa tengah (pantura tol)
        ['Jakarta', 'Semarang', 450],
        ['Jakarta', 'Kendal', 425],
        ['Jakarta', 'Pekalongan', 360],
        ['Jakarta', 'Batang', 375],
        ['Jakarta', 'Tegal', 290],
        ['Jakarta', 'Pemalang', 320],
        ['Bogor', 'Semarang', 500], ['Bogor', 'Kudus', 555], ['Bogor', 'Jepara', 590],
        ['Depok', 'Semarang', 480], ['Depok', 'Kudus', 535], ['Depok', 'Jepara', 570],
        ['Bekasi', 'Semarang', 430], ['Bekasi', 'Kudus', 485], ['Bekasi', 'Jepara', 520],
        ['Tangerang', 'Semarang', 480], ['Tangerang', 'Demak', 505],
        ['Tangerang', 'Pati', 560], ['Tangerang', 'Rembang', 600],
        // 2. jabodetabek - jawa timur (full tol trans jawa)
        ['Jakarta', 'Surabaya', 780],
        ['Jakarta', 'Malang', 870],
        ['Jakarta', 'Madiun', 640], ['Jakarta', 'Ponorogo', 670],
        ['Jakarta', 'Kediri', 720], ['Jakarta', 'Tulungagung', 750], ['Jakarta', 'Blitar', 780],
        ['Tangerang', 'Probolinggo', 900], ['Tangerang', 'Banyuwangi', 1100],
        ['Bekasi', 'Probolinggo', 860], ['Bekasi', 'Banyuwangi', 1060],
        // 3. jawa barat - jawa tengah / jawa timur
        ['Bandung', 'Semarang', 400], ['Bandung', 'Kudus', 455],
        ['Bandung', 'Surabaya', 700], ['Bandung', 'Malang', 790],
        // 4. jawa tengah - jawa timur
        ['Semarang', 'Surabaya', 350], ['Semarang', 'Malang', 440],
        ['Pekalongan', 'Surabaya', 440], ['Tegal', 'Surabaya', 520],
    ];

       // wilayah tiap kota, menentukan pola jam berangkat
    private const WILAYAH = [
        'Jakarta' => 'barat', 'Tangerang' => 'barat', 'Bogor' => 'barat', 'Depok' => 'barat',
        'Bekasi' => 'barat', 'Bandung' => 'barat',
        'Tegal' => 'jateng', 'Pemalang' => 'jateng', 'Pekalongan' => 'jateng', 'Batang' => 'jateng',
        'Kendal' => 'jateng', 'Semarang' => 'jateng', 'Demak' => 'jateng', 'Kudus' => 'jateng',
        'Jepara' => 'jateng', 'Pati' => 'jateng', 'Rembang' => 'jateng',
        'Surabaya' => 'jatim', 'Malang' => 'jatim', 'Madiun' => 'jatim', 'Ponorogo' => 'jatim',
        'Kediri' => 'jatim', 'Tulungagung' => 'jatim', 'Blitar' => 'jatim',
        'Probolinggo' => 'jatim', 'Banyuwangi' => 'jatim',
    ];

    // jendela berangkat sore/malam per arah: kelas => [jam paling awal, jam paling akhir]
    private const BERANGKAT_MALAM = [
        'barat-jateng' => [
            'executive' => ['15:30', '17:30'],
            'vip' => ['19:00', '21:00'],
            'sleeper' => ['19:00', '21:00'],
        ],
        'barat-jatim' => [
            'executive' => ['15:00', '16:30'],
            'vip' => ['18:30', '20:00'],
            'sleeper' => ['18:30', '20:00'],
        ],
        'jateng-barat' => [
            'executive' => ['18:30', '20:30'],
            'vip' => ['18:30', '20:30'],
            'sleeper' => ['19:30', '20:30'],
        ],
        'jatim-barat' => [
            'executive' => ['15:00', '16:30'],
            'vip' => ['16:30', '18:30'],
            'sleeper' => ['17:00', '18:30'],
        ],
        'jateng-jatim' => [
            'executive' => ['18:30', '20:30'],
            'vip' => ['18:30', '20:30'],
            'sleeper' => ['19:30', '20:30'],
        ],
        'jatim-jateng' => [
            'executive' => ['15:00', '16:30'],
            'vip' => ['16:30', '18:30'],
            'sleeper' => ['17:00', '18:30'],
        ],
    ];

    // jendela berangkat pagi untuk perjalanan balik, menurut wilayah kota keberangkatannya
    private const BALIK_PAGI = [
        'barat' => ['06:30', '08:00'],
        'jateng' => ['07:00', '08:30'],
        'jatim' => ['07:00', '08:30'],
    ];

    // kapasitas dan kali harga per kelas
    private const KELAS = [
        'executive' => ['kapasitas' => 40, 'kali_harga' => 1],
        'vip' => ['kapasitas' => 30, 'kali_harga' => 1.25],
        'sleeper' => ['kapasitas' => 21, 'kali_harga' => 1.9],
    ];

    private Collection $terminalPerKota; // kota => daftar terminal, diisi sekali di buatJadwal()

    private const JUMLAH_HARI = 4; // jadwal dibuat 4 hari mulai hari demo (balik pagi sampai hari ke-5)

    // jadwal pulang-pergi selama JUMLAH_HARI:
    // executive dan vip berangkat sore/malam lalu balik pagi besoknya,
    // sleeper 2 bus per rute yang bergantian arah setiap malam
    private function buatJadwal(): void
    {
        $hariDemo = now()->hour < 12 ? Carbon::today() : Carbon::tomorrow();
        $besok = $hariDemo->copy()->addDay();
        $this->terminalPerKota = Terminal::all()->groupBy('kota');
        $urutanRute = 0;

        foreach (self::RUTE as [$kotaA, $kotaB, $km]) {
            $menit = (int) (round($km / 70 * 2) * 30); // rata-rata 70 km/jam di tol, dibulatkan 30 menit
            $hargaDasar = (int) (round((40000 + $km * 450) / 5000) * 5000);

            // executive dan vip: tiap arah punya jadwal pergi malam dan balik pagi
            foreach ([[$kotaA, $kotaB], [$kotaB, $kotaA]] as [$dari, $ke]) {
                $urutanRute++;
                $pola = self::WILAYAH[$dari] . '-' . self::WILAYAH[$ke];

                foreach (['executive', 'vip'] as $urutanKelas => $kelas) {
                    $urutan = $urutanRute + $urutanKelas;
                    $harga = $this->hitungHarga($hargaDasar, $kelas);

                    // jam pergi hari pertama, lalu jam balik besok paginya (minimal istirahat 2 jam)
                    $pergi = $this->jamDalamJendela($hariDemo, self::BERANGKAT_MALAM[$pola][$kelas], $urutan);
                    $balik = $this->jamDalamJendela($besok, self::BALIK_PAGI[self::WILAYAH[$ke]], $urutan);
                    $balik = $balik->max($pergi->copy()->addMinutes($menit + 120)->ceilMinute(30));

                    // rute jauh: bus baru kembali setelah jam pergi besoknya, jadi perlu 2 bus bergantian
                    $tibaKembali = $balik->copy()->addMinutes($menit + 120);
                    $jumlahBus = $tibaKembali->lte($pergi->copy()->addDay()) ? 1 : 2;
                    $daftarBus = $this->buatBus($kelas, $jumlahBus);

                    for ($hari = 0; $hari < self::JUMLAH_HARI; $hari++) {
                        $bus = $daftarBus[$hari % $jumlahBus];
                        $this->buatPerjalanan($bus, $dari, $ke, $pergi->copy()->addDays($hari), $menit, $harga);
                        $this->buatPerjalanan($bus, $ke, $dari, $balik->copy()->addDays($hari), $menit, $harga);
                    }
                }
            }

            // sleeper: bus 1 dan bus 2 bergantian arah, jadi setiap malam ada sleeper di kedua arah
            $harga = $this->hitungHarga($hargaDasar, 'sleeper');
            $daftarSleeper = $this->buatBus('sleeper', 2);

            for ($hari = 0; $hari < self::JUMLAH_HARI; $hari++) {
                $tanggal = $hariDemo->copy()->addDays($hari);
                $arah = $hari % 2 === 0 ? [[$kotaA, $kotaB], [$kotaB, $kotaA]] : [[$kotaB, $kotaA], [$kotaA, $kotaB]];

                foreach ($arah as $nomor => [$dari, $ke]) {
                    $pola = self::WILAYAH[$dari] . '-' . self::WILAYAH[$ke];
                    $berangkat = $this->jamDalamJendela($tanggal, self::BERANGKAT_MALAM[$pola]['sleeper'], $urutanRute);
                    $this->buatPerjalanan($daftarSleeper[$nomor], $dari, $ke, $berangkat, $menit, $harga);
                }
            }
        }
    }

    // membuat beberapa unit bus sekaligus dengan kode armada berurutan
    private function buatBus(string $kelas, int $jumlah): array
    {
        $daftarBus = [];

        for ($i = 0; $i < $jumlah; $i++) {
            $nomor = Bus::count() + 1;
            $daftarBus[] = Bus::create([
                'kode_armada' => sprintf('KNT-%03d', $nomor),
                'kelas' => $kelas,
                'plat_nomor' => sprintf('H %d KN', 7000 + $nomor),
                'kapasitas' => self::KELAS[$kelas]['kapasitas'],
            ]);
        }

        return $daftarBus;
    }

    // harga per kelas, dibulatkan ke Rp 5.000
    private function hitungHarga(int $hargaDasar, string $kelas): int
    {
        return (int) (round($hargaDasar * self::KELAS[$kelas]['kali_harga'] / 5000) * 5000);
    }

    // jam berangkat disebar per 30 menit di dalam jendela [jam awal, jam akhir]
    private function jamDalamJendela(Carbon $tanggal, array $jendela, int $urutan): Carbon
    {
        $awal = $tanggal->copy()->setTimeFromTimeString($jendela[0]);
        $rentang = (int) $awal->diffInMinutes($tanggal->copy()->setTimeFromTimeString($jendela[1]));

        return $awal->addMinutes(($urutan * 30) % ($rentang + 30));
    }

    // satu jadwal perjalanan; kota dengan beberapa terminal dipakai bergantian
    private function buatPerjalanan(Bus $bus, string $dari, string $ke, Carbon $berangkat, int $menit, int $harga): void
    {
        $terminalAsal = $this->terminalPerKota[$dari];
        $terminalTujuan = $this->terminalPerKota[$ke];

        Jadwal::create([
            'bus_id' => $bus->id,
            'asal_id' => $terminalAsal[$bus->id % $terminalAsal->count()]->id,
            'tujuan_id' => $terminalTujuan[$bus->id % $terminalTujuan->count()]->id,
            'waktu_berangkat' => $berangkat,
            'waktu_tiba' => $berangkat->copy()->addMinutes($menit),
            'harga' => $harga,
        ]);
    }
    
     // contoh reservasi supaya data terlihat ramai: setiap pengguna memesan 2-3 perjalanan
    private function buatContohReservasi(): void
    {
        $hariDemo = now()->hour < 12 ? Carbon::today() : Carbon::tomorrow();
        $nomorBooking = 0;

        // akun demo: pergi Jakarta - Kendal hari pertama (lunas), balik 2 hari kemudian (belum bayar)
        $demo = User::where('email', 'tathipa5@gmail.com')->first();
        $pergi = $this->cariJadwal('Jakarta', 'Kendal', $hariDemo, 'executive');
        $balik = $this->cariJadwal('Kendal', 'Jakarta', $hariDemo->copy()->addDays(2), 'executive');
        $this->pesanKursi($demo, $pergi, ++$nomorBooking, 'lunas', [5, 6]);
        $this->pesanKursi($demo, $balik, ++$nomorBooking, 'menunggu_pembayaran', [9]);

        // pengguna lain: pergi hari ke-1/2, balik hari ke-3/4 dengan rute dibalik,
        // sebagian memesan 1 perjalanan lagi di hari ke-1; status kebanyakan lunas
        $daftarStatus = ['lunas', 'lunas', 'lunas', 'menunggu_konfirmasi', 'menunggu_pembayaran'];
        $daftarPengguna = User::where('role', 'pengguna')->where('id', '!=', $demo->id)->get();

        foreach ($daftarPengguna as $pengguna) {
            $hariPergi = rand(1, 4) <= 3 ? 0 : 1; // 3 dari 4 pengguna berangkat hari ke-1 supaya paling ramai
            $pergi = Jadwal::whereDate('waktu_berangkat', $hariDemo->copy()->addDays($hariPergi))
                ->inRandomOrder()
                ->first();
            $this->pesanKursi($pengguna, $pergi, ++$nomorBooking, Arr::random($daftarStatus));

            $tanggalBalik = $hariDemo->copy()->addDays(rand(2, 3));
            $balik = $this->cariJadwal($pergi->tujuan->kota, $pergi->asal->kota, $tanggalBalik);

            if ($balik) {
                $this->pesanKursi($pengguna, $balik, ++$nomorBooking, Arr::random($daftarStatus));
            }

            // separuh pengguna memesan 1 perjalanan lagi di hari ke-1, misalnya untuk keluarga
            if (rand(0, 1)) {
                $lain = Jadwal::whereDate('waktu_berangkat', $hariDemo)
                    ->where('id', '!=', $pergi->id)
                    ->inRandomOrder()
                    ->first();
                $this->pesanKursi($pengguna, $lain, ++$nomorBooking, Arr::random($daftarStatus));
            }
        }
    }
        // jadwal pertama untuk rute dan tanggal tertentu, bisa dibatasi kelasnya
    private function cariJadwal(string $kotaAsal, string $kotaTujuan, Carbon $tanggal, ?string $kelas = null): ?Jadwal
    {
        return Jadwal::with(['asal', 'tujuan', 'bus'])
            ->whereHas('asal', fn ($terminal) => $terminal->where('kota', $kotaAsal))
            ->whereHas('tujuan', fn ($terminal) => $terminal->where('kota', $kotaTujuan))
            ->whereDate('waktu_berangkat', $tanggal)
            ->when($kelas, fn ($query) => $query->whereHas('bus', fn ($bus) => $bus->where('kelas', $kelas)))
            ->orderBy('waktu_berangkat')
            ->first();
    }

    // satu reservasi beserta kursinya; tanpa daftar kursi berarti dipilih acak 1-3 kursi yang masih kosong
    private function pesanKursi(
        User $pengguna,
        Jadwal $jadwal,
        int $nomorBooking,
        string $status,
        array $kursi = []
    ): void {
        if (!$kursi) {
            $kosong = array_diff(range(1, $jadwal->bus->kapasitas), $jadwal->kursiTerisi());

            if (!$kosong) {
                return; // bus sudah penuh, lewati
            }

            $kursi = (array) array_rand(array_flip($kosong), min(rand(1, 3), count($kosong)));
        }

        $sudahBayar = $status !== 'menunggu_pembayaran';

        $reservasi = Reservasi::create([
            'kode_booking' => sprintf('KNT%04d', $nomorBooking),
            'user_id' => $pengguna->id,
            'jadwal_id' => $jadwal->id,
            'nama_penumpang' => $pengguna->name,
            'no_hp' => $pengguna->no_hp,
            'total_harga' => $jadwal->harga * count($kursi),
            'metode_pembayaran' => $sudahBayar ? Arr::random(['transfer_bank', 'e_wallet']) : null,
            'status' => $status,
        ]);

        foreach ($kursi as $nomor) {
            ReservasiKursi::create([
                'reservasi_id' => $reservasi->id,
                'jadwal_id' => $jadwal->id,
                'nomor_kursi' => $nomor,
            ]);
        }
    }
}
