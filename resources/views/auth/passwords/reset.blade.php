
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
    .input-icon {
        background-repeat: no-repeat;
        background-position: 12px center;
        background-size: 20px;
        padding-left: 40px;
    }
</style>

<div class="container flex justify-center items-center min-h-screen px-4 sm:px-6">
    <div class="card shadow-xl p-6 sm:p-8 card-container mx-auto" style="width: 100%; max-width: 480px; background-color: #fff; border-radius: 1rem;">
        <!-- Header -->
        <div class="text-center mb-6">
            <img src="https://www.247rents.com/assets/images/logo.png" alt="247Rents Logo" class="h-10 mx-auto mb-4" style="width: 120px;">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy">
                Reset Your Password
            </h1>
            <p class="mt-2 text-sm sm:text-base text-gray-600">
                Enter your email and a new password to regain access to your 247Rents account.
            </p>
        </div>

        <!-- Reset Password Form -->
        <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block mb-2 text-sm font-medium text-navy">
                        {{ __('Email Address') }}
                    </label>
                    <div class="relative">
                        <input id="email" type="email" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy text-sm input-icon @error('email') border-red-500 @enderror" 
                               name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email"
                               style="background-image: url('https://www.247rents.com/assets/images/icons/email.svg')">
                        @error('email')
                            <span class="text-red-500 text-xs mt-1" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block mb-2 text-sm font-medium text-navy">
                        {{ __('Password') }}
                    </label>
                    <div class="relative">
                        <input id="password" type="password" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy text-sm input-icon @error('password') border-red-500 @enderror" 
                               name="password" required autocomplete="new-password" placeholder="Enter new password"
                               style="background-image: url('https://www.247rents.com/assets/images/icons/lock.svg')">
                        @error('password')
                            <span class="text-red-500 text-xs mt-1" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password-confirm" class="block mb-2 text-sm font-medium text-navy">
                        {{ __('Confirm Password') }}
                    </label>
                    <div class="relative">
                        <input id="password-confirm" type="password" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy text-sm input-icon" 
                               name="password_confirmation" required autocomplete="new-password" placeholder="Confirm new password"
                               style="background-image: url('https://www.247rents.com/assets/images/icons/lock.svg')">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center mt-4">
                    <button type="submit" class="btn btn-navy font-bold px-6 py-2 rounded-full text-sm sm:text-base w-full sm:w-auto">
                        {{ __('Reset Password') }}
                    </button>
                </div>
            </form>

            <!-- Back to Login -->
            <p class="mt-6 text-center text-sm text-gray-600">
                Remembered your password? <a href="{{ route('login') }}" class="text-navy font-medium hover:underline">Log In</a>
            </p>
        </div>
    </div>
</div>
@endsection
