@extends('layouts.app')

@section('title', 'Data Master: Pengguna — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data Master</h1>
        <p class="page-sub">Kelola akun pengguna beserta role-nya.</p>
    </div>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

@include('partials.master-tabs')

<form method="GET" class="mb-5 grid gap-3 md:grid-cols-[1fr_220px_auto]">
    <input type="text" name="q" class="field-input" placeholder="Cari nama atau email..." value="{{ request('q') }}">
    <select name="role" class="field-input">
        <option value="">Semua Role</option>
        @foreach ($roles as $r)
            <option value="{{ $r->id_role }}" @selected(request('role') == $r->id_role)>{{ $r->nama_role }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button class="btn btn-secondary">Filter</button>
        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline">Reset</a>
    </div>
</form>

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Role</th><th>Status</th><th class="w-[300px]">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td class="font-mono">{{ $u->id_user }}</td>
                    <td class="font-bold text-white">{{ $u->nama }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->no_hp ?: '-' }}</td>
                    <td><span class="badge badge-muted">{{ str_replace('_', ' ', $u->role->nama_role ?? '-') }}</span></td>
                    <td>@include('partials.status-badge', ['status' => $u->status])</td>
                    <td>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-outline btn-sm">Edit</a>
                            @if ($u->id_user !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.toggle', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-secondary btn-sm">{{ $u->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                @include('partials.delete-form', ['action' => route('admin.pengguna.destroy', $u), 'confirm' => 'Hapus pengguna ini?'])
                            @else
                                <span class="muted self-center">Akun kamu</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="tbl-empty">Tidak ada pengguna ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
