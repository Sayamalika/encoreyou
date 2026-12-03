@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-xl py-8" aria-labelledby="login-title">
    <div class="auth-card">
        <h1 id="login-title" class="auth-card-header">{{ __('Login') }}</h1>

        <div class="auth-card-body">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div class="auth-field-row">
                    <label for="email" class="auth-label">{{ __('Email Address') }}</label>
                    <div>
                        <input id="email" type="email" class="auth-input @error('email') border-red-400 @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="auth-field-row">
                    <label for="password" class="auth-label">{{ __('Password') }}</label>
                    <div>
                        <input id="password" type="password" class="auth-input @error('password') border-red-400 @enderror" name="password" required autocomplete="current-password">

                        @error('password')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="sm:pl-[calc(33.333%+0.5rem)]">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm font-semibold text-[#ECE9F1]">
                        <input class="auth-checkbox" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        {{ __('Remember Me') }}
                    </label>
                </div>

                <div class="flex flex-wrap items-center gap-4 sm:pl-[calc(33.333%+0.5rem)]">
                    <button type="submit" class="auth-submit">{{ __('Login') }}</button>

                    @if (Route::has('password.request'))
                        <a class="auth-link" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
