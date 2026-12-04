@extends('layouts.app')

@section('title', 'Data Master: Kota — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data Master</h1>
        <p class="page-sub">Kota lokasi konser yang dipilih organizer saat membuat jadwal.</p>
    </div>
    <a href="{{ route('admin.kota.create') }}" class="btn btn-primary">+ Tambah Kota</a>
</div>

@include('partials.master-tabs')

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr><th>Kota</th><th>Provinsi</th><th>Dipakai jadwal</th><th>Status</th><th class="w-[200px]">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($kotas as $k)
                <tr>
                    <td class="font-bold text-white">{{ $k->nama_kota }}</td>
                    <td>{{ $k->provinsi ?: '-' }}</td>
                    <td class="font-mono">{{ $pemakaian[$k->nama_kota] ?? 0 }}</td>
                    <td>@include('partials.status-badge', ['status' => $k->status])</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.kota.edit', $k) }}" class="btn btn-outline btn-sm">Edit</a>
                            @include('partials.delete-form', ['action' => route('admin.kota.destroy', $k), 'confirm' => 'Hapus kota ini?'])
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="tbl-empty">Belum ada kota.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
