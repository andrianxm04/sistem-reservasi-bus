<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 0; } /* hilangkan margin kertas bawaan dompdf */
        body { margin: 0; font-family: Helvetica, sans-serif; font-size: 8pt; color: #1B2430; }
        .kepala { background: #13294B; padding: 12pt 14pt 6pt; }
        .kepala td { vertical-align: middle; }
        .isi { padding: 10pt 14pt 0; }
        .label { color: #6B7280; font-size: 6.5pt; }
        .kode { font-size: 16pt; font-weight: bold; color: #13294B; letter-spacing: 1.5pt; }
        .status { color: #FFFFFF; font-size: 7pt; font-weight: bold; padding: 2pt 6pt; border-radius: 3pt; }
        .jam { font-size: 17pt; font-weight: bold; color: #13294B; }
        .kota { font-size: 9pt; font-weight: bold; }
        .kecil { font-size: 6.5pt; color: #6B7280; }
        .garis { border-top: 0.75pt solid #DCE2EA; margin: 8pt 0; }
        .info td { padding: 0 0 6pt; vertical-align: top; width: 50%; }
        .nilai { font-size: 8pt; font-weight: bold; }
        .sobek { border-top: 1pt dashed #9AA6B8; margin-top: 2pt; }
        .stub { padding: 9pt 14pt 0; }
        .kaki { position: absolute; bottom: 0; left: 0; right: 0; }
        .livery-merah { height: 3pt; background: #C8102E; }
        .livery-kuning { height: 1.5pt; background: #F2A900; }
        .kaki-isi { background: #13294B; color: #FFFFFF; padding: 5pt 14pt; font-size: 6.5pt; }
    </style>
</head>
<body>
    @php
        $jadwal = $reservasi->jadwal;

        // dompdf membaca gambar paling aman dalam bentuk data uri (base64)
        $logo = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('img/logo-horizontal-putih.svg')));

        // sapuan merah dan kuning seperti livery di badan bus
        $livery = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 227 16" width="227" height="16" preserveAspectRatio="none">'
            . '<rect width="227" height="16" fill="#13294B"/>'
            . '<polygon points="60,16 150,0 227,0 227,7 162,7 104,16" fill="#C8102E"/>'
            . '<polygon points="112,16 166,9 227,9 227,11.5 173,11.5 132,16" fill="#F2A900"/>'
            . '</svg>'
        );

        $warnaStatus = $reservasi->status === 'lunas' ? '#15803D' : '#6B7280';
    @endphp

    {{-- kepala: logo putih di atas navy, lalu sapuan livery --}}
    <div class="kepala">
        <table width="100%" cellspacing="0" cellpadding="0">
            <tr>
                <td><img src="{{ $logo }}" style="height: 24pt"></td>
                <td style="text-align: right; font-size: 7pt; color: #C5CEDA">E-ticket</td>
            </tr>
        </table>
    </div>
    <img src="{{ $livery }}" style="display: block; width: 227pt; height: 16pt">

    <div class="isi">
        <table width="100%" cellspacing="0" cellpadding="0">
            <tr>
                <td>
                    <div class="label">Kode booking</div>
                    <div class="kode">{{ $reservasi->kode_booking }}</div>
                </td>
                <td style="text-align: right; vertical-align: bottom; padding-bottom: 3pt">
                    <span class="status" style="background: {{ $warnaStatus }}">{{ $reservasi->labelStatus()[0] }}</span>
                </td>
            </tr>
        </table>

        <div class="garis"></div>

        {{-- rute: berangkat di kiri, tiba di kanan, lama perjalanan di tengah --}}
        <table width="100%" cellspacing="0" cellpadding="0">
            <tr>
                <td style="width: 42%; vertical-align: top">
                    <div class="jam">{{ $jadwal->waktu_berangkat->format('H:i') }}</div>
                    <div class="kota">{{ $jadwal->asal->kota }}</div>
                    <div class="kecil">{{ $jadwal->asal->nama_terminal }}</div>
                    <div class="kecil">{{ $jadwal->waktu_berangkat->translatedFormat('D, d M Y') }}</div>
                </td>
                <td style="width: 16%; text-align: center; vertical-align: top; padding-top: 6pt">
                    <div class="kecil">{{ $jadwal->durasi() }}</div>
                    <div style="border-top: 1pt solid #C8102E; margin-top: 2pt"></div>
                </td>
                <td style="width: 42%; text-align: right; vertical-align: top">
                    <div class="jam">{{ $jadwal->waktu_tiba->format('H:i') }}</div>
                    <div class="kota">{{ $jadwal->tujuan->kota }}</div>
                    <div class="kecil">{{ $jadwal->tujuan->nama_terminal }}</div>
                    <div class="kecil">{{ $jadwal->waktu_tiba->translatedFormat('D, d M Y') }}</div>
                </td>
            </tr>
        </table>

        <div class="garis"></div>

        <table width="100%" cellspacing="0" cellpadding="0" class="info">
            <tr>
                <td><div class="label">Penumpang</div><div class="nilai">{{ $reservasi->nama_penumpang }}</div></td>
                <td><div class="label">No. HP</div><div class="nilai">{{ $reservasi->no_hp }}</div></td>
            </tr>
            <tr>
                <td><div class="label">Bus</div><div class="nilai">{{ $jadwal->bus->kode_armada }}</div></td>
                <td><div class="label">Kelas</div><div class="nilai">{{ $jadwal->bus->namaKelas() }}</div></td>
            </tr>
            <tr>
                <td><div class="label">Kursi</div><div class="nilai">{{ $reservasi->daftarKursi() }}</div></td>
                <td><div class="label">Total</div><div class="nilai" style="color: #C8102E">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</div></td>
            </tr>
        </table>
    </div>

    {{-- garis sobekan tiket --}}
    <div class="sobek"></div>

    {{-- bagian bawah: qr untuk dipindai kru --}}
    <div class="stub">
        <table width="100%" cellspacing="0" cellpadding="0">
            <tr>
                <td style="width: 92pt; vertical-align: top"><img src="{{ $qrCode }}" style="width: 84pt; height: 84pt"></td>
                <td style="vertical-align: top; padding-top: 4pt">
                    <div class="nilai" style="color: #13294B">Tunjukkan QR ini kepada kru saat naik bus.</div>
                    <div class="kecil" style="margin-top: 4pt">Datang paling lambat 30 menit sebelum jam berangkat dan bawa kartu identitas.</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- kaki: garis livery dan identitas perusahaan --}}
    <div class="kaki">
        <div class="livery-merah"></div>
        <div class="livery-kuning"></div>
        <div class="kaki-isi">
            <b>PT Kanina Transportasi Nusantara</b><br>
            <span style="color: #C5CEDA">Jl. Raya Pantura Brangsong, Kabupaten Kendal</span>
        </div>
    </div>
</body>
</html>