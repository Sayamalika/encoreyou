
@extends('layouts.app')

@section('title', 'EncoreYou — Temukan Konser Favoritmu')

@section('meta_description', 'Jelajahi konser dan pertunjukan langsung di EncoreYou. Temukan jadwal, kategori, dan harga tiket tanpa harus login.')

@section('content')

{{-- =====================================================
     HERO SECTION
===================================================== --}}
<section class="relative isolate overflow-hidden rounded-3xl border border-[#383242] bg-gradient-to-br from-[#292331] via-[#1D1B23] to-[#16151A]">

    {{-- Dekorasi --}}
    <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full border border-[#A996BC]/10"></div>
    <div class="pointer-events-none absolute -right-12 -top-12 h-72 w-72 rounded-full border border-[#F2BE4A]/10"></div>
    <div class="pointer-events-none absolute bottom-0 right-0 h-72 w-72 bg-[#6D5D7D]/10 blur-3xl"></div>

    <div class="relative grid items-center gap-12 px-6 py-14 sm:px-10 sm:py-16 lg:grid-cols-[1.2fr_0.8fr] lg:px-16 lg:py-20">

        {{-- Hero kiri --}}
        <div>
            <h1 class="mt-7 max-w-3xl font-display text-5xl font-extrabold uppercase leading-[0.95] tracking-tight text-white sm:text-6xl lg:text-7xl">
                Temukan konser.
                <span class="mt-2 block text-[#F2BE4A]">
                    Ciptakan cerita.
                </span>
            </h1>

            <p class="mt-7 max-w-xl text-sm leading-7 text-[#C2BBCB] sm:text-base">
                Temukan pengalaman musik dan pertunjukan langsung yang
                ingin kamu rasakan. Jelajahi konser, lihat jadwal, dan
                temukan pilihan tiket dalam satu tempat.
            </p>

            <div class="mt-9 flex flex-wrap gap-3">
                <a href="#featured-events"
                   class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-[#F2BE4A] px-6 text-sm font-extrabold text-[#16151A] transition hover:bg-[#E2AD38]">
                    Jelajahi Konser

                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>

                <a href="#categories"
                   class="inline-flex h-12 items-center justify-center rounded-lg border border-[#8A789E]/60 bg-white/5 px-6 text-sm font-bold text-white transition hover:border-[#F2BE4A] hover:text-[#F2BE4A]">
                    Kategori Tiket
                </a>
            </div>
        </div>

        {{-- Hero kanan: ilustrasi tiket --}}
        <div class="relative mx-auto hidden w-full max-w-sm lg:block">

            <div class="absolute inset-0 rounded-full bg-[#6D5D7D]/30 blur-3xl"></div>

            <div class="relative rotate-3 overflow-hidden rounded-2xl border border-[#A996BC]/30 bg-[#211D29] p-7 shadow-2xl">

                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold tracking-[0.3em] text-[#F2BE4A]">
                        ENCOREYOU
                    </span>

                    <span class="rounded-full bg-[#F2BE4A]/10 px-3 py-1 text-[9px] font-bold tracking-wider text-[#F2BE4A]">
                        LIVE EVENT
                    </span>
                </div>

                <div class="my-12">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#A996BC]">
                        Feel the moment
                    </p>

                    <h2 class="mt-3 font-display text-6xl font-extrabold uppercase leading-[0.85] text-white">
                        Live
                        <span class="block text-[#F2BE4A]">Your</span>
                        Moment.
                    </h2>
                </div>

                <div class="border-t border-dashed border-[#A996BC]/50 pt-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-wider text-[#A7A2AE]">
                                Discover
                            </p>
                            <p class="mt-1 text-sm font-bold text-white">
                                Your next experience
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F2BE4A] text-[#16151A]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M9 18V5l12-2v13"/>
                                <circle cx="6" cy="18" r="3"/>
                                <circle cx="18" cy="16" r="3"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute -bottom-5 -left-8 rounded-xl border border-[#F2BE4A]/30 bg-[#16151A] px-5 py-3 shadow-xl">
                <p class="text-[9px] font-bold uppercase tracking-widest text-[#A7A2AE]">
                    Explore without limits
                </p>
                <p class="mt-1 text-sm font-extrabold text-[#F2BE4A]">
                    Your next show awaits.
                </p>
            </div>
        </div>

    </div>
</section>

<section id="featured-events" class="scroll-mt-28 pt-20">

    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

        <div>
            <div class="flex items-center gap-2">
                <span class="h-1 w-8 rounded-full bg-[#F2BE4A]"></span>

                <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#A996BC]">
                    Discover Your Next Experience
                </span>
            </div>

            <h2 class="mt-3 font-display text-4xl font-extrabold uppercase text-white sm:text-5xl">
                Konser Unggulan
            </h2>

            <p class="mt-2 max-w-xl text-sm text-[#A7A2AE]">
                Temukan berbagai pertunjukan yang telah disetujui
                dan memiliki jadwal konser mendatang.
            </p>
        </div>

        <div class="text-sm font-semibold text-[#A7A2AE]">
            Menampilkan
            <span class="text-[#F2BE4A]">
                {{ $featuredEvents->count() + $upcomingEvents->count() }}
            </span>
            konser
        </div>

    </div>

    @if ($featuredEvents->isNotEmpty())

        <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($featuredEvents as $konser)
                @include('partials.konser-card', ['konser' => $konser])
            @endforeach
        </div>

    @else

        <div class="mt-8 rounded-2xl border border-dashed border-[#6D5D7D]/50 bg-[#1F1D25] px-6 py-16 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#6D5D7D]/20 text-[#F2BE4A]">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
            </div>

            @if ($searchTerm !== '')
                <h3 class="mt-5 text-lg font-extrabold text-white">
                    Konser tidak ditemukan
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-[#A7A2AE]">
                    Tidak ada konser yang cocok dengan pencarian "{{ $searchTerm }}".
                    Coba gunakan kata kunci lainnya.
                </p>

                <a href="{{ route('home') }}#featured-events"
                   class="mt-6 inline-flex h-10 items-center rounded-lg bg-[#6D5D7D] px-5 text-sm font-bold text-white hover:bg-[#7C6B8E]">
                    Lihat Semua Konser
                </a>
            @else
                <h3 class="mt-5 text-lg font-extrabold text-white">
                    Belum Ada Konser Mendatang
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#A7A2AE]">
                    Saat ini belum ada konser yang dipublikasikan.
                    Silakan kunjungi kembali EncoreYou untuk menemukan
                    pengalaman live berikutnya.
                </p>
            @endif

        </div>

    @endif

</section>


{{-- =====================================================
     UPCOMING EVENTS
===================================================== --}}
@if ($upcomingEvents->isNotEmpty())

    <section id="upcoming-events" class="scroll-mt-28 pt-20">

        <div>
            <div class="flex items-center gap-2">
                <span class="h-1 w-8 rounded-full bg-[#6D5D7D]"></span>

                <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#A996BC]">
                    Don't Miss The Moment
                </span>
            </div>

            <h2 class="mt-3 font-display text-4xl font-extrabold uppercase text-white sm:text-5xl">
                Konser Mendatang
            </h2>

            <p class="mt-2 text-sm text-[#A7A2AE]">
                Pilihan konser lainnya yang dapat kamu jelajahi.
            </p>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($upcomingEvents as $konser)
                @include('partials.konser-card', ['konser' => $konser])
            @endforeach
        </div>

    </section>

@endif


{{-- =====================================================
     TICKET CATEGORIES
===================================================== --}}
<section id="categories" class="scroll-mt-28 pt-20">

    <div class="relative overflow-hidden rounded-2xl border border-[#6D5D7D]/40 bg-gradient-to-br from-[#2A2433] to-[#1F1D25] p-7 sm:p-10">

        <div class="absolute -right-12 -top-12 h-52 w-52 rounded-full border border-[#F2BE4A]/10"></div>

        <div class="relative">

            <div class="flex items-center gap-2">
                <span class="h-1 w-8 rounded-full bg-[#F2BE4A]"></span>

                <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#A996BC]">
                    Find Your Perfect Ticket
                </span>
            </div>

            <h2 class="mt-3 font-display text-3xl font-extrabold uppercase text-white sm:text-4xl">
                Kategori Tiket
            </h2>

            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#C2BBCB]">
                Kenali berbagai pilihan kategori tiket dari konser
                yang telah dipublikasikan di EncoreYou.
            </p>

            <div class="mt-7 flex flex-wrap gap-3">

                @forelse ($ticketCategories as $category)
                    <span class="inline-flex items-center gap-2 rounded-lg border border-[#A996BC]/40 bg-[#16151A]/50 px-4 py-2.5 text-sm font-bold text-white transition hover:border-[#F2BE4A] hover:text-[#F2BE4A]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F2BE4A]"></span>
                        {{ $category }}
                    </span>
                @empty
                    <p class="text-sm text-[#A7A2AE]">
                        Kategori tiket akan ditampilkan setelah konser
                        dan jadwal tiket dipublikasikan.
                    </p>
                @endforelse

            </div>

        </div>

    </div>

</section>
@endsection
