
@php
    $jadwalTerdekat = $konser->jadwalKonser->first();

    // Mengambil dua nama kategori tiket untuk ditampilkan.
    $ticketCategoryNames = $konser->jadwalKonser
        ->flatMap(fn ($jadwal) => $jadwal->kategoriTiket->pluck('nama_kategori'))
        ->filter()
        ->unique()
        ->take(2)
        ->values();

    // Mencari harga tiket paling rendah.
    $minimumPrice = $konser->jadwalKonser
        ->flatMap(fn ($jadwal) => $jadwal->kategoriTiket)
        ->pluck('harga')
        ->filter(fn ($price) => is_numeric($price))
        ->map(fn ($price) => (float) $price)
        ->min();

    $dateLabel = $jadwalTerdekat?->tanggal
        ?->locale('id')
        ->translatedFormat('d M Y');

    $timeLabel = $jadwalTerdekat?->jam_mulai
        ? substr((string) $jadwalTerdekat->jam_mulai, 0, 5)
        : null;

    // Poster menggunakan public storage Laravel.
    $posterUrl = null;

    if ($konser->poster) {
        $posterPath = ltrim($konser->poster, '/');

        if (\Illuminate\Support\Str::startsWith($posterPath, ['http://', 'https://'])) {
            $posterUrl = $posterPath;
        } elseif (str_starts_with($posterPath, 'storage/')) {
            $posterUrl = asset($posterPath);
        } else {
            $posterUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($posterPath);
        }
    }
@endphp

<a href="{{ route('konser.show', $konser) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25] transition duration-300 hover:-translate-y-1 hover:border-[#7C6B8E] hover:shadow-xl hover:shadow-black/20">

    {{-- Poster konser --}}
    <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#473A54] via-[#282330] to-[#17151C]">

        @if ($posterUrl)
            <img
                src="{{ $posterUrl }}"
                alt="Poster {{ $konser->nama_konser }}"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
            >
        @else
            {{-- Tampilan pengganti jika poster belum tersedia --}}
            <div class="relative flex h-full flex-col justify-between overflow-hidden p-6">

                <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full border border-[#F2BE4A]/20"></div>

                <div class="absolute -bottom-16 -left-12 h-52 w-52 rounded-full border border-[#A996BC]/30"></div>

                <span class="relative text-[10px] font-extrabold tracking-[0.3em] text-[#F2BE4A]">
                    ENCOREYOU LIVE
                </span>

                <h3 class="relative max-w-[90%] font-display text-4xl font-extrabold uppercase leading-none text-white">
                    {{ \Illuminate\Support\Str::limit($konser->nama_konser, 38) }}
                </h3>

                <span class="relative text-[10px] font-bold tracking-[0.2em] text-[#C9BAD9]">
                    LIVE YOUR MOMENT
                </span>
            </div>
        @endif

        <div class="absolute left-4 top-4">
            <span class="rounded-md border border-[#F2BE4A]/40 bg-[#16151A]/85 px-3 py-1.5 text-[10px] font-extrabold tracking-wider text-[#F2BE4A] backdrop-blur-sm">
                TERVERIFIKASI
            </span>
        </div>
    </div>

    {{-- Informasi konser --}}
    <div class="flex flex-1 flex-col p-5">

        <p class="text-xs font-bold uppercase tracking-wider text-[#A996BC]">
            {{ $konser->organizer?->nama_organizer ?? 'Penyelenggara EncoreYou' }}
        </p>

        <h3 class="mt-2 line-clamp-2 min-h-[3.5rem] font-display text-2xl font-extrabold uppercase leading-tight text-white">
            {{ $konser->nama_konser }}
        </h3>

        <p class="mt-2 line-clamp-2 min-h-[2.5rem] text-xs leading-relaxed text-[#A7A2AE]">
            {{ $konser->deskripsi
                ? \Illuminate\Support\Str::limit(strip_tags($konser->deskripsi), 110)
                : 'Informasi konser akan diperbarui oleh penyelenggara.'
            }}
        </p>

        {{-- Jadwal --}}
        <div class="mt-5 flex items-center gap-3 border-t border-[#383242] pt-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#6D5D7D]/20 text-[#F2BE4A]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
            </div>

            <div>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#A7A2AE]">
                    Jadwal terdekat
                </p>

                <p class="mt-0.5 text-sm font-bold text-white">
                    {{ $dateLabel ?? 'Segera diumumkan' }}

                    @if ($timeLabel)
                        <span class="text-[#F2BE4A]"> · {{ $timeLabel }}</span>
                    @endif
                </p>
            </div>
        </div>

        {{-- Kategori tiket --}}
        <div class="mt-4 flex min-h-[30px] flex-wrap gap-2">
            @forelse ($ticketCategoryNames as $categoryName)
                <span class="rounded-md border border-[#6D5D7D]/50 bg-[#6D5D7D]/15 px-2.5 py-1 text-[10px] font-bold text-[#D7CBE3]">
                    {{ $categoryName }}
                </span>
            @empty
                <span class="text-xs text-[#A7A2AE]">
                    Kategori tiket belum tersedia
                </span>
            @endforelse
        </div>

        {{-- Harga --}}
        <div class="mt-auto flex items-end justify-between gap-3 border-t border-[#383242] pt-5">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#A7A2AE]">
                    Harga mulai
                </p>

                @if (! is_null($minimumPrice))
                    <p class="mt-1 font-mono text-lg font-bold text-[#F2BE4A]">
                        Rp{{ number_format($minimumPrice, 0, ',', '.') }}
                    </p>
                @else
                    <p class="mt-1 text-sm font-bold text-[#A7A2AE]">
                        Segera tersedia
                    </p>
                @endif
            </div>

            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A996BC]">
                EncoreYou
            </span>
        </div>

    </div>
</a>
