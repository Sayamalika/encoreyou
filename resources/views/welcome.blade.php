
@extends('layouts.app')

@section('title', 'EncoreYou — Temukan Konser Favoritmu')

@section('meta_description', 'Jelajahi konser dan pertunjukan langsung di EncoreYou. Temukan jadwal, kategori, dan harga tiket.')

@section('content')

{{-- =====================================================
     HERO SECTION
===================================================== --}}
<section class="relative isolate min-h-[32rem] overflow-hidden rounded-3xl border border-[#383242] bg-[#16151A]">
    <img
        src="{{ asset('images/hero-concert.jpg') }}"
        alt=""
        aria-hidden="true"
        fetchpriority="high"
        class="absolute inset-y-0 right-0 h-full w-full object-cover object-center opacity-80 lg:w-[72%]"
    >
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[1] home-hero-overlay"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[2] hidden home-hero-panel lg:block"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3] hidden home-hero-accent-gold lg:block"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3] hidden home-hero-accent-purple lg:block"></div>

    <div class="relative z-10 flex min-h-[32rem] items-center px-6 py-14 sm:px-10 sm:py-16 lg:min-h-[36rem] lg:px-16">
        <div class="max-w-3xl">
            <h1 class="max-w-3xl font-display text-5xl font-extrabold uppercase leading-[0.95] tracking-tight text-white sm:text-6xl lg:text-7xl">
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
                <a href="/konser"
                   class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-[#F2BE4A] px-6 text-sm font-extrabold text-[#16151A] transition hover:bg-[#E2AD38]">
                    Jelajahi Konser

                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<div id="upcoming-events" class="scroll-mt-28">
<section id="featured-events" class="pt-20">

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

    <section id="more-upcoming-events" class="pt-20">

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

</div>

@endsection
