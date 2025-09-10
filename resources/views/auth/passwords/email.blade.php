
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
        background-color: #000021;
    }
    .text-navy {
        color:#0185EA;
    }
</style>

<div class="container flex justify-center items-center min-h-screen px-4 sm:px-6">
    <div class="card shadow-xl p-6 sm:p-8 card-container mx-auto" style="width: 100%; max-width: 480px; background-color: #fff; border-radius: 1rem;">
        <!-- Header -->
        <div class="text-center mb-6">
            <img src="https://i.imgur.com/KkdoMUs.png" alt="247Rents Logo" class="h-10 mx-auto mb-4" style="width: 120px;">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy">
                Reset Your Password
            </h1>
            <p class="mt-2 text-sm sm:text-base text-gray-600">
                Forgot your password? We'll send a reset link to your email.
            </p>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <!-- Success Message -->
            @if (session('status'))
                <div class="alert alert-success text-center mb-4 rounded-lg" role="alert" style="font-size: 14px; color: #000034; background-color: #e6f3fa; border-color: #b3d7ea;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block mb-2 text-sm font-medium text-navy">
                        {{ __('Email Address') }}
                    </label>
                    <div class="relative">
                        <input id="email" type="email" class="form-control w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy text-sm @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">
                        @error('email')
                            <span class="text-red-500 text-xs mt-1" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center mt-4">
                    <button type="submit" class="btn btn-navy font-bold px-6 py-2 rounded-full text-sm sm:text-base w-full sm:w-auto">
                        {{ __('Send Password Reset Link') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Back to Login -->
        <p class="mt-6 text-center text-sm text-gray-600">
            Remembered your password? <a href="{{ route('login') }}" class="text-navy font-medium hover:underline">Log In</a>
        </p>
    </div>
</div>
@endsection
