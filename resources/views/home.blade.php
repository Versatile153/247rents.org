@extends('layouts.app1')

@section('content')
    <!-- CDNs -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert2 for Success Messages -->
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#0167B8'
                });
            });
        </script>
    @endif

    <style>
        :root {
            --primary: #0167B8; /* Navy */
            --secondary: #14B8A6; /* Teal */
            --accent: #F59E0B; /* Amber */
            --background: #F5F7FA; /* Light Gray */
            --text-dark: #1F2937; /* Dark Gray */
            --text-muted: #6B7280; /* Muted Gray */
        }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, var(--background), #E4E7EB);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            position: relative;
        }
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .scale-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .scale-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .btn {
            @apply relative overflow-hidden transition-all duration-300 ease-in-out transform hover:scale-105 bg-gradient-to-r from-primary to-secondary text-white font-semibold rounded-full px-6 py-3 text-sm sm:text-base;
        }
        .btn::before {
            content: '';
            @apply absolute inset-0 bg-accent opacity-0 transition-opacity duration-300;
            z-index: -1;
        }
        .btn:hover::before {
            opacity: 0.3;
        }
        .card {
            @apply bg-white/95 backdrop-blur-md rounded-xl shadow-lg border border-gray-100;
        }
        .wave-bg {
            @apply absolute top-0 left-0 w-full h-48 -z-10 opacity-10;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            opacity: 0.05;
            z-index: -1;
            width: 80%;
            max-width: 600px;
            pointer-events: none;
        }
        .venue-img {
            @apply w-full h-48 object-cover rounded-t-xl;
        }
        .notification-card {
            @apply transition-all duration-200 hover:bg-gray-50;
        }
        .widget-card {
            @apply transition-all duration-300;
        }
        .widget-container.customizing .widget-card {
            @apply opacity-50 hover:opacity-100 hover:ring-2 hover:ring-accent;
        }
        @media (max-width: 640px) {
            .btn {
                @apply px-4 py-2 text-xs;
            }
            .wave-bg {
                @apply h-32;
            }
            .venue-img {
                @apply h-40;
            }
            .text-4xl {
                @apply text-2xl;
            }
            .text-xl {
                @apply text-lg;
            }
        }
        @media (min-width: 768px) {
            .btn {
                @apply text-base;
            }
        }
    </style>

    <div class="container px-4 sm:px-6 py-12 sm:py-16 relative">
        <!-- Watermark -->
        <svg class="watermark" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M100 20C60 20 20 60 20 100C20 140 60 180 100 180C140 180 180 140 180 100C180 60 140 20 100 20ZM100 160C70 160 40 130 40 100C40 70 70 40 100 40C130 40 160 70 160 100C160 130 130 160 100 160Z" fill="var(--primary)"/>
            <text x="100" y="110" font-family="Poppins" font-size="20" font-weight="bold" fill="var(--primary)" text-anchor="middle">247Rent</text>
        </svg>

        <!-- Wave SVG -->
        <svg class="wave-bg" viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path fill="url(#wave-gradient)" d="M0,60L48,70C96,80,192,100,288,100C384,100,480,80,576,70C672,60,768,50,864,60C960,70,1056,90,1152,90C1248,90,1344,70,1392,60L1440,50V0H0Z"/>
            <defs>
                <linearGradient id="wave-gradient" x1="0" y1="120" x2="1440" y2="120">
                    <stop offset="0%" stop-color="var(--primary)"/>
                    <stop offset="100%" stop-color="var(--secondary)"/>
                </linearGradient>
            </defs>
        </svg>

        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-12 sm:mb-16 fade-in-up">
            <h1 class="text-3xl sm:text-4xl font-bold text-text-dark mb-4 sm:mb-0">
                Welcome, {{ auth()->user()->first_name ?? 'User' }}!
            </h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn font-semibold" aria-label="Log Out">
                    <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                </button>
            </form>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 fade-in-up">
            <div class="card stat-card p-6 scale-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-calendar-alt text-2xl text-primary mr-3"></i>
                    <h3 class="text-lg font-semibold text-text-dark">Latest Props</h3>
                </div>
                @php
                    use App\Models\Item;
                    use Carbon\Carbon;
                    $oneWeekAgo = Carbon::now()->subWeek();
                    $recentItemCount = Item::where('approved', 'yes')->where('created_at', '>=', $oneWeekAgo)->count();
                @endphp
                <p class="text-3xl font-bold text-text-dark">{{ $recentItemCount }}</p>
                <a href="#latest" class="text-primary text-sm font-medium hover:underline mt-4 inline-block" aria-label="View New Items">
                    View New Items
                </a>
            </div>
            <div class="card stat-card p-6 scale-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-list text-2xl text-primary mr-3"></i>
                    <h3 class="text-lg font-semibold text-text-dark">Available Listings</h3>
                </div>
                <p class="text-3xl font-bold text-text-dark">{{ \App\Models\Item::where('approved', 'yes')->count() }}</p>
                <a href="/247rents/search" class="text-primary text-sm font-medium hover:underline mt-4 inline-block" aria-label="View Listings">
                    View Listings
                </a>
            </div>
            <div class="card stat-card p-6 scale-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-money-bill-wave text-2xl text-primary mr-3"></i>
                    <h3 class="text-lg font-semibold text-text-dark">Total Rentings</h3>
                </div>
                @php
                    use App\Models\Booking;
                    $userBookingCount = Booking::where('user_id', auth()->id())->count();
                @endphp
                <p class="text-3xl font-bold text-text-dark">{{ number_format($userBookingCount) }}</p>
                <a href="/mybookings" class="text-primary text-sm font-medium hover:underline mt-4 inline-block" aria-label="View Rents">
                    View Rents
                </a>
            </div>
            <div class="card stat-card p-6 scale-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-star text-2xl text-primary mr-3"></i>
                    <h3 class="text-lg font-semibold text-text-dark">Average Rating</h3>
                </div>
                <p class="text-3xl font-bold text-text-dark">{{ $averageRating ?? 4.5 }}/5</p>
                <a href="/247rents/search" class="text-primary text-sm font-medium hover:underline mt-4 inline-block" aria-label="View Reviews">
                    Get Started
                </a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card stat-card p-6 sm:p-8 mb-12 fade-in-up">
            <div class="flex items-center mb-6">
                <i class="fas fa-bolt text-2xl text-primary mr-3"></i>
                <h2 class="text-xl font-semibold text-text-dark">Quick Actions</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="/247rents/search" class="btn font-semibold flex items-center justify-center" aria-label="Rent Item">
                    <i class="fas fa-search mr-2"></i> Rent Item
                </a>
                <a href="/settings" class="btn font-semibold flex items-center justify-center" aria-label="Update Profile">
                    <i class="fas fa-user-edit mr-2"></i> Update Profile
                </a>
            </div>
        </div>

        <!-- Latest Venue Listings -->
        <div class="card stat-card p-6 sm:p-8 mb-12 fade-in-up" id="latest">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <i class="fas fa-building text-2xl text-primary mr-3"></i>
                    <h2 class="text-xl font-semibold text-text-dark">Latest Prop Listings</h2>
                </div>
                <a href="{{ route('venues.index') }}" class="text-primary text-sm font-medium hover:underline" aria-label="View All Venues">
                    View All
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($latestVenues as $venue)
                    <div class="card venue-card scale-hover">
                        <img src="{{ $venue->image_path ? asset('storage/' . $venue->image_path) : 'https://placehold.co/400x300' }}"
                             alt="{{ $venue->name }}"
                             class="venue-img"
                             onerror="console.warn('Failed to load image for venue {{ $venue->name }}: {{ $venue->image_path }}')">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-text-dark">{{ $venue->name }}</h3>
                            <p class="text-sm text-text-muted">{{ $venue->location }}</p>
                            <p class="text-sm font-medium text-text-dark mt-1">₦{{ number_format($venue->price_per_day) }} / day</p>
                            <div class="flex items-center mt-2">
                                <i class="fas fa-star text-accent text-sm"></i>
                                <span class="text-sm font-medium text-text-muted ml-1">{{ number_format($venue->rating, 1) }}/5</span>
                            </div>
                            <a href="{{ route('venues.show', $venue->slug) }}"
                               class="btn text-sm px-4 py-2 mt-4 inline-block"
                               aria-label="View {{ $venue->name }}">
                                View Details
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-text-muted py-6">
                        <p>No venues available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Notifications -->
       <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" id="notifications">
    <div class="card stat-card p-6 sm:p-8 mb-12 fade-in-up">
        <div class="flex items-center mb-6">
            <i class="fas fa-bell text-2xl text-primary mr-3"></i>
            <h2 class="text-xl font-semibold text-text-dark">Recent Notifications</h2>
        </div>
        <div class="space-y-4">
            @if ($bookings->isEmpty())
                <div class="notification-card flex items-center justify-between border-b border-gray-200 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-lg text-blue-600 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-text-dark">No recent bookings found.</p>
                            <p class="text-xs text-text-muted">{{ now()->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            @else
                @foreach ($bookings as $booking)
                    <div class="notification-card flex items-center justify-between border-b border-gray-200 py-3">
                        <div class="flex items-center">
                            <i class="fas {{ $booking->status === 'confirmed' ? 'fa-check-circle text-green-600' : ($booking->status === 'cancelled' ? 'fa-times-circle text-red-600' : 'fa-info-circle text-blue-600') }} text-lg mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-text-dark">
                                    @php
                                        $message = match($booking->status) {
                                            'confirmed' => "Booking for {$booking->item->name} in {$booking->location} on {$booking->start_date->format('M d, Y')} is confirmed!",
                                            'cancelled' => "Booking for {$booking->item->name} in {$booking->location} on {$booking->start_date->format('M d, Y')} was cancelled.",
                                            default => "Booking for {$booking->item->name} in {$booking->location} on {$booking->start_date->format('M d, Y')} is pending.",
                                        };
                                        echo $message;
                                    @endphp
                                </p>
                                <p class="text-xs text-text-muted">{{ $booking->start_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary text-sm hover:underline" aria-label="View details for {{ $booking->item->name }} booking">
                            View
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="mt-6 flex justify-center">
            {{ $bookings->links() }}
        </div>
        <a href="/mybookings" class="text-primary text-sm font-medium hover:underline mt-6 inline-block text-center w-full" aria-label="View All Notifications">
            View All Notifications
        </a>
    </div>
</div>

        <!-- Widgets -->
        <div class="card stat-card p-6 sm:p-8 fade-in-up">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <i class="fas fa-th text-2xl text-primary mr-3"></i>
                    <h2 class="text-xl font-semibold text-text-dark">My Widgets</h2>
                </div>
                <button id="toggle-widgets" class="text-primary text-sm font-medium hover:underline" aria-label="Toggle Widgets">
                    Customize
                </button>
            </div>
            <div id="widget-container" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="widget-card bg-white p-4 rounded-lg shadow">
                    <h3 class="text-sm font-semibold text-text-dark mb-2">Upcoming Events</h3>
                    <p class="text-xs text-text-muted">Placeholder calendar widget.</p>
                </div>
                <div class="widget-card bg-white p-4 rounded-lg shadow">
                    <h3 class="text-sm font-semibold text-text-dark mb-2">Booking Trends</h3>
                    <p class="text-xs text-text-muted">Placeholder analytics chart.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB Partial -->
    @include('partials.fab')

    <script>
        // Widget customization toggle
        document.getElementById('toggle-widgets')?.addEventListener('click', () => {
            const widgetContainer = document.getElementById('widget-container');
            if (widgetContainer) {
                widgetContainer.classList.toggle('customizing');
                Swal.fire({
                    icon: 'info',
                    title: 'Customize Widgets',
                    text: 'Widget customization is a placeholder. Implement selection UI here.',
                    confirmButtonColor: '#0167B8'
                });
            }
        });
    </script>
@endsection