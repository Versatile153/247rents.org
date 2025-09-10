@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
    :root {
        --primary: #2c3e50;
        --secondary: #e67e22;
        --accent: #3498db;
        --success: #2ecc71;
    }
    .card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    .btn {
        transition: all 0.3s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #2c3e50;
    }
    .form-input {
        transition: border-color 0.2s ease;
    }
    .form-input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
    }
</style>

<section class="py-16 px-4 sm:px-8 lg:px-16 bg-gray-100 min-h-screen" style="margin-top:5rem;">
    <div class="max-w-lg mx-auto">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-8 text-center">Payment for Booking</h1>

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="card p-6 sm:p-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Booking Details</h2>
            <div class="text-sm text-gray-600 mb-6">
                <p class="mb-2"><strong>Booking:</strong> {{ $booking->name }}</p>
                <p class="mb-2"><strong>Location:</strong> {{ $booking->location }}</p>
                <p class="mb-2"><strong>Dates:</strong> {{ \Carbon\Carbon::parse($booking->start_date)->format('F j, Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('F j, Y') }}</p>
                <p class="mb-2"><strong>Total Amount:</strong> ₦{{ number_format($booking->total_price, 2) }}</p>
            </div>

            <form action="{{ route('bookings.process-payment', $booking->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="card_number" class="form-label block mb-1">Card Number</label>
                    <input type="text" id="card_number" name="card_number" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none" placeholder="1234 5678 9012 3456" required>
                    @error('card_number')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="expiry" class="form-label block mb-1">Expiry Date</label>
                        <input type="text" id="expiry" name="expiry" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none" placeholder="MM/YY" required>
                        @error('expiry')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="cvv" class="form-label block mb-1">CVV</label>
                        <input type="text" id="cvv" name="cvv" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none" placeholder="123" required>
                        @error('cvv')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label for="card_holder" class="form-label block mb-1">Card Holder Name</label>
                    <input type="text" id="card_holder" name="card_holder" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none" placeholder="John Doe" required>
                    @error('card_holder')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn w-full px-6 py-3 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700" style="background:#0185EA;">
                    <i class="fas fa-credit-card mr-2"></i>
                    Pay ₦{{ number_format($booking->total_price, 2) }}
                </button>
            </form>

            <a href="{{ route('bookings.my-bookings') }}" class="btn inline-flex items-center justify-center w-full mt-4 px-6 py-3 bg-gray-600 text-white rounded-lg font-medium hover:bg-gray-700">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Bookings
            </a>
        </div>
    </div>
</section>
@endsection