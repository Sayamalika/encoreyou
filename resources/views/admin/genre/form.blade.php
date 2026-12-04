@extends('layouts.app')

@section('title', ($genre->exists ? 'Edit' : 'Tambah') . ' Genre — EncoreYou')

@section('content')
<div class="mx-auto max-w-xl">
    <a href="{{ route('admin.genre.index') }}" class="back-link">&larr; Kembali ke Genre</a>
    <h1 class="page-title mb-6 mt-2">{{ $genre->exists ? 'Edit' : 'Tambah' }} Genre</h1>

    <form method="POST" class="panel panel-body space-y-5"
          action="{{ $genre->exists ? route('admin.genre.update', $genre) : route('admin.genre.store') }}">
        @csrf
        @if ($genre->exists) @method('PUT') @endif

        <div class="field">
            <label class="field-label" for="nama_genre">Nama genre</label>
            <input id="nama_genre" type="text" name="nama_genre" class="field-input" maxlength="60" required
                   value="{{ old('nama_genre', $genre->nama_genre) }}">
            @if ($genre->exists)<p class="field-hint">Mengganti nama ikut memperbarui genre pada konser yang sudah memakainya.</p>@endif
            @error('nama_genre')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="field-label" for="status">Status</label>
            <select id="status" name="status" class="field-input" required>
                @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('status', $genre->status ?? 'aktif') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.genre.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
