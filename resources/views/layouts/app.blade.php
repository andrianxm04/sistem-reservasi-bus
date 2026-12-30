<!DOCTYPE html>
<html lang="id" data-theme="kanina">
<head>
    @include('partials.aset-head')
    <title>@yield('title', 'Beranda') - Kanina Trans</title>
</head>
<body class="min-h-screen flex flex-col bg-base-200">

    @include('partials.navbar')

    {{-- banner lebar penuh, hanya dipakai beranda --}}
    @yield('hero')

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    {{-- footer: gelombang tipis di atas, lalu informasi perusahaan --}}
    <footer class="mt-12 text-neutral-content">
        <svg class="block w-full h-10 text-neutral" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 40 C 360 0 720 0 1080 25 C 1260 38 1360 40 1440 30 L1440 60 L0 60 Z"/>
        </svg>
        <div class="bg-neutral">
            <div class="max-w-6xl mx-auto px-4 pb-8 pt-2 grid gap-8 md:grid-cols-[2fr_1fr_1fr] text-sm">
                <div>
                    <div class="flex items-center gap-2">
                                            <img src="{{ asset('img/logo-horizontal-putih.svg') }}" alt="Kanina Trans" class="h-12">
                    </div>
                    <p class="mt-4 font-semibold">PT Kanina Transportasi Nusantara</p>
                    <p class="text-white/75">Jl. Raya Pantura Brangsong, Kabupaten Kendal, Jawa Tengah</p>
                </div>
                <div>
                    <p class="font-semibold">Layanan</p>
                    <ul class="mt-2 space-y-1 text-white/75">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Cari jadwal</a></li>
                        <li><a href="{{ route('tiket.cetak') }}" class="hover:text-white">Cetak tiket</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white">Masuk</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold">Pembayaran</p>
                    <ul class="mt-2 space-y-1 text-white/75">
                        <li>Transfer bank</li>
                        <li>E-wallet</li>
                    </ul>
                </div>
            </div>
            <div class="garis-livery"></div>
            <p class="max-w-6xl mx-auto px-4 py-4 text-xs text-white/60">&copy; {{ date('Y') }} PT Kanina Transportasi Nusantara</p>
        </div>
    </footer>

    @include('partials.aset-script')

    @stack('scripts')
</body>
</html>
