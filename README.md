# Kanina Trans: Sistem Reservasi Tiket Bus

Sistem reservasi tiket bus berbasis web untuk **PT Kanina Transportasi Nusantara** (Kanina Trans), perusahaan otobus fiktif yang melayani rute antarkota antarprovinsi (AKAP) di Pulau Jawa.

> Aman, Nyaman, Tepat Waktu

Penumpang dapat mencari jadwal, memilih kursi, dan membayar dari rumah. Admin memverifikasi pembayaran dari panel admin, lalu kru bus mengecek e-ticket penumpang dengan memindai QR code saat naik.

Proyek akhir pelatihan uji kompetensi BNSP **Junior Web Programmer**.
Dibuat oleh **Andrian Maulana** (NPM 22670088).

---

## Fitur

### Pengunjung (tanpa login)

- Melihat dan mencari jadwal berdasarkan kota atau terminal asal, tujuan, dan tanggal
- Mengurutkan hasil berdasarkan waktu berangkat atau harga termurah
- Cetak Tiket: membuka tiket dengan kode booking + email atau no HP pemesan
- Mendaftar akun

### Pengguna

- Memilih kursi pada denah sesuai kelas bus (maksimal 4 kursi per reservasi)
- Mengisi biodata penumpang dan melihat rincian harga
- Mengunggah bukti pembayaran (transfer bank atau e-wallet)
- Melihat e-ticket dengan QR code dan mengunduh tiket PDF
- Melihat riwayat di Tiket Saya, membatalkan reservasi yang belum dibayar
- Mengubah profil dan password

### Admin

- Dashboard: keberangkatan dan penumpang hari ini, pembayaran yang perlu dicek, keberangkatan berikutnya
- Daftar reservasi dengan filter per status
- Verifikasi atau batalkan pembayaran
- Kelola jadwal (tambah, lihat, ubah, hapus)
- Cek tiket penumpang

### Kru

- Melihat jadwal armada yang dipegang (Jadwal Saya)
- Cek tiket dengan memindai QR code atau mengetik kode booking
- Menandai penumpang sudah naik, sehingga tiket tidak bisa dipakai lagi

---

## Alur status reservasi

```
menunggu_pembayaran  →  menunggu_konfirmasi  →  lunas  →  sudah_naik
   (pesan kursi)          (upload bukti)       (admin)      (kru)
          ↘                     ↘
                dibatalkan (kursi dilepas lagi)
```

| Status | Diubah oleh | Method |
| --- | --- | --- |
| Menunggu pembayaran | Pengguna memesan kursi | `ReservasiController@store` |
| Menunggu konfirmasi | Pengguna mengirim bukti | `ReservasiController@bayar` |
| Lunas | Admin memverifikasi | `Admin\ReservasiController@verifikasi` |
| Sudah naik | Kru menandai penumpang | `CekTiketController@naik` |
| Dibatalkan | Pengguna atau admin | `ReservasiController@batal`, `Admin\ReservasiController@batal` |

---

## Teknologi

| Bagian | Yang dipakai |
| --- | --- |
| Framework | Laravel 13 (pola MVC) |
| Bahasa | PHP 8.3 atau lebih baru |
| Database | MySQL / MariaDB (XAMPP) |
| Tampilan | Blade, Tailwind CSS 4, DaisyUI 5, Vite |

| Library |
| Tiket PDF | [dompdf/dompdf](https://github.com/dompdf/dompdf) |
| QR code | [endroid/qr-code](https://github.com/endroid/qr-code) |
| Tabel admin | DataTables + Responsive (CDN) |
| Notifikasi | SweetAlert2 (CDN) |
| Kalender | Flatpickr (CDN) |
| Interaksi | jQuery (CDN) |

---

## Struktur database

| Tabel | Isi |
| --- | --- |
| `users` | Akun admin, kru, dan pengguna (kolom `role`) |
| `terminal` | Nama terminal dan kota |
| `bus` | Armada: kode, kelas (executive, vip, sleeper), kapasitas |
| `jadwal` | Bus, terminal asal dan tujuan, waktu berangkat dan tiba, harga |
| `reservasi` | Kode booking, pemesan, penumpang, total, pembayaran, status |
| `reservasi_kursi` | Nomor kursi per reservasi, UNIQUE (`jadwal_id`, `nomor_kursi`) |

Relasi: satu user punya banyak reservasi. Satu jadwal milik satu bus dan punya terminal asal dan tujuan. Satu reservasi punya banyak kursi.

---

## Instalasi

### Kebutuhan

- PHP 8.3+ dengan ekstensi **GD** aktif (dipakai untuk QR code)
- Composer
- Node.js dan npm
- MySQL / MariaDB (misalnya lewat XAMPP)

Kalau QR code gagal dibuat, buka `php.ini` (di XAMPP: `C:\xampp\php\php.ini`), hapus tanda `;` di depan `extension=gd`, lalu jalankan ulang server.

### Langkah

1. Pasang dependensi PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

2. Salin file environment dan buat key aplikasi.

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. Buat database `db_reservasibus` di phpMyAdmin, lalu ubah bagian database dan zona waktu di `.env`.

   ```env
   APP_NAME="Kanina Trans"
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_reservasibus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat tabel dan isi data awal, lalu hubungkan folder storage untuk bukti pembayaran.

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. Jalankan dua perintah ini di dua jendela CMD yang berbeda, dan biarkan keduanya tetap terbuka.

   ```bash
   php artisan serve
   npm run dev
   ```

6. Buka `http://127.0.0.1:8000`.

Seeder membuat 33 terminal di 26 kota, 290 armada, sekitar 1.500 jadwal untuk 4 hari ke depan, 300 akun pengguna, dan contoh reservasi.

---

## Akun demo

Semua akun memakai password **`password`**.

| Peran | Email |
| --- | --- |
| Admin | `admin1@kaninatrans.co.id`, `admin2@kaninatrans.co.id` |
| Kru | `kru1@kaninatrans.co.id` sampai `kru290@kaninatrans.co.id` (nomor = nomor armada, misalnya `kru127` untuk KNT-127) |
| Pengguna | `rina.wulandari@gmail.com`, `dimas.pratama@gmail.com`, `sari.lestari@gmail.com` |

Nama dan email pengguna lain dibuat acak oleh Faker setiap kali seeding.

---

## Struktur folder utama

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              DashboardController, JadwalController, ReservasiController
│   │   ├── AuthController      daftar, login, logout
│   │   ├── HomeController      beranda dan pencarian jadwal
│   │   ├── ReservasiController pilih kursi, simpan, konfirmasi, bayar, batal
│   │   ├── TiketController     tiket saya, e-ticket, PDF, cetak tiket tamu
│   │   ├── CekTiketController  cek tiket dan tandai naik (kru, admin)
│   │   ├── KruController       jadwal armada kru
│   │   └── ProfilController    profil dan password
│   └── Middleware/
│       └── RoleMiddleware      membatasi halaman sesuai role
├── Models/                     User, Terminal, Bus, Jadwal, Reservasi, ReservasiKursi
└── Providers/
    └── AppServiceProvider      bahasa Indonesia untuk tanggal, badge verifikasi admin
database/
├── migrations/                 6 tabel sistem + 3 tabel bawaan Laravel
└── seeders/DatabaseSeeder      data terminal, armada, jadwal, akun, reservasi
resources/
├── css/app.css                 tema Kanina Trans (DaisyUI)
└── views/
    ├── layouts/                app (website) dan admin (panel admin)
    ├── partials/               navbar, menu, avatar, rincian reservasi, aset CSS/JS
    ├── home/                   bagian-bagian beranda
    ├── auth/  reservasi/  tiket/  cek-tiket/  kru/  profil/
    └── admin/                  dashboard, reservasi, jadwal
routes/web.php                  semua route, dikelompokkan per role
public/img/                     logo dan livery bus
```

---

## Catatan

- Kru terhubung ke armada lewat email (`kru127@...` untuk bus `KNT-127`), sehingga tidak perlu kolom tambahan di tabel.
- Total harga dihitung di server, bukan dari browser.
- Dua orang yang memilih kursi yang sama di detik yang sama tetap aman: database menolak yang kedua karena UNIQUE pada `jadwal_id` dan `nomor_kursi`.
- Jangan menjalankan `php artisan migrate:fresh --seed` setelah membuat data sendiri, karena semua data akan diganti dengan data seeder.
