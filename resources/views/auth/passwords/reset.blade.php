@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-xl py-8" aria-labelledby="reset-title">
    <div class="auth-card">
        <h1 id="reset-title" class="auth-card-header">{{ __('Reset Password') }}</h1>

        <div class="auth-card-body">
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="auth-field">
                    <label for="email" class="auth-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="auth-input @error('email') border-red-400 @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password" class="auth-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="auth-input @error('password') border-red-400 @enderror" name="password" required autocomplete="new-password">

                    @error('password')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password-confirm" class="auth-label">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" type="password" class="auth-input" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="auth-submit">{{ __('Reset Password') }}</button>
            </form>
        </div>
    </div>
</section>
@endsection
