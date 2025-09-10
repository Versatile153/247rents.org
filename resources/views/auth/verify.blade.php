
@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 100%);
        margin: 0;
        padding: 0;
    }
    .card-container {
        animation: slideIn 0.5s ease-out;
    }
    @keyframes slideIn {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .btn-navy {
        background-color:#0185EA;
        color: white;
        transition: background-color 0.3s ease;
    }
    .btn-navy:hover {
        background-color:#0185EA;
    }
    .text-navy {
        color:#0185EA;
    }
</style>

<div class="container flex justify-center items-center min-h-screen px-4 sm:px-6">
    <div class="card shadow-xl p-6 sm:p-8 card-container mx-auto" style="width: 100%; max-width: 480px; background-color: #fff; border-radius: 1rem;">
        <!-- Welcome Text -->
        <div class="text-center mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy">
                Welcome to 247Rents!
            </h1>
            <p class="mt-2 text-sm sm:text-base text-gray-600">
                {{ __('Your premier platform for booking and listing event venues in Nigeria') }}
            </p>
        </div>

        <div class="text-center mb-4">
            <h2 class="text-lg font-semibold text-navy">
                {{ __('Verify Your Email Address') }}
            </h2>
        </div>

        <div class="card-body">
            @if (session('resent'))
                <div class="alert alert-success text-center mb-4 rounded-lg" role="alert" style="font-size: 14px; color: #000034; background-color: #e6f3fa; border-color: #b3d7ea;">
                    {{ __('A fresh verification link has been sent to your email address.') }}
                </div>
            @endif

            <p class="text-center text-sm sm:text-base text-navy mb-3">
                {{ __('Thank you for signing up with 247Rents!') }}
            </p>
            <p class="text-center text-sm sm:text-base text-navy mb-3">
                {{ __('To complete your registration, please check your email for the verification link.') }}
            </p>
            <p class="text-center text-sm sm:text-base text-navy font-semibold mb-4">
                {{ __('Didn’t receive the email?') }}
            </p>

            <form class="flex justify-center" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="btn btn-navy font-bold px-6 py-2 rounded-full text-sm sm:text-base w-full sm:w-auto">
                    {{ __('Request a New Verification Link') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection