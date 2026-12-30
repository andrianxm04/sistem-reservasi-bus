<nav class="navbar bg-base-100 shadow-sm px-4 gap-2">
    <div class="flex-1">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('img/logo.svg') }}" alt="Logo Kanina Trans" class="w-9">
            <div class="leading-tight">
                <p class="font-bold text-lg text-secondary whitespace-nowrap">Kanina Trans</p>
                <p class="text-xs text-base-content/60 hidden sm:block">Aman, Nyaman, Tepat Waktu</p>
            </div>
        </a>
    </div>

    {{-- layar lebar (md ke atas): menu berjajar --}}
    <ul class="menu menu-horizontal hidden md:flex gap-1 font-semibold">
        @include('partials.menu')
    </ul>

    {{-- layar hp: tombol garis tiga, menu muncul ke bawah --}}
    <div class="dropdown dropdown-end md:hidden">
        <div tabindex="0" role="button" class="btn btn-ghost btn-square" aria-label="Buka menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </div>
        <ul tabindex="0" class="menu dropdown-content bg-base-100 rounded-box shadow mt-2 w-56 z-10 font-semibold">
            @include('partials.menu')
        </ul>
    </div>

    {{-- avatar akun: klik untuk membuka profil dan keluar --}}
    @auth
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-circle btn-secondary text-sm" aria-label="Menu akun">
                {{ Auth::user()->inisial() }}
            </div>
            <div tabindex="0"
                class="dropdown-content bg-base-100 rounded-box shadow mt-2 w-64 z-10 border border-base-300">
                <div class="px-4 py-3 border-b border-base-300">
                    <p class="font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-base-content/60 truncate">{{ Auth::user()->email }}</p>
                </div>
                <ul class="menu w-full font-semibold">
                    <li><a href="{{ route('profil.show') }}">Profil saya</a></li>
                    {{-- tombol langsung di li supaya seluruh baris bisa diklik, form-nya ada di bawah --}}
                    <li><button type="submit" form="form-keluar" class="text-error">Keluar</button></li>
                </ul>

                <form id="form-keluar" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    @endauth
</nav>
