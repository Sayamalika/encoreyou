<footer class="mt-auto border-t border-[#322D3B] bg-[#100F13] text-[#B6AFC2]">
    <div class="h-px w-full bg-gradient-to-r from-[#6D5D7D] via-[#F2BE4A] to-[#6D5D7D]"></div>

    <div class="mx-auto max-w-[1440px] px-4 py-4 sm:px-6 lg:px-8 lg:py-5">
        <div class="grid grid-cols-2 gap-x-4 gap-y-4 md:grid-cols-3 lg:grid-cols-12 lg:gap-x-6">

            {{-- Merek --}}
            <div class="col-span-2 min-w-0 md:col-span-2 lg:col-span-4">
                @include('partials.logo')
                <p class="mt-2 max-w-sm text-xs font-medium leading-relaxed">
                    Platform tiket konser dan acara langsung di Indonesia. Temukan, pesan, dan rasakan pengalaman panggung terbaik.
                </p>
            </div>

            {{-- Jelajahi --}}
            <div class="min-w-0 lg:col-span-2">
                <h3 class="footer-title">Jelajahi</h3>
                <ul class="mt-1.5 space-y-1 text-sm font-semibold">
                    <li><a href="{{ route('home') }}#featured-events" class="footer-link">Konser Unggulan</a></li>
                    <li><a href="{{ route('home') }}#upcoming-events" class="footer-link">Segera Hadir</a></li>
                    <li><a href="{{ Route::has('register') ? route('register') : '#' }}" class="footer-link">Akses Presale</a></li>
                </ul>
            </div>

            {{-- Bantuan --}}
            <div class="min-w-0 lg:col-span-3">
                <h3 class="footer-title">Bantuan</h3>
                <ul class="mt-1.5 space-y-1 text-sm font-semibold">
                    <li><a href="#" class="footer-link">Panduan Tiket</a></li>
                    <li><a href="#" class="footer-link">Info Masuk Venue</a></li>
                    <li>
                        <a href="mailto:concierge@encoreyou.id" class="footer-link inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-[#F2BE4A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <span class="min-w-0 break-all">concierge@encoreyou.id</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="min-w-0 lg:col-span-3">
                <h3 class="footer-title">Be our Part!</h3>
                <div class="mt-2 flex items-center gap-2">
                    @php
                        $socials = [
                            ['Instagram', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>'],
                            ['YouTube', '<path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12c0 1.3.1 2.6.4 3.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8Z"/><path d="m10 9 5 3-5 3V9Z"/>'],
                            ['Musik', '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>'],
                            ];
                    @endphp
                    @foreach ($socials as [$label, $path])
                        <a href="#" aria-label="EncoreYou {{ $label }}"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#6D5D7D]/60 bg-[#1F1D25] text-[#C9BAD9] transition-colors hover:border-[#F2BE4A] hover:text-[#F2BE4A]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $path !!}</svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-3 flex flex-col items-start justify-between gap-2 border-t border-white/10 pt-2 text-xs font-medium sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} EncoreYou Indonesia. Hak cipta dilindungi.</p>
        </div>
    </div>
</footer>
