@extends('layouts.app')

@section('title', ($metode->exists ? 'Edit' : 'Tambah') . ' Metode Pembayaran — EncoreYou')

@section('content')
<div class="mx-auto max-w-xl">
    <a href="{{ route('admin.metode.index') }}" class="back-link">&larr; Kembali ke Metode Pembayaran</a>
    <h1 class="page-title mb-6 mt-2">{{ $metode->exists ? 'Edit' : 'Tambah' }} Metode</h1>

    <form method="POST" class="panel panel-body space-y-5"
          action="{{ $metode->exists ? route('admin.metode.update', $metode) : route('admin.metode.store') }}">
        @csrf
        @if ($metode->exists) @method('PUT') @endif

        <div class="field">
            <label class="field-label" for="nama_metode">Nama metode</label>
            <input id="nama_metode" type="text" name="nama_metode" class="field-input" maxlength="50" required
                   value="{{ old('nama_metode', $metode->nama_metode) }}">
            @error('nama_metode')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field-label" for="jenis">Jenis</label>
                <select id="jenis" name="jenis" class="field-input" required>
                    @foreach (['transfer' => 'Transfer', 'e_wallet' => 'E-Wallet', 'va' => 'Virtual Account'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('jenis', $metode->jenis) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('jenis')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="field-label" for="status">Status</label>
                <select id="status" name="status" class="field-input" required>
                    @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $metode->status ?? 'aktif') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.metode.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
