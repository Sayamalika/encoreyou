@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-3xl py-8" aria-labelledby="register-title">
    <div class="auth-card">
        <h1 id="register-title" class="auth-card-header">Daftar Akun EncoreYou</h1>

        <div class="auth-card-body">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="auth-field-row">
                    <label for="nama" class="auth-label">Nama Lengkap</label>
                    <div>
                        <input id="nama" type="text" class="auth-input @error('nama') border-red-400 @enderror" name="nama" value="{{ old('nama') }}" maxlength="100" required autocomplete="name" autofocus>

                        @error('nama')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <div>
                        <input id="email" type="email" class="auth-input @error('email') border-red-400 @enderror" name="email" value="{{ old('email') }}" maxlength="100" required autocomplete="email">

                        @error('email')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="no_hp" class="auth-label">No. HP (Opsional)</label>
                    <div>
                        <input id="no_hp" type="text" class="auth-input @error('no_hp') border-red-400 @enderror" name="no_hp" value="{{ old('no_hp') }}" maxlength="20" autocomplete="tel">

                        @error('no_hp')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="password" class="auth-label">Password</label>
                    <div>
                        <input id="password" type="password" class="auth-input @error('password') border-red-400 @enderror" name="password" required autocomplete="new-password">

                        @error('password')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="password-confirm" class="auth-label">Konfirmasi Password</label>
                    <div>
                        <input id="password-confirm" type="password" class="auth-input" name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>

                <div class="sm:pl-[calc(33.333%+0.5rem)]">
                    <button type="submit" class="auth-submit">Daftar</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
