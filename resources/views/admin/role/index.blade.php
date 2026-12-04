@extends('layouts.app')

@section('title', 'Data Master: Role — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data Master</h1>
        <p class="page-sub">Daftar role yang tersedia untuk pengguna.</p>
    </div>
    <a href="{{ route('admin.role.create') }}" class="btn btn-primary">+ Tambah Role</a>
</div>

@include('partials.master-tabs')

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr><th>Nama Role</th><th>Deskripsi</th><th>Pengguna</th><th class="w-[200px]">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($roles as $r)
                <tr>
                    <td>
                        <span class="font-bold text-white">{{ $r->nama_role }}</span>
                        @if (in_array($r->nama_role, $bawaan, true))
                            <span class="badge badge-muted ml-2">Bawaan</span>
                        @endif
                    </td>
                    <td>{{ $r->deskripsi ?: '-' }}</td>
                    <td class="font-mono">{{ $r->users_count }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.role.edit', $r) }}" class="btn btn-outline btn-sm">Edit</a>
                            @include('partials.delete-form', ['action' => route('admin.role.destroy', $r), 'confirm' => 'Hapus role ini?'])
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="tbl-empty">Belum ada role.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
