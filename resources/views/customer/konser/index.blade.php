@extends('layouts.app')

@section('title', 'Jelajahi Konser — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Jelajahi Konser</h1>
        <p class="page-sub">Temukan konser terbaru, bandingkan harga, dan pilih jadwal yang cocok.</p>
    </div>
</div>

<form method="GET" action="{{ route('konser.index') }}" class="panel panel-body mb-8 grid gap-3 md:grid-cols-[1fr_200px_200px_auto]">
    <input type="search" name="q" class="field-input" placeholder="Cari nama konser, lineup, atau lokasi..." value="{{ $filters['q'] }}">
    <select name="kota" class="field-input">
        <option value="">Semua Kota</option>
        @foreach ($daftarKota as $k)
            <option value="{{ $k }}" @selected($filters['kota'] === $k)>{{ $k }}</option>
        @endforeach
    </select>
    <select name="genre" class="field-input">
        <option value="">Semua Genre</option>
        @foreach ($daftarGenre as $g)
            <option value="{{ $g }}" @selected($filters['genre'] === $g)>{{ $g }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button class="btn btn-primary">Filter</button>
        @if ($filters['q'] || $filters['kota'] || $filters['genre'])
            <a href="{{ route('konser.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </div>
</form>

@if ($konsers->isNotEmpty())
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($konsers as $k)
            @php
                $firstJadwal = $k->jadwalKonser->first();
                $minHarga = $k->kategoriTiket->min('harga');
                $kotas = $k->jadwalKonser->pluck('kota')->filter()->unique()->implode(', ');
            @endphp
            <a href="{{ route('konser.show', $k) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25] transition duration-300 hover:-translate-y-1 hover:border-[#7C6B8E] hover:shadow-xl hover:shadow-black/20">
                <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#473A54] via-[#282330] to-[#17151C]">
                    @if ($k->poster)
                        <img src="{{ asset('storage/' . $k->poster) }}" alt="Poster {{ $k->nama_konser }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @else
                        <div class="flex h-full flex-col justify-between p-6">
                            <span class="text-[10px] font-extrabold tracking-[0.3em] text-[#F2BE4A]">ENCOREYOU LIVE</span>
                            <h3 class="font-display text-4xl font-extrabold uppercase leading-none text-white">{{ \Illuminate\Support\Str::limit($k->nama_konser, 38) }}</h3>
                            <span class="text-[10px] font-bold tracking-[0.2em] text-[#C9BAD9]">LIVE YOUR MOMENT</span>
                        </div>
                    @endif
                    <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                        @if ($k->genre)<span class="badge badge-warn bg-[#16151A]/85 backdrop-blur-sm">{{ $k->genre }}</span>@endif
                        <span class="badge badge-muted bg-[#16151A]/85 backdrop-blur-sm">{{ $k->batas_usia ?: 'Semua Umur' }}</span>
                    </div>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#A996BC]">{{ $k->organizer?->nama_organizer ?? 'Penyelenggara EncoreYou' }}</p>
                    <h3 class="mt-2 line-clamp-2 font-display text-2xl font-extrabold uppercase leading-tight text-white">{{ $k->nama_konser }}</h3>
                    @if ($k->lineup)
                        <p class="mt-2 truncate text-xs text-[#A7A2AE]">Lineup: {{ $k->lineup }}</p>
                    @endif

                    <div class="mt-4 space-y-1 border-t border-[#383242] pt-4 text-sm">
                        <p class="text-white">
                            {{ $firstJadwal ? $firstJadwal->tanggal->locale('id')->translatedFormat('d M Y') : 'Segera diumumkan' }}
                            @if ($k->jadwalKonser->count() > 1)
                                <span class="text-[#F2BE4A]">· +{{ $k->jadwalKonser->count() - 1 }} jadwal</span>
                            @endif
                        </p>
                        <p class="text-xs text-[#A7A2AE]">{{ $firstJadwal ? $firstJadwal->lokasi : '-' }}{{ $kotas ? " ({$kotas})" : '' }}</p>
                    </div>

                    <div class="mt-auto flex items-end justify-between gap-3 border-t border-[#383242] pt-5">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#A7A2AE]">Harga mulai</p>
                            @if (! is_null($minHarga))
                                <p class="mt-1 font-mono text-lg font-bold text-[#F2BE4A]">Rp{{ number_format($minHarga, 0, ',', '.') }}</p>
                            @else
                                <p class="mt-1 text-sm font-bold text-[#A7A2AE]">Segera tersedia</p>
                            @endif
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#A996BC] transition-colors group-hover:text-[#F2BE4A]">Lihat detail &rarr;</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@else
    <div class="rounded-2xl border border-dashed border-[#6D5D7D]/50 bg-[#1F1D25] px-6 py-16 text-center">
        <h3 class="text-lg font-extrabold text-white">Konser tidak ditemukan</h3>
        <p class="mx-auto mt-2 max-w-md text-sm text-[#A7A2AE]">Belum ada konser yang cocok dengan filter pencarian. Coba kata kunci atau filter lain.</p>
    </div>
@endif
@endsection
