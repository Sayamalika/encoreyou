@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-2xl py-8" aria-labelledby="verify-title">
    <div class="auth-card">
        <h1 id="verify-title" class="auth-card-header">{{ __('Verify Your Email Address') }}</h1>

        <div class="auth-card-body text-sm leading-relaxed text-[#ECE9F1]">
            @if (session('resent'))
                <div class="auth-alert" role="alert">
                    {{ __('A fresh verification link has been sent to your email address.') }}
                </div>
            @endif

            <p>{{ __('Before proceeding, please check your email for a verification link.') }}</p>
            <div>
                {{ __('If you did not receive the email') }},
                <form class="inline" method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="auth-link">{{ __('click here to request another') }}</button>.
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
