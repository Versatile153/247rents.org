@extends('layouts.app')

@section('content')
<!-- Font Awesome CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<!-- Tailwind CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<!-- Google Fonts: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #1e40af; /* Deep Blue */
        --secondary: #f97316; /* Vibrant Orange */
        --accent: #3b82f6; /* Bright Blue */
        --success: #10b981; /* Emerald Green */
        --whatsapp: #25D366;
        --whatsapp-hover: #22c55e;
        --background: #f1f5f9; /* Light Slate */
        --card-bg: rgba(255, 255, 255, 0.98);
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: var(--background);
        min-height: 100vh;
        overflow-x: hidden;
        position: relative;
        color: #1f2937;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(249, 115, 22, 0.1));
        z-index: -2;
    }

    body::after {
        content: 'Notifications';
        position: fixed;
        bottom: -20px;
        right: -20px;
        font-size: 8rem;
        font-weight: 900;
        color: rgba(59, 130, 246, 0.05);
        z-index: -1;
        transform: rotate(-45deg);
        pointer-events: none;
    }

    .card {
        background: var(--card-bg);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(59, 130, 246, 0.2);
        position: relative;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        background: linear-gradient(90deg, var(--accent), var(--secondary));
        padding: 8px 20px;
        border-radius: 20px 20px 0 0;
        color: white;
        font-weight: 600;
        font-size: 1.25rem;
    }

    .notification-item {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
        position: relative;
        border-left: 4px solid var(--accent);
    }

    .notification-item:hover {
        background: rgba(241, 245, 249, 0.95);
        transform: translateX(4px);
    }

    .notification-icon {
        font-size: 1.5rem;
        color: var(--accent);
        transition: transform 0.3s ease;
    }

    .notification-item:hover .notification-icon {
        transform: scale(1.15);
    }

    .notification-icon.item {
        color: var(--primary);
    }

    .notification-icon.booking {
        color: var(--success);
    }

    .notification-image {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid var(--accent);
        transition: transform 0.3s ease;
    }

    .notification-item:hover .notification-image {
        transform: scale(1.08);
    }

    .notification-content p {
        margin: 0;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .notification-content .title {
        font-weight: 600;
        color: var(--primary);
    }

    .notification-content .meta {
        color: #6b7280;
        font-size: 0.85rem;
    }

    .view-link {
        background: var(--accent);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.3s ease, transform 0.3s ease;
    }

    .view-link:hover {
        background: var(--primary);
        transform: translateY(-2px);
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.03); }
        100% { transform: scale(1); }
    }

    .slide-in {
        animation: slideIn 0.5s ease-out forwards;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .pulse {
        animation: pulse 2.5s infinite ease-in-out;
    }

    @media (max-width: 640px) {
        .card {
            padding: 16px;
        }
        .notification-item {
            flex-direction: column;
            align-items: flex-start;
            padding: 12px;
        }
        .notification-icon {
            font-size: 1.25rem;
        }
        .notification-image {
            width: 40px;
            height: 40px;
        }
        body::after {
            font-size: 5rem;
            bottom: 0;
            right: 0;
        }
        .view-link {
            width: 100%;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        h1 {
            font-size: 2.5rem;
        }
        .card-header {
            font-size: 1.1rem;
        }
    }
</style>

<section class="py-16 sm:py-24 px-4 sm:px-8 lg:px-16 min-h-screen relative">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-12 fade-in-up tracking-tight">Your Notifications</h1>

        <!-- Unread Notifications Count -->
        <div class="mb-8 text-center">
            <span class="inline-block bg-red-500 text-white text-sm font-semibold px-3 py-1 rounded-full pulse">
                {{ $unreadNotifications }} New Notification{{ $unreadNotifications != 1 ? 's' : '' }}
            </span>
        </div>

        <!-- New Items Notifications -->
        <div class="card mb-12 slide-in">
            <div class="card-header">New Items Available</div>
            <div class="p-6 sm:p-8">
                @if ($latestItems->isNotEmpty())
                    <div class="space-y-4" role="list" aria-label="New Items Notifications">
                        @foreach ($latestItems as $index => $item)
                            <div class="notification-item pulse" style="animation-delay: {{ $index * 0.2 }}s" role="alert" aria-label="New item notification for {{ $item->name }}">
                                @if ($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="notification-image">
                                @else
                                    <img src="https://via.placeholder.com/48x48?text=Item" alt="Placeholder" class="notification-image">
                                @endif
                                <i class="fas fa-bell notification-icon item"></i>
                                <div class="notification-content flex-1">
                                    <p class="title">{{ $item->name }}</p>
                                    <p class="meta">Added on {{ \Carbon\Carbon::parse($item->created_at)->format('M j, Y, g:i A') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600 text-base">No new items available at the moment.</p>
                @endif
            </div>
        </div>

        <!-- Approved Bookings Notifications -->
        <div class="card mb-12 slide-in">
            <div class="card-header">Approved Rentings</div>
            <div class="p-6 sm:p-8">
                @if ($approvedBookings->isNotEmpty())
                    <div class="space-y-4" role="list" aria-label="Approved Booking Notifications">
                        @foreach ($approvedBookings as $index => $booking)
                            <div class="notification-item pulse" style="animation-delay: {{ $index * 0.2 }}s" role="alert" aria-label="Approved booking notification for {{ $booking->name }}">
                                <i class="fas fa-check-circle notification-icon booking"></i>
                                <div class="notification-content flex-1">
                                    <p class="title">{{ $booking->name }} ({{ $booking->item ? $booking->item->name : 'Item' }})</p>
                                    <p>Dates: {{ \Carbon\Carbon::parse($booking->start_date)->format('M j, Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('M j, Y') }}</p>
                                    <p class="meta">Approved on {{ \Carbon\Carbon::parse($booking->updated_at)->format('M j, Y, g:i A') }}</p>
                                    <a href="{{ route('bookings.show', $booking->id) }}" class="view-link mt-2 inline-block">View Booking</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600 text-base">No confirmed rentings at the moment.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection