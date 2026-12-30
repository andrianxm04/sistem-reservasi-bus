{{-- isi menu, dipakai dua kali di navbar: versi layar lebar dan versi dropdown HP --}}
<li><a href="{{ route('home') }}">Beranda</a></li>

@auth
    @if (auth()->user()->role === 'admin')
        <li><a href="{{ route('admin.dashboard') }}">Panel admin</a></li>
    @endif

    @if (auth()->user()->role === 'kru')
        <li><a href="{{ route('kru.jadwal') }}">Jadwal saya</a></li>
        <li><a href="{{ route('cek-tiket.index') }}">Cek Tiket</a></li>
    @endif

    @if (auth()->user()->role === 'pengguna')
        <li><a href="{{ route('tiket.index') }}">Tiket Saya</a></li>
    @endif
@else
    <li><a href="{{ route('tiket.cetak') }}">Cetak Tiket</a></li>
    <li><a href="{{ route('login') }}">Masuk</a></li>
    <li><a href="{{ route('register') }}" class="text-primary font-semibold">Daftar</a></li>
@endauth
