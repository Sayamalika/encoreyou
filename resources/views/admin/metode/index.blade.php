@extends('layouts.app')

@section('title', 'Data Master: Metode Pembayaran — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data Master</h1>
        <p class="page-sub">Metode pembayaran yang bisa dipilih pembeli.</p>
    </div>
    <a href="{{ route('admin.metode.create') }}" class="btn btn-primary">+ Tambah Metode</a>
</div>

@include('partials.master-tabs')

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr><th>Nama</th><th>Jenis</th><th>Status</th><th class="w-[200px]">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($metodes as $m)
                <tr>
                    <td class="font-bold text-white">{{ $m->nama_metode }}</td>
                    <td>{{ ['transfer' => 'Transfer', 'e_wallet' => 'E-Wallet', 'va' => 'Virtual Account'][$m->jenis] ?? $m->jenis }}</td>
                    <td>@include('partials.status-badge', ['status' => $m->status])</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.metode.edit', $m) }}" class="btn btn-outline btn-sm">Edit</a>
                            @include('partials.delete-form', ['action' => route('admin.metode.destroy', $m), 'confirm' => 'Hapus metode ini?'])
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="tbl-empty">Belum ada metode pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
