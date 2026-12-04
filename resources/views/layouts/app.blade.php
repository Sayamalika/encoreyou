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
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=JetBrains+Mono:wght@500;600&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-[#16151A] text-[#F7F5F9] font-medium antialiased selection:bg-[#F2BE4A]/30 selection:text-white">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#F2BE4A] focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-[#16151A]">
        Lewati ke konten utama
    </a>

    {{-- ===================== NAVBAR ===================== --}}
    @php
        $roleName = Auth::user()?->role?->nama_role;
        $menu = match ($roleName) {
            'admin' => [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                ['Verifikasi', 'admin.verifikasi.index', 'admin.verifikasi.*'],
                ['Transaksi', 'admin.transaksi.index', 'admin.transaksi.*'],
                ['Data Master', 'admin.pengguna.index', 'admin.pengguna.*|admin.role.*|admin.metode.*|admin.genre.*|admin.kota.*'],
            ],
            'organizer' => [
                ['Dashboard', 'organizer.dashboard', 'organizer.dashboard'],
                ['Konser Saya', 'organizer.konser.index', 'organizer.konser.*'],
                ['Profil & Laporan', 'organizer.profil-laporan.index', 'organizer.profil-laporan.*'],
            ],
            default => [
                ['Jelajahi', 'konser.index', 'konser.*'],
            ],
        };
        $menu = array_values(array_filter($menu, fn ($item) => Route::has($item[1])));
        $isActive = fn (string $patterns) => collect(explode('|', $patterns))->contains(fn ($pt) => request()->routeIs($pt));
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
                    @if ($roleName === 'admin' || $roleName === 'organizer')
                        @foreach ($menu as [$label, $routeName, $pattern])
                            <a href="{{ route($routeName) }}" class="nav-link {{ $isActive($pattern) ? '!text-[#F2BE4A]' : '' }}">{{ $label }}</a>
                        @endforeach
                    @else
                        <a href="{{ route('home') }}#featured-events" class="nav-link">Jelajahi</a>
                        <a href="{{ route('home') }}#categories" class="nav-link">Kategori</a>
                        <a href="{{ route('home') }}#upcoming-events" class="nav-link">Acara Mendatang</a>
                    @endif
                </nav>
            </div>

            {{-- Tengah: Kolom pencarian --}}
            <div class="hidden max-w-[440px] flex-1 md:flex lg:max-w-[480px]">
                <form role="search" method="GET" action="{{ route('konser.index') }}" class="relative w-full">
                    <label for="navbar-search-desktop" class="sr-only">Cari acara</label>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9F8CB3]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input id="navbar-search-desktop" type="search" name="q" value="{{ request('q') }}"
                           placeholder="Cari pengalaman tak terlupakan berikutnya..."
                           class="h-10 w-full rounded-lg border border-[#383242] bg-[#1F1D25] pl-10 pr-3 text-sm font-medium text-[#F7F5F9] placeholder:text-[#A7A2AE] transition-colors focus:border-[#7C6B8E] focus:bg-[#26232D] focus:outline-none focus:ring-2 focus:ring-[#F2BE4A]/35">
                </form>
            </div>

            {{-- Kanan (desktop): organizer, bahasa, autentikasi --}}
            <div class="hidden shrink-0 items-center gap-3 lg:flex">
                @if (! in_array($roleName, ['admin', 'organizer'], true))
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
                    <svg data-icon="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg data-icon="close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </div>

        {{-- Drawer mobile --}}
        <div id="mobile-menu" class="hidden border-t border-[#2E2937] bg-[#16151A] px-4 pb-5 pt-4 lg:hidden">
            <form role="search" method="GET" action="{{ route('konser.index') }}" class="mb-3 md:hidden">
                <label for="navbar-search-mobile" class="sr-only">Cari acara</label>
                <input id="navbar-search-mobile" type="search" name="q" value="{{ request('q') }}" placeholder="Cari acara..."
                       class="h-11 w-full rounded-lg border border-[#383242] bg-[#1F1D25] px-3 text-sm text-[#F7F5F9] placeholder:text-[#A7A2AE] focus:border-[#7C6B8E] focus:outline-none focus:ring-2 focus:ring-[#F2BE4A]/35">
            </form>

            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
                @if ($roleName === 'admin' || $roleName === 'organizer')
                    @foreach ($menu as [$label, $routeName, $pattern])
                        <a href="{{ route($routeName) }}" class="mobile-link {{ $isActive($pattern) ? '!text-[#F2BE4A]' : '' }}">{{ $label }}</a>
                    @endforeach
                @else
                    <a href="{{ route('home') }}#featured-events" class="mobile-link">Jelajahi</a>
                    <a href="{{ route('home') }}#categories" class="mobile-link">Kategori</a>
                    <a href="{{ route('home') }}#upcoming-events" class="mobile-link">Acara Mendatang</a>
                    <a href="{{ route('organizer.register') }}" class="mobile-link !text-[#A996BC]">Jadi Penyelenggara</a>
                @endif
            </nav>

            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-[#2E2937] pt-4">
                @auth
                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="col-span-2">
                        @csrf
                        <button type="submit" class="h-11 w-full rounded-lg bg-[#6D5D7D] text-sm font-bold text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[#6D5D7D] text-sm font-bold text-white">Masuk</a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[#F2BE4A] text-sm font-extrabold text-[#16151A]">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Pesan flash --}}
    @if (session('status') || session('error') || ($errors->any() && ! request()->routeIs('login', 'register', 'organizer.register', 'password.*')))
        <div class="mx-auto mt-4 max-w-[1440px] space-y-2 px-4 sm:px-6 lg:px-8" role="status">
            @if (session('status'))
                <div class="rounded-lg border border-[#F2BE4A]/40 bg-[#F2BE4A]/10 px-4 py-3 text-sm font-semibold text-[#F2BE4A]">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-200">{{ session('error') }}</div>
            @endif
            @if ($errors->any() && ! request()->routeIs('login', 'register', 'organizer.register', 'password.*'))
                <div class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-200">
                    <ul class="list-disc space-y-0.5 pl-5">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- ===================== KONTEN ===================== --}}
    <main id="main-content" class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="mt-10 border-t border-[#322D3B] bg-[#100F13] text-[#B6AFC2]">
        <div class="h-[3px] w-full bg-gradient-to-r from-[#6D5D7D] via-[#F2BE4A] to-[#6D5D7D]"></div>

        <div class="mx-auto max-w-[1440px] px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">

                {{-- Merek --}}
                <div class="lg:col-span-4">
                    @include('partials.logo')
                    <p class="mt-4 max-w-sm text-sm font-medium leading-relaxed">
                        Platform tiket konser dan acara langsung di Indonesia. Temukan, pesan, dan rasakan pengalaman panggung terbaik.
                    </p>
                    <div class="mt-6 flex items-center gap-3">
                        @php
                            $socials = [
                                ['Instagram', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>'],
                                ['YouTube', '<path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12c0 1.3.1 2.6.4 3.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8Z"/><path d="m10 9 5 3-5 3V9Z"/>'],
                                ['Musik', '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>'],
                                ['Kemitraan', '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/>'],
                            ];
                        @endphp
                        @foreach ($socials as [$label, $path])
                            <a href="#" aria-label="EncoreYou {{ $label }}"
                               class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#6D5D7D]/60 bg-[#1F1D25] text-[#C9BAD9] transition-colors hover:border-[#F2BE4A] hover:text-[#F2BE4A]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $path !!}</svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Jelajahi --}}
                <div class="lg:col-span-2">
                    <h3 class="footer-title">Jelajahi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm font-semibold">
                        <li><a href="{{ route('home') }}#featured-events" class="footer-link">Konser Unggulan</a></li>
                        <li><a href="{{ route('home') }}#categories" class="footer-link">Kategori Acara</a></li>
                        <li><a href="{{ route('home') }}#upcoming-events" class="footer-link">Segera Hadir</a></li>
                        <li><a href="{{ Route::has('register') ? route('register') : '#' }}" class="footer-link">Akses Presale</a></li>
                    </ul>
                </div>

                {{-- Bantuan --}}
                <div class="lg:col-span-2">
                    <h3 class="footer-title">Bantuan</h3>
                    <ul class="mt-4 space-y-2.5 text-sm font-semibold">
                        <li><a href="#" class="footer-link">Panduan Tiket</a></li>
                        <li><a href="#" class="footer-link">Info Masuk Venue</a></li>
                        <li>
                            <a href="mailto:concierge@encoreyou.id" class="footer-link inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-[#F2BE4A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                <span>concierge@encoreyou.id</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Kemitraan --}}
                <div class="lg:col-span-2">
                    <h3 class="footer-title">Kemitraan</h3>
                    <ul class="mt-4 space-y-2.5 text-sm font-semibold">
                        <li><a href="{{ route('organizer.register') }}" class="footer-link">Jadi Penyelenggara</a></li>
                        <li><a href="#" class="footer-link">Suite Tiket Promotor</a></li>
                        <li><a href="#" class="footer-link">Kemitraan Venue</a></li>
                    </ul>
                </div>

                {{-- Legal --}}
                <div class="lg:col-span-2">
                    <h3 class="footer-title">Legal</h3>
                    <ul class="mt-4 space-y-2.5 text-sm font-semibold">
                        <li><a href="#" class="footer-link">Syarat Layanan</a></li>
                        <li><a href="#" class="footer-link">Kebijakan Privasi</a></li>
                        <li><a href="#" class="footer-link">Ticketing Fair Play</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-8 text-xs font-medium sm:flex-row sm:items-center">
                <p>&copy; {{ date('Y') }} EncoreYou Indonesia. Hak cipta dilindungi.</p>
                <p class="text-[#9F8CB3]">Hiburan langsung pilihan di Jakarta, Bandung, Bali &amp; sekitarnya.</p>
            </div>
        </div>
    </footer>

    {{-- Skrip drawer mobile (tanpa dependensi) --}}
    <script>
        (function () {
            var btn = document.getElementById('mobile-menu-toggle');
            var menu = document.getElementById('mobile-menu');
            if (!btn || !menu) return;
            btn.addEventListener('click', function () {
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
