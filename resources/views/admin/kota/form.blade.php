@extends('layouts.app')

@section('title', ($kota->exists ? 'Edit' : 'Tambah') . ' Kota — EncoreYou')

@section('content')
<div class="mx-auto max-w-xl">
    <a href="{{ route('admin.kota.index') }}" class="back-link">&larr; Kembali ke Kota</a>
    <h1 class="page-title mb-6 mt-2">{{ $kota->exists ? 'Edit' : 'Tambah' }} Kota</h1>

    <form method="POST" class="panel panel-body space-y-5"
          action="{{ $kota->exists ? route('admin.kota.update', $kota) : route('admin.kota.store') }}">
        @csrf
        @if ($kota->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field-label" for="nama_kota">Nama kota</label>
                <input id="nama_kota" type="text" name="nama_kota" class="field-input" maxlength="60" required
                       value="{{ old('nama_kota', $kota->nama_kota) }}">
                @error('nama_kota')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="field-label" for="provinsi">Provinsi</label>
                <input id="provinsi" type="text" name="provinsi" class="field-input" maxlength="60"
                       value="{{ old('provinsi', $kota->provinsi) }}">
                @error('provinsi')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>
        @if ($kota->exists)<p class="field-hint">Mengganti nama kota ikut memperbarui jadwal konser yang sudah memakainya.</p>@endif

        <div class="field">
            <label class="field-label" for="status">Status</label>
            <select id="status" name="status" class="field-input" required>
                @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('status', $kota->status ?? 'aktif') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.kota.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
