@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-xl py-8" aria-labelledby="confirm-title">
    <div class="auth-card">
        <h1 id="confirm-title" class="auth-card-header">{{ __('Confirm Password') }}</h1>

        <div class="auth-card-body">
            <p class="text-sm text-[#ECE9F1]">{{ __('Please confirm your password before continuing.') }}</p>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <div class="auth-field">
                    <label for="password" class="auth-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="auth-input @error('password') border-red-400 @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <button type="submit" class="auth-submit">{{ __('Confirm Password') }}</button>

                    @if (Route::has('password.request'))
                        <a class="auth-link" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                    @endif
                </div>
            </form>
        </div>
</section>
@endsection
