<!DOCTYPE html>
<html lang="id" data-theme="kanina">
<head>
    @include('partials.aset-head')
    <title>@yield('title', 'Dashboard') - Panel Admin Kanina Trans</title>
</head>
<body class="bg-base-200">
    {{-- drawer daisyui: di layar lebar sidebar selalu tampil, di hp dibuka lewat tombol garis tiga --}}
    <div class="drawer lg:drawer-open">
        <input id="sidebarAdmin" type="checkbox" class="drawer-toggle">

        <div class="drawer-content flex flex-col min-h-screen">
            {{-- bar atas: judul halaman dan avatar --}}
            <header class="bg-base-100 border-b border-base-300 h-16 px-4 lg:px-8 flex items-center gap-3">
                <label for="sidebarAdmin" class="btn btn-ghost btn-square lg:hidden" aria-label="Buka menu">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </label>
                <h1 class="text-lg font-bold flex-1 truncate">@yield('title', 'Dashboard')</h1>
                <p class="text-sm text-base-content/60 hidden sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
                @include('partials.avatar')
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @yield('content')
            </main>
        </div>

        {{-- sidebar --}}
        <div class="drawer-side z-20">
            <label for="sidebarAdmin" class="drawer-overlay" aria-label="Tutup menu"></label>

            <aside class="bg-secondary text-secondary-content w-64 min-h-full flex flex-col">
                <a href="{{ route('admin.dashboard') }}" class="h-16 px-5 flex items-center border-b border-white/10">
                    <img src="{{ asset('img/logo-horizontal-putih.svg') }}" alt="Kanina Trans" class="h-9">
                </a>

                @php
                    $menuAdmin = [
                        ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-4H4v4Z'],
                        ['admin.reservasi.index', 'admin.reservasi.*', 'Reservasi', 'M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4V7Zm6 0v12'],
                        ['admin.jadwal.index', 'admin.jadwal.*', 'Jadwal', 'M4 6h16v14H4V6Zm0 4h16M8 3v4m8-4v4'],
                        ['cek-tiket.index', 'cek-tiket.*', 'Cek tiket', 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h2v2h-2v-2Zm4 4h2v2h-2v-2Z'],
                    ];
                @endphp

                <ul class="menu w-full px-3 py-4 gap-1 font-semibold">
                    @foreach ($menuAdmin as [$rute, $pola, $teks, $ikon])
                        @php $aktif = request()->routeIs($pola); @endphp
                        <li>
                            <a href="{{ route($rute) }}"
                               class="{{ $aktif ? 'bg-white/10 text-white border-l-4 border-primary' : 'text-white/75 hover:text-white hover:bg-white/5 border-l-4 border-transparent' }} rounded-none rounded-r-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                     stroke-linejoin="round" aria-hidden="true">
                                    <path d="{{ $ikon }}"/>
                                </svg>
                                {{ $teks }}
                                @if ($rute === 'admin.reservasi.index' && $jumlahPerluVerifikasi > 0)
                                    <span class="badge badge-sm badge-accent ml-auto tabular-nums">{{ $jumlahPerluVerifikasi }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-auto px-3 pb-4">
                    <a href="{{ route('home') }}" class="btn btn-ghost btn-sm w-full justify-start text-white/75 hover:text-white">
                        Lihat website
                    </a>
                </div>
                <div class="garis-livery"></div>
            </aside>
        </div>
    </div>

    @include('partials.aset-script')
    @stack('scripts')
</body>
</html>