@extends('layouts.app')

@section('content')
@php $asOrganizer = ($asOrganizer ?? false) || old('tipe') === 'organizer'; @endphp
<section class="mx-auto max-w-3xl py-8" aria-labelledby="register-title">
    <div class="auth-card">
        <h1 id="register-title" class="auth-card-header">
            {{ $asOrganizer ? 'Daftar sebagai Penyelenggara' : 'Daftar Akun EncoreYou' }}
        </h1>

        <div class="auth-card-body">
            @if ($asOrganizer)
                <p class="auth-alert">Akun penyelenggara akan diverifikasi Admin sebelum kamu bisa membuat konser.</p>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                @if ($asOrganizer)
                    <input type="hidden" name="tipe" value="organizer">
                @endif

                <div class="auth-field-row">
                    <label for="nama" class="auth-label">Nama Lengkap</label>
                    <div>
                        <input id="nama" type="text" class="auth-input @error('nama') border-red-400 @enderror" name="nama" value="{{ old('nama') }}" maxlength="100" required autocomplete="name" autofocus>
                        @error('nama')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <div>
                        <input id="email" type="email" class="auth-input @error('email') border-red-400 @enderror" name="email" value="{{ old('email') }}" maxlength="100" required autocomplete="email">
                        @error('email')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="no_hp" class="auth-label">No. HP (Opsional)</label>
                    <div>
                        <input id="no_hp" type="text" class="auth-input @error('no_hp') border-red-400 @enderror" name="no_hp" value="{{ old('no_hp') }}" maxlength="20" autocomplete="tel">
                        @error('no_hp')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                </div>

                @if ($asOrganizer)
                    <div class="auth-field-row">
                        <label for="nama_organizer" class="auth-label">Nama Penyelenggara</label>
                        <div>
                            <input id="nama_organizer" type="text" class="auth-input @error('nama_organizer') border-red-400 @enderror" name="nama_organizer" value="{{ old('nama_organizer') }}" maxlength="100" required>
                            @error('nama_organizer')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="auth-field-row">
                        <label for="kontak" class="auth-label">Kontak (Email / WhatsApp)</label>
                        <div>
                            <input id="kontak" type="text" class="auth-input @error('kontak') border-red-400 @enderror" name="kontak" value="{{ old('kontak') }}" maxlength="100" required>
                            @error('kontak')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                        </div>
                    </div>
                @endif

                <div class="auth-field-row">
                    <label for="password" class="auth-label">Password</label>
                    <div>
                        <input id="password" type="password" class="auth-input @error('password') border-red-400 @enderror" name="password" required autocomplete="new-password">
                        @error('password')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="password-confirm" class="auth-label">Konfirmasi Password</label>
                    <div>
                        <input id="password-confirm" type="password" class="auth-input" name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 sm:pl-[calc(33.333%+0.5rem)]">
                    <button type="submit" class="auth-submit">Daftar</button>
                    @if ($asOrganizer)
                        <a class="auth-link" href="{{ route('register') }}">Daftar sebagai pelanggan</a>
                    @else
                        <a class="auth-link" href="{{ route('organizer.register') }}">Daftar sebagai penyelenggara</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
