@extends('layouts.app')

@section('title', 'Data Master: Genre — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data Master</h1>
        <p class="page-sub">Genre musik yang dipilih organizer saat membuat konser.</p>
    </div>
    <a href="{{ route('admin.genre.create') }}" class="btn btn-primary">+ Tambah Genre</a>
</div>

@include('partials.master-tabs')

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr><th>Genre</th><th>Dipakai konser</th><th>Status</th><th class="w-[200px]">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($genres as $g)
                <tr>
                    <td class="font-bold text-white">{{ $g->nama_genre }}</td>
                    <td class="font-mono">{{ $pemakaian[$g->nama_genre] ?? 0 }}</td>
                    <td>@include('partials.status-badge', ['status' => $g->status])</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.genre.edit', $g) }}" class="btn btn-outline btn-sm">Edit</a>
                            @include('partials.delete-form', ['action' => route('admin.genre.destroy', $g), 'confirm' => 'Hapus genre ini?'])
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="tbl-empty">Belum ada genre.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
