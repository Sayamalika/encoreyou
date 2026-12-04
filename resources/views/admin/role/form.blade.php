@extends('layouts.app')

@section('title', ($role->exists ? 'Edit' : 'Tambah') . ' Role — EncoreYou')

@section('content')
@php $terkunci = $role->exists && in_array($role->nama_role, $bawaan, true); @endphp
<div class="mx-auto max-w-xl">
    <a href="{{ route('admin.role.index') }}" class="back-link">&larr; Kembali ke Role</a>
    <h1 class="page-title mb-6 mt-2">{{ $role->exists ? 'Edit' : 'Tambah' }} Role</h1>

    <form method="POST" class="panel panel-body space-y-5"
          action="{{ $role->exists ? route('admin.role.update', $role) : route('admin.role.store') }}">
        @csrf
        @if ($role->exists) @method('PUT') @endif

        <div class="field">
            <label class="field-label" for="nama_role">Nama role</label>
            <input id="nama_role" type="text" name="nama_role" class="field-input" maxlength="30" required
                   value="{{ old('nama_role', $role->nama_role) }}" @readonly($terkunci)>
            <p class="field-hint">
                {{ $terkunci ? 'Nama role bawaan dipakai oleh sistem dan tidak bisa diubah.' : 'Huruf kecil, angka, dan garis bawah. Contoh: finance_staff' }}
            </p>
            @error('nama_role')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="field-label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="150" class="field-input">{{ old('deskripsi', $role->deskripsi) }}</textarea>
            @error('deskripsi')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.role.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
