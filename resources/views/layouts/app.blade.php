<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'EncoreYou — Live Concert & Event Ticket Marketplace')</title>
    <meta name="description" content="@yield('meta_description', 'Temukan konser, festival, tur K-Pop, malam jazz, dan pertunjukan orkestra di seluruh Indonesia melalui EncoreYou.')">
    <meta property="og:title" content="@yield('title', 'EncoreYou — Live Concert & Event Ticket Marketplace')">
    <meta property="og:description" content="@yield('meta_description', 'Temukan konser, festival, tur K-Pop, malam jazz, dan pertunjukan orkestra di seluruh Indonesia melalui EncoreYou.')">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Font: Manrope (teks), Barlow Condensed (judul), JetBrains Mono (angka/label) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=JetBrains+Mono:wght@500;600&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body
    class="flex min-h-screen flex-col bg-[#16151A] text-[#F7F5F9] font-medium antialiased selection:bg-[#F2BE4A]/30 selection:text-white">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#F2BE4A] focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-[#16151A]">
        Lewati ke konten utama
    </a>

    {{-- ===================== NAVBAR ===================== --}}
    @php
        $roleName = Auth::user()?->role?->nama_role;
        $cartCount = collect(session('cart', []))->sum(fn($line) => (int) ($line['quantity'] ?? 0));
        $menu = match ($roleName) {
            'admin' => [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                ['Verifikasi', 'admin.verifikasi.index', 'admin.verifikasi.*'],
                ['Transaksi', 'admin.transaksi.index', 'admin.transaksi.*'],
                [
                    'Data Master',
                    'admin.pengguna.index',
                    'admin.pengguna.*|admin.role.*|admin.metode.*|admin.genre.*|admin.kota.*',
                ],
            ],
            'organizer' => [
                ['Dashboard', 'organizer.dashboard', 'organizer.dashboard'],
                ['Konser Saya', 'organizer.konser.index', 'organizer.konser.*'],
                ['Profil & Laporan', 'organizer.profil-laporan.index', 'organizer.profil-laporan.*'],
            ],
            'petugas_gate' => [
                ['Check-In', 'gate.checkin.index', 'gate.checkin.*'],
            ],
            default => [['Jelajahi', 'konser.index', 'konser.*']],
        };
        $menu = array_values(array_filter($menu, fn($item) => Route::has($item[1])));
        $isActive = fn(string $patterns) => collect(explode('|', $patterns))->contains(
            fn($pt) => request()->routeIs($pt),
        );
    @endphp

    <header id="top" class="sticky top-0 z-40 border-b border-[#2E2937] bg-[#16151A]/95 backdrop-blur-md">
        <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

            {{-- Kiri: Logo + navigasi utama --}}
            <div class="flex shrink-0 items-center gap-7">
                <a href="{{ url('/') }}" aria-label="EncoreYou Beranda"
                    class="rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#F2BE4A]">
                    @include('partials.logo')
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-6 xl:flex">
                    @if (in_array($roleName, ['admin', 'organizer', 'petugas_gate'], true))
                        @foreach ($menu as [$label, $routeName, $pattern])
                            <a href="{{ route($routeName) }}"
                                class="nav-link {{ $isActive($pattern) ? '!text-[#F2BE4A]' : '' }}">{{ $label }}</a>
                        @endforeach
                    @else
                        <a href="{{ route('home') }}#upcoming-events"
                            class="nav-link {{ $isActive('home') ? '!text-[#F2BE4A]' : '' }}">Beranda</a>
                        <a href="{{ route('konser.index') }}"
                            class="nav-link {{ $isActive('konser.*') ? '!text-[#F2BE4A]' : '' }}">Jelajahi</a>
                        <a href="{{ route('cart.index') }}"
                            class="nav-link {{ $isActive('cart.*|checkout.*') ? '!text-[#F2BE4A]' : '' }}">Keranjang
                            ({{ $cartCount }})</a>
                        @if ($roleName === 'customer')
                            <a href="{{ route('customer.pesanan.index') }}"
                                class="nav-link {{ $isActive('customer.pesanan.*') ? '!text-[#F2BE4A]' : '' }}">Pesanan</a>
                            @if (Route::has('customer.tiket.index'))
                                <a href="{{ route('customer.tiket.index') }}"
                                    class="nav-link {{ $isActive('customer.tiket.*') ? '!text-[#F2BE4A]' : '' }}">Tiket
                                    Saya</a>
                            @endif
                        @endif
                    @endif
                </nav>
            </div>

            {{-- Tengah: Kolom pencarian --}}
            <div
                class="{{ $roleName === 'petugas_gate' ? 'hidden' : 'hidden max-w-[440px] flex-1 md:flex lg:max-w-[480px]' }}">
                <form role="search" method="GET" action="{{ route('konser.index') }}" class="relative w-full">
                    <label for="navbar-search-desktop" class="sr-only">Cari acara</label>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9F8CB3]"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg>
                    <input id="navbar-search-desktop" type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari pengalaman tak terlupakan berikutnya..."
                        class="h-10 w-full rounded-lg border border-[#383242] bg-[#1F1D25] pl-10 pr-3 text-sm font-medium text-[#F7F5F9] placeholder:text-[#A7A2AE] transition-colors focus:border-[#7C6B8E] focus:bg-[#26232D] focus:outline-none focus:ring-2 focus:ring-[#F2BE4A]/35">
                </form>
            </div>

            {{-- Kanan (desktop): organizer, autentikasi --}}
            <div class="hidden shrink-0 items-center gap-3 lg:flex">
                @if (!in_array($roleName, ['admin', 'organizer', 'petugas_gate'], true))
                    <a href="{{ route('organizer.register') }}"
                        class="whitespace-nowrap px-2.5 py-2 text-sm font-semibold text-[#ECE9F1] transition-colors hover:text-[#F2BE4A]">
                        Jadi Penyelenggara
                    </a>

                    <span class="h-4 w-px bg-[#383242]" aria-hidden="true"></span>
                @endif

                @auth
                    <span class="max-w-[160px] truncate text-sm font-bold text-[#ECE9F1]">{{ Auth::user()->nama }}</span>
                    <span class="badge badge-muted">{{ str_replace('_', ' ', $roleName ?? '-') }}</span>
                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                        @csrf
                        <button type="submit"
                            class="h-10 cursor-pointer rounded-lg border border-[#8A789E]/50 bg-[#6D5D7D] px-4 text-sm font-bold text-white transition-colors hover:bg-[#7C6B8E]">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}"
                        class="inline-flex h-10 items-center whitespace-nowrap rounded-lg border border-[#8A789E]/50 bg-[#6D5D7D] px-4 text-sm font-bold text-white transition-colors hover:bg-[#7C6B8E]">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}"
                        class="inline-flex h-10 items-center whitespace-nowrap rounded-lg bg-[#F2BE4A] px-4 text-sm font-extrabold text-[#16151A] shadow-xs transition-colors hover:bg-[#E2AD38]">
                        Daftar
                    </a>
                @endauth
            </div>

            <div class="flex items-center gap-2 lg:hidden">

                <button id="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-lg border border-[#383242] bg-[#1F1D25] text-white hover:border-[#7C6B8E]">
                    <svg data-icon="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg data-icon="close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Drawer mobile --}}
        <div id="mobile-menu" class="hidden border-t border-[#2E2937] bg-[#16151A] px-4 pb-5 pt-4 lg:hidden">
            @if ($roleName !== 'petugas_gate')
                <form role="search" method="GET" action="{{ route('konser.index') }}" class="mb-3 md:hidden">
                    <label for="navbar-search-mobile" class="sr-only">Cari acara</label>
                    <input id="navbar-search-mobile" type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari acara..."
                        class="h-11 w-full rounded-lg border border-[#383242] bg-[#1F1D25] px-3 text-sm text-[#F7F5F9] placeholder:text-[#A7A2AE] focus:border-[#7C6B8E] focus:outline-none focus:ring-2 focus:ring-[#F2BE4A]/35">
                </form>
            @endif

            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
                @if (in_array($roleName, ['admin', 'organizer', 'petugas_gate'], true))
                    @foreach ($menu as [$label, $routeName, $pattern])
                        <a href="{{ route($routeName) }}"
                            class="mobile-link {{ $isActive($pattern) ? '!text-[#F2BE4A]' : '' }}">{{ $label }}</a>
                    @endforeach
                @else
                    <a href="{{ route('konser.index') }}"
                        class="mobile-link {{ $isActive('konser.*') ? '!text-[#F2BE4A]' : '' }}">Jelajahi</a>
                    <a href="{{ route('home') }}#upcoming-events"
                        class="mobile-link {{ $isActive('home') ? '!text-[#F2BE4A]' : '' }}">Acara Mendatang</a>
                    <a href="{{ route('cart.index') }}"
                        class="mobile-link {{ $isActive('cart.*|checkout.*') ? '!text-[#F2BE4A]' : '' }}">Keranjang
                        ({{ $cartCount }})</a>
                    @if ($roleName === 'customer')
                        <a href="{{ route('customer.pesanan.index') }}"
                            class="mobile-link {{ $isActive('customer.pesanan.*') ? '!text-[#F2BE4A]' : '' }}">Pesanan
                            Saya</a>
                        @if (Route::has('customer.tiket.index'))
                            <a href="{{ route('customer.tiket.index') }}"
                                class="mobile-link {{ $isActive('customer.tiket.*') ? '!text-[#F2BE4A]' : '' }}">Tiket
                                Saya</a>
                        @endif
                    @endif
                    <a href="{{ route('organizer.register') }}" class="mobile-link !text-[#A996BC]">Jadi
                        Penyelenggara</a>
                @endif
            </nav>

            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-[#2E2937] pt-4">
                @auth
                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="col-span-2">
                        @csrf
                        <button type="submit"
                            class="h-11 w-full rounded-lg bg-[#6D5D7D] text-sm font-bold text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}"
                        class="inline-flex h-11 items-center justify-center rounded-lg bg-[#6D5D7D] text-sm font-bold text-white">Masuk</a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}"
                        class="inline-flex h-11 items-center justify-center rounded-lg bg-[#F2BE4A] text-sm font-extrabold text-[#16151A]">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Pesan flash --}}
    @if (session('status') ||
            session('error') ||
            ($errors->any() && !request()->routeIs('login', 'register', 'organizer.register', 'password.*')))
        <div data-flash-container class="mx-auto mt-4 max-w-[1440px] space-y-2 px-4 sm:px-6 lg:px-8" role="status">
            @if (session('status'))
                <div
                    data-auto-dismiss
                    class="rounded-lg border border-[#F2BE4A]/40 bg-[#F2BE4A]/10 px-4 py-3 text-sm font-semibold text-[#F2BE4A] transition duration-300 ease-out">
                    {{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div
                    data-auto-dismiss
                    class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-200 transition duration-300 ease-out">
                    {{ session('error') }}</div>
            @endif
            @if ($errors->any() && !request()->routeIs('login', 'register', 'organizer.register', 'password.*'))
                <div
                    class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-200">
                    <ul class="list-disc space-y-0.5 pl-5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- ===================== KONTEN ===================== --}}
    <main id="main-content" class="mx-auto w-full max-w-[1440px] flex-1 px-4 py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- ===================== FOOTER ===================== --}}
    @include('partials.footer')

    <script>
        document.querySelectorAll('[data-auto-dismiss]').forEach(function (message) {
            window.setTimeout(function () {
                message.classList.add('pointer-events-none', 'opacity-0', '-translate-y-2');

                window.setTimeout(function () {
                    var container = message.closest('[data-flash-container]');
                    message.remove();

                    if (container && container.children.length === 0) {
                        container.remove();
                    }
                }, 300);
            }, 5000);
        });
    </script>

    {{-- Skrip drawer mobile (tanpa dependensi) --}}
    <script>
        (function() {
            var btn = document.getElementById('mobile-menu-toggle');
            var menu = document.getElementById('mobile-menu');
            if (!btn || !menu) return;
            btn.addEventListener('click', function() {
                var open = menu.classList.toggle('hidden') === false;
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                btn.querySelector('[data-icon="open"]').classList.toggle('hidden', open);
                btn.querySelector('[data-icon="close"]').classList.toggle('hidden', !open);
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
