@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #1e40af; /* Indigo */
        --secondary: #06b6d4; /* Cyan */
        --accent: #db2777; /* Pink */
    }
    .card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(229, 231, 235, 0.5);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .btn-primary {
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        color: white;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .status-badge {
        @apply px-3 py-1 rounded-full text-xs font-medium;
    }
    .status-confirmed {
        @apply bg-green-100 text-green-800;
    }
    .status-cancelled {
        @apply bg-red-100 text-red-800;
    }
    .status-pending {
        @apply bg-yellow-100 text-yellow-800;
    }
</style>

<div class="relative min-h-screen bg-gradient-to-br from-blue-50 to-green-50 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- SVG Decorations -->
    <svg class="absolute top-0 left-0 transform -translate-x-1/4 -translate-y-1/4 opacity-10 w-64 h-64 text-blue-200" fill="none" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
        <circle cx="100" cy="100" r="100" fill="currentColor" />
    </svg>
    <svg class="absolute bottom-0 right-0 transform translate-x-1/4 translate-y-1/4 opacity-10 w-64 h-64 text-green-200" fill="none" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
        <rect width="200" height="200" fill="currentColor" />
    </svg>

    <div class="max-w-4xl mx-auto">
        <div class="card p-8 md:p-12 rounded-2xl fade-in">
            <div class="flex items-center mb-8">
                <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <i class="fas fa-bookmark text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-primary ml-4">Rent Details</h1>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Item Image -->
                <div>
                    <img src="{{ $booking->item->image_path ? asset('storage/' . $booking->item->image_path) : 'https://placehold.co/400x300' }}"
                         alt="{{ $booking->item->name }}"
                         class="w-full h-64 object-cover rounded-lg shadow-sm"
                         onerror="this.src='https://placehold.co/400x300';">
                </div>
                <!-- Booking Details -->
                <div class="space-y-6">
                    <div>
                        <p class="text-lg font-semibold text-gray-800">Item:</p>
                        <p class="text-xl text-gray-900">{{ $booking->item->name }}</p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-800">Location:</p>
                        <p class="text-xl text-gray-900">{{ $booking->item->location }}</p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-800">Status:</p>
                        <span class="status-badge {{ $booking->status === 'confirmed' ? 'status-confirmed' : ($booking->status === 'cancelled' ? 'status-cancelled' : 'status-pending') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-lg font-semibold text-gray-800">Start Date:</p>
                            <p class="text-xl text-gray-900">{{ $booking->start_date->format('M d, Y') }}</p>
                        </div>
                        @if ($booking->end_date)
                            <div>
                                <p class="text-lg font-semibold text-gray-800">End Date:</p>
                                <p class="text-xl text-gray-900">{{ $booking->end_date->format('M d, Y') }}</p>
                            </div>
                        @endif
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-800">Amenities:</p>
                        <p class="text-gray-900">{{ $booking->amenities_description ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-center">
                <a href="/mybookings"
                   class="btn-primary inline-block font-semibold py-3 px-8 rounded-full text-sm"
                   aria-label="View All Bookings">
                    View All Rentings
                </a>
            </div>
        </div>
    </div>
</div>
@endsection