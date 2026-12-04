@extends('layouts.app')

@section('title', ($konser->exists ? 'Edit' : 'Buat') . ' Konser — EncoreYou')

@section('content')
@php
    $genreSaatIni = old('genre', $konser->genre);
    $opsiGenre = $genres->all();
    if ($genreSaatIni && ! in_array($genreSaatIni, $opsiGenre, true)) {
        $opsiGenre[] = $genreSaatIni;
    }
@endphp
<div class="mx-auto max-w-3xl">
    <a href="{{ route('organizer.konser.index') }}" class="back-link">&larr; Kembali ke Konser Saya</a>
    <h1 class="page-title mb-6 mt-2">{{ $konser->exists ? 'Edit' : 'Buat' }} Konser</h1>

    <form method="POST" enctype="multipart/form-data" class="panel panel-body space-y-5"
          action="{{ $konser->exists ? route('organizer.konser.update', $konser) : route('organizer.konser.store') }}">
        @csrf
        @if ($konser->exists) @method('PUT') @endif

        <div class="field">
            <label class="field-label" for="nama_konser">Nama Konser</label>
            <input id="nama_konser" type="text" name="nama_konser" class="field-input" maxlength="150" required
                   value="{{ old('nama_konser', $konser->nama_konser) }}">
            @error('nama_konser')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field-label" for="genre">Genre</label>
                @if (count($opsiGenre))
                    <select id="genre" name="genre" class="field-input">
                        <option value="">Pilih genre</option>
                        @foreach ($opsiGenre as $g)
                            <option value="{{ $g }}" @selected($genreSaatIni === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                @else
                    <input id="genre" type="text" name="genre" class="field-input" maxlength="60" placeholder="Pop / Rock / Indie / Jazz" value="{{ $genreSaatIni }}">
                    <p class="field-hint">Admin belum mengisi master genre.</p>
                @endif
                @error('genre')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="field-label" for="batas_usia">Batas Usia Penonton</label>
                <select id="batas_usia" name="batas_usia" class="field-input" required>
                    @foreach (['Semua Umur', '13+', '17+', '18+', '21+'] as $usia)
                        <option value="{{ $usia }}" @selected(old('batas_usia', $konser->batas_usia ?: 'Semua Umur') === $usia)>{{ $usia }}</option>
                    @endforeach
                </select>
                @error('batas_usia')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="field">
            <label class="field-label" for="lineup">Lineup / Pengisi Acara</label>
            <textarea id="lineup" name="lineup" rows="3" class="field-input" placeholder="Contoh: Tulus, Hindia, Nadin Amizah, Feast">{{ old('lineup', $konser->lineup) }}</textarea>
            @error('lineup')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="field-label" for="deskripsi">Deskripsi Konser</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="field-input" placeholder="Ceritakan konsep acara, pengalaman penonton, dan informasi umum konser...">{{ old('deskripsi', $konser->deskripsi) }}</textarea>
            @error('deskripsi')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="field-label" for="syarat_ketentuan">Syarat &amp; Ketentuan</label>
            <textarea id="syarat_ketentuan" name="syarat_ketentuan" rows="4" class="field-input" placeholder="Contoh: Wajib membawa identitas resmi saat penukaran e-ticket, dilarang membawa senjata tajam...">{{ old('syarat_ketentuan', $konser->syarat_ketentuan) }}</textarea>
            @error('syarat_ketentuan')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="field-label" for="poster">Poster Konser (JPG/PNG maks 2 MB)</label>
            <input id="poster" type="file" name="poster" class="field-input" accept="image/*">
            @error('poster')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('organizer.konser.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
