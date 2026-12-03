@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-xl py-8" aria-labelledby="reset-title">
    <div class="auth-card">
        <h1 id="reset-title" class="auth-card-header">{{ __('Reset Password') }}</h1>

        <div class="auth-card-body">
            @if (session('status'))
                <div class="auth-alert" role="alert">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div class="auth-field">
                    <label for="email" class="auth-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="auth-input @error('email') border-red-400 @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">{{ __('Send Password Reset Link') }}</button>
            </form>
        </div>
    </div>
</section>
@endsection
