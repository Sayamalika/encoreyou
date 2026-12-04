@extends('layouts.app')

@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Pengguna — EncoreYou')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('admin.pengguna.index') }}" class="back-link">&larr; Kembali ke Pengguna</a>
    <h1 class="page-title mb-6 mt-2">{{ $user->exists ? 'Edit' : 'Tambah' }} Pengguna</h1>

    <form method="POST" class="panel panel-body space-y-5"
          action="{{ $user->exists ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="field">
            <label class="field-label" for="nama">Nama</label>
            <input id="nama" type="text" name="nama" class="field-input" maxlength="100" required value="{{ old('nama', $user->nama) }}">
            @error('nama')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field-label" for="email">Email</label>
                <input id="email" type="email" name="email" class="field-input" maxlength="100" required value="{{ old('email', $user->email) }}">
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="field-label" for="no_hp">No. HP</label>
                <input id="no_hp" type="text" name="no_hp" class="field-input" maxlength="20" value="{{ old('no_hp', $user->no_hp) }}">
                @error('no_hp')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        @php $akunSendiri = $user->exists && $user->id_user === auth()->id(); @endphp
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field-label" for="id_role">Role</label>
                <select id="id_role" name="id_role" class="field-input" required @disabled($akunSendiri)>
                    @foreach ($roles as $r)
                        <option value="{{ $r->id_role }}" @selected((string) old('id_role', $user->id_role) === (string) $r->id_role)>{{ $r->nama_role }}</option>
                    @endforeach
                </select>
                @if ($akunSendiri)
                    <input type="hidden" name="id_role" value="{{ $user->id_role }}">
                    <p class="field-hint">Kamu tidak bisa mengubah role akunmu sendiri.</p>
                @endif
                @error('id_role')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="field-label" for="status">Status</label>
                <select id="status" name="status" class="field-input" required @disabled($akunSendiri)>
                    @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $user->status ?? 'aktif') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($akunSendiri)
                    <input type="hidden" name="status" value="{{ $user->status }}">
                @endif
                @error('status')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field-label" for="password">Password{{ $user->exists ? ' baru' : '' }}</label>
                <input id="password" type="password" name="password" class="field-input" autocomplete="new-password" @required(! $user->exists)>
                @if ($user->exists)<p class="field-hint">Kosongkan jika tidak ingin mengganti password.</p>@endif
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="field-label" for="password_confirmation">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="field-input" autocomplete="new-password" @required(! $user->exists)>
            </div>
        </div>

        <div class="flex gap-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
