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
        @foreach ($konsers as $konser)
            @include('partials.konser-card', ['konser' => $konser])
        @endforeach
    </div>
@else
    <div class="rounded-2xl border border-dashed border-[#6D5D7D]/50 bg-[#1F1D25] px-6 py-16 text-center">
        <h3 class="text-lg font-extrabold text-white">Konser tidak ditemukan</h3>
        <p class="mx-auto mt-2 max-w-md text-sm text-[#A7A2AE]">Belum ada konser yang cocok dengan filter pencarian. Coba kata kunci atau filter lain.</p>
    </div>
@endif
@endsection
