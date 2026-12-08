@extends('layouts.app')

@section('title', 'Konser Saya — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Konser Saya</h1>
        <p class="page-sub">Kelola jadwal, tiket, paket, dan petugas gate tiap konser.</p>
    </div>
    @if ($organizer->status_verifikasi === 'terverifikasi')
        <a href="{{ route('organizer.konser.create') }}" class="btn btn-primary">+ Tambah Konser</a>
    @endif
</div>

@if ($organizer->status_verifikasi !== 'terverifikasi')
    <div class="auth-alert mb-5">Organizer harus terverifikasi Admin sebelum bisa membuat konser. Status saat ini: {{ $organizer->status_verifikasi }}.</div>
@endif

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr>
                <th>Nama Konser</th>
                <th>Jadwal</th>
                <th>Paket</th>
                <th>Status</th>
                <th class="w-[260px]">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($konsers as $k)
                <tr>
                    <td class="align-top">
                        <div class="font-bold text-white">{{ $k->nama_konser }}</div>
                        @if ($k->catatan_verifikasi)
                            <div class="mt-1 text-xs font-semibold text-red-300">Catatan Admin: {{ $k->catatan_verifikasi }}</div>
                        @endif
                    </td>
                    <td class="align-top whitespace-nowrap">{{ $k->jadwal_konser_count }} jadwal</td>
                    <td class="align-top whitespace-nowrap">{{ $k->paket_count }} paket</td>
                    <td class="align-top whitespace-nowrap">@include('partials.status-badge', ['status' => $k->status])</td>
                    <td class="align-top">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('organizer.konser.show', $k) }}" class="btn btn-secondary btn-sm">Workspace</a>
                            <a href="{{ route('organizer.konser.edit', $k) }}" class="btn btn-outline btn-sm">Edit</a>
                            @if (in_array($k->status, ['draft', 'ditolak']))
                                @include('partials.delete-form', ['action' => route('organizer.konser.destroy', $k), 'confirm' => 'Hapus konser ini?'])
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="tbl-empty">Belum ada konser.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
