@extends('layouts.app')

@section('title', 'Dashboard Organizer — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Dashboard Organizer</h1>
        <p class="page-sub flex flex-wrap items-center gap-2">
            {{ $organizer->nama_organizer ?? 'Profil organizer belum dilengkapi' }}
            @if ($organizer)
                <span class="text-[#6D5D7D]">&middot;</span> Status:
                @include('partials.status-badge', ['status' => $organizer->status_verifikasi])
            @endif
        </p>
    </div>
    @if ($organizer?->status_verifikasi === 'terverifikasi')
        <a href="{{ route('organizer.konser.create') }}" class="btn btn-primary">+ Buat Konser</a>
    @else
        <a href="{{ route('organizer.profil-laporan.index', ['tab' => 'profil']) }}" class="btn btn-outline">Lengkapi Profil</a>
    @endif
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="stat-card border-[#383242]">
        <div class="stat-label">Total Konser</div>
        <div class="stat-value">{{ $stats['total_konser'] }}</div>
    </div>
    <div class="stat-card border-[#383242]">
        <div class="stat-label">Tiket Terjual</div>
        <div class="stat-value">{{ number_format($stats['tiket_terjual'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card border-[#F2BE4A]/40">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value !text-2xl text-[#F2BE4A]">Rp{{ number_format($stats['pendapatan'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card border-[#383242]">
        <div class="stat-label">Total Check-in</div>
        <div class="stat-value">{{ number_format($stats['checkin'], 0, ',', '.') }}</div>
    </div>
</div>

<section class="panel mt-8">
    <div class="flex items-center justify-between border-b border-[#383242] px-5 py-3.5">
        <h2 class="text-sm font-extrabold text-white">Daftar Konser &amp; Status Sponsor</h2>
        <a href="{{ route('organizer.konser.index') }}" class="auth-link">Lihat semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr><th>Nama Konser</th><th>Status</th><th>Nominal Sponsor</th><th>Jadwal</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($konsers as $k)
                    <tr>
                        <td class="font-bold text-white">{{ $k->nama_konser }}</td>
                        <td>@include('partials.status-badge', ['status' => $k->status])</td>
                        <td class="font-mono">Rp{{ number_format($k->nominal_sponsor, 0, ',', '.') }}</td>
                        <td>{{ $k->jadwalKonser->count() }} jadwal</td>
                        <td class="text-right"><a href="{{ route('organizer.konser.show', $k) }}" class="btn btn-outline btn-sm">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="tbl-empty">Belum ada konser terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
