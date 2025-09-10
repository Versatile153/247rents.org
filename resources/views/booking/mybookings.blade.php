@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary: #0284c7;
        --primary-hover: #026aa7;
        --success: #10b981;
        --success-hover: #059669;
        --danger: #ef4444;
        --danger-hover: #dc2626;
        --whatsapp: #25d366;
        --whatsapp-hover: #1ebe54;
        --download: #2563eb;
        --download-hover: #1e40af;
        --text-dark: #1f2a44;
        --text-gray: #4b5563;
        --text-light: #6b7280;
        --bg-light: #f9fafb;
        --card-bg: #ffffff;
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--bg-light);
        color: var(--text-dark);
        line-height: 1.5;
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 1rem;
    }

    .heading {
        font-size: clamp(1.5rem, 5vw, 1.875rem);
        font-weight: 700;
        text-align: center;
        margin-bottom: 1.5rem;
        color: var(--text-dark);
    }

    .alert {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.25rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .card {
        background: var(--card-bg);
        border-radius: 8px;
        box-shadow: var(--shadow);
        padding: 1.25rem;
        margin-bottom: 1.25rem;
        border-left: 4px solid var(--primary);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .card:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    .notification-section, .bookings-section {
        margin-bottom: 2rem;
    }

    .notification-item {
        background: #f9fafb;
        padding: 0.75rem;
        border-radius: 6px;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .notification-content p {
        margin: 0;
        font-size: 0.875rem;
        color: var(--text-dark);
    }

    .notification-content .title {
        font-weight: 600;
        font-size: 0.9375rem;
    }

    .notification-content .meta {
        color: var(--text-light);
        font-size: 0.75rem;
    }

    .booking-img-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .booking-img {
        width: 100%;
        max-width: 240px;
        height: auto;
        aspect-ratio: 4 / 3;
        object-fit: contain;
        border-radius: 6px;
        display: block;
    }

    .booking-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.75rem;
        font-size: 0.875rem;
        color: var(--text-gray);
        margin-bottom: 1rem;
    }

    .booking-info span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .booking-info .date::before { content: '📅'; }
    .booking-info .location::before { content: '📍'; }
    .booking-info .delivery-location::before { content: '🚚'; }
    .booking-info .quantities::before { content: '📦'; }
    .booking-info .price::before { content: '₦'; }
    .booking-info .status::before {
        font-size: 1rem;
    }
    .booking-info .status.pending::before { content: '⏳'; }
    .booking-info .status.approved::before { content: '✓'; color: var(--success); }
    .booking-info .status.canceled::before { content: '✗'; color: var(--danger); }
    .booking-info .logistics-fee::before { content: '🚛'; }
    .booking-info .handling-fee::before { content: '🧰'; }
    .booking-info .caution-fee::before { content: '⚠️'; }
    .booking-info .delivery-date::before { content: '🚚'; }
    .booking-info .event-time::before { content: '⏰'; }
    .booking-info .event-purpose::before { content: '🎯'; }
    .booking-info .phone::before { content: '📞'; }
    .booking-info .address::before { content: '🏠'; }
    .booking-info .email::before { content: '✉️'; }

    .item-details {
        margin-top: 0.75rem;
        font-size: 0.875rem;
        color: var(--text-gray);
    }

    .item-details p {
        margin-bottom: 0.5rem;
    }

    .item-details strong {
        color: var(--text-dark);
    }

    .button-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        color: #fff;
        font-size: 0.875rem;
        font-weight: 500;
        transition: background 0.2s ease, transform 0.1s ease;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-view {
        background: var(--primary);
    }

    .btn-view:hover {
        background: var(--primary-hover);
    }

    .btn-whatsapp {
        background: var(--whatsapp);
    }

    .btn-whatsapp:hover {
        background: var(--whatsapp-hover);
    }

    .btn-bank {
        background: var(--primary);
    }

    .btn-bank:hover {
        background: var(--primary-hover);
    }

    .btn-download {
        background: var(--download);
    }

    .btn-download:hover {
        background: var(--download-hover);
    }

    .btn-generate {
        background: var(--success);
    }

    .btn-generate:hover {
        background: var(--success-hover);
    }

    .pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 1.5rem;
    }

    .pagination a, .pagination span {
        padding: 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        text-decoration: none;
        color: var(--text-dark);
        background: #f9fafb;
        font-size: 0.875rem;
        transition: background 0.2s ease;
    }

    .pagination a:hover {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    .pagination .current {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    .pagination .disabled {
        color: var(--text-light);
        cursor: not-allowed;
        pointer-events: none;
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.75);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: var(--card-bg);
        border-radius: 8px;
        padding: 1.25rem;
        max-width: 400px;
        width: 90%;
        box-shadow: var(--shadow);
        position: relative;
    }

    .modal-close {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: none;
        border: none;
        font-size: 1.25rem;
        cursor: pointer;
        color: var(--text-light);
        transition: color 0.2s ease;
    }

    .modal-close:hover {
        color: var(--text-dark);
    }

    .modal-content h2 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 1rem;
        text-align: center;
    }

    .modal-content p {
        font-size: 0.875rem;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
    }

    .modal-content p strong {
        color: var(--primary);
    }

    .btn-copy {
        background: var(--primary);
        color: #fff;
        padding: 0.75rem;
        border-radius: 6px;
        width: 100%;
        text-align: center;
        cursor: pointer;
        border: none;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .btn-copy:hover {
        background: var(--primary-hover);
    }

    .filter-nav {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .filter-nav a {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        color: var(--text-dark);
        font-size: 0.875rem;
        font-weight: 500;
        border: 1px solid #e5e7eb;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .filter-nav a.active {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    .filter-nav a:hover {
        background: var(--primary-hover);
        color: #fff;
        border-color: var(--primary-hover);
    }

    .item-list {
        margin-top: 0.75rem;
        padding-left: 1.25rem;
        font-size: 0.875rem;
        color: var(--text-gray);
    }

    .item-list li {
        list-style-type: disc;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 1024px) {
        .container {
            padding: 0.75rem;
        }

        .booking-img {
            max-width: 200px;
        }
    }

    @media (max-width: 768px) {
        .heading {
            font-size: 1.5rem;
        }

        .card {
            padding: 1rem;
        }

        .booking-img {
            max-width: 100%;
        }

        .btn {
            width: 100%;
            padding: 0.625rem;
        }

        .modal-content {
            padding: 1rem;
            width: 95%;
        }

        .pagination a, .pagination span {
            padding: 0.375rem 0.625rem;
            font-size: 0.8125rem;
        }

        .filter-nav {
            flex-direction: column;
            align-items: center;
        }

        .filter-nav a {
            width: 100%;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0.5rem;
        }

        .heading {
            font-size: 1.25rem;
        }

        .card {
            margin-bottom: 1rem;
            padding: 0.75rem;
        }

        .notification-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.5rem;
        }

        .booking-info {
            grid-template-columns: 1fr;
        }

        .button-group {
            gap: 0.375rem;
        }

        .btn {
            font-size: 0.8125rem;
        }

        .booking-img {
            max-width: 100%;
        }
    }
</style>

<section class="container" aria-labelledby="my-bookings-heading">
 <h1 class="heading" id="my-bookings-heading">My Bookings</h1>

<!--<div class="mt-4 p-4 border rounded-lg shadow-sm bg-white">-->
<!--    <h2 class="text-base sm:text-lg font-semibold text-gray-700 mb-3">Quick Action</h2>-->
<!--    <div class="flex flex-wrap gap-3">-->
        <!-- WhatsApp Button -->
<!--        <a href="https://wa.me/2347069921621?text={{ urlencode('Please, I want to check the availability for the items I booked') }}"-->
<!--           target="_blank"-->
<!--           class="flex items-center justify-center px-4 py-2 rounded-md text-white text-sm sm:text-base font-medium"-->
<!--           style="background-color: #25D366;">-->
<!--            <i class="fab fa-whatsapp mr-2"></i> Check Availability-->
<!--        </a>-->

        <!-- Book Again Button -->
<!--        <a href="/247rents/search"-->
<!--           class="flex items-center justify-center px-4 py-2 rounded-md text-white text-sm sm:text-base font-medium"-->
<!--           style="background-color: #0185EA;">-->
<!--            <i class="fas fa-calendar-plus mr-2"></i> Book Again-->
<!--        </a>-->
<!--    </div>-->
<!--</div>-->

    <!-- Feedback Messages -->
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error" role="alert">{{ session('error') }}</div>
    @endif

    <!-- Filter Navigation -->
    <nav class="filter-nav" role="navigation">
        <a href="?filter=single" class="{{ request()->query('filter', 'single') === 'single' ? 'active' : '' }}" aria-current="{{ request()->query('filter', 'single') === 'single' ? 'page' : 'false' }}">Single Bookings</a>
        <a href="?filter=multi" class="{{ request()->query('filter') === 'multi' ? 'active' : '' }}" aria-current="{{ request()->query('filter') === 'multi' ? 'page' : 'false' }}">Multi Bookings</a>
    </nav>

    <!-- Notifications Section -->
    <section class="notification-section" aria-labelledby="notifications-heading">
        <div class="card">
            <h2 id="notifications-heading" style="font-size: 1.25rem; margin-bottom: 1rem;">Notifications</h2>
            @if ($approvedBookings->isNotEmpty())
                <div>
                    @foreach ($approvedBookings as $booking)
                        <div class="notification-item" role="listitem">
                            <div class="notification-content">
                                <p class="title">{{ $booking->name }} ({{ $booking->item ? $booking->item->name : 'Item' }})</p>
                                <p>Dates: {{ \Carbon\Carbon::parse($booking->start_date)->format('M j, Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('M j, Y') }}</p>
                                <p class="meta">Approved on {{ \Carbon\Carbon::parse($booking->updated_at)->format('M j, Y, g:i A') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pagination" role="navigation">
                    {{ $approvedBookings->appends(['filter' => request()->query('filter', 'single')])->links() }}
                </div>
            @else
                <p style="color: var(--text-light); font-size: 0.875rem;">No approved bookings at the moment.</p>
            @endif
        </div>
    </section>

    <!-- Bookings Section -->
    <section class="bookings-section" aria-labelledby="bookings-heading">
        <h2 class="heading" id="bookings-heading">
            {{ request()->query('filter', 'single') === 'multi' ? 'Multi Bookings' : 'Single Bookings' }}
        </h2>

        @if (request()->query('filter', 'single') === 'single')
            @if ($bookings->isNotEmpty())
                <div role="list">
                    @foreach ($bookings as $booking)
                        <div class="card" role="listitem">
                            <div class="booking-img-container">
                                @if ($booking->item && $booking->item->image_path)
                                    <img src="{{ asset('storage/' . $booking->item->image_path) }}" class="booking-img" alt="{{ $booking->name }}" loading="lazy">
                                @else
                                    <img src="https://via.placeholder.com/240x180?text=Item" class="booking-img" alt="Placeholder" loading="lazy">
                                @endif
                            </div>

                            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">{{ $booking->name }}</h3>
                            <div class="booking-info">
                                <span class="date">{{ \Carbon\Carbon::parse($booking->start_date)->format('F j, Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('F j, Y') }}</span>
                                <span class="location">{{ $booking->location }}</span>
                                <span class="delivery-location">{{ $booking->delivery_location }}</span>
                                <span class="quantities">{{ $booking->guest_count }} quantities</span>
                                <span class="price">₦{{ number_format($booking->total_price, 2) }}</span>
                                <span class="status {{ strtolower($booking->status) }}">{{ ucfirst($booking->status) }}</span>
                            </div>

                            <div class="button-group">
                                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-view" aria-label="View details for {{ $booking->name }}">View Booking</a>
                                @if ($booking->status === 'pending')
                                    <a href="https://wa.me/2347069921621?text={{ urlencode('Inquiry about ' . ($booking->item ? $booking->item->name : $booking->name) . '. Booking Details: Quantity: ' . $booking->guest_count . ', Delivery Location: ' . $booking->delivery_location . ', Total: ₦' . number_format($booking->total_price, 2) . ', Image: ' . ($booking->item && $booking->item->image_path ? asset('storage/' . $booking->item->image_path) : 'https://via.placeholder.com/240x180?text=Item')) }}" target="_blank" class="btn btn-whatsapp" aria-label="Check availability via WhatsApp">Check Availability</a>
                                @endif
                                @if ($booking->status === 'confirmed')
                                    <button class="btn btn-bank" onclick="openModal()" aria-label="View bank details">View Bank Details</button>
                                    @if ($booking->invoice_path)
                                        <a href="{{ route('bookings.download-invoice', $booking->id) }}" class="btn btn-download" aria-label="Download invoice for {{ $booking->name }}">Download Invoice</a>
                                    @else
                                        <form action="{{ route('bookings.generate-invoice', $booking->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-generate" aria-label="Generate invoice for {{ $booking->name }}">Generate Invoice</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pagination" role="navigation">
                    {{ $bookings->appends(['filter' => 'single'])->links() }}
                </div>
            @else
                <div class="card" style="text-align: center; padding: 1.25rem;">
                    <p style="font-size: 0.875rem; color: var(--text-light);">No single bookings yet. <a href="/247rents/search" style="color: var(--primary); text-decoration: underline;">Explore items</a> to start.</p>
                </div>
            @endif
        @else
            @if ($multiBookings->isNotEmpty())
                <div role="list">
                    @foreach ($multiBookings as $multiBooking)
                        <div class="card" role="listitem">
                            <div class="booking-img-container">
                                @if ($multiBooking->items->isNotEmpty())
                                    @foreach ($multiBooking->items as $item)
                                        @if ($item->image_path)
                                            <img src="{{ asset('storage/' . $item->image_path) }}" class="booking-img" alt="{{ $item->pivot->name ?? $item->name }}" loading="lazy">
                                        @else
                                            <img src="https://via.placeholder.com/240x180?text={{ urlencode($item->pivot->name ?? $item->name) }}" class="booking-img" alt="Placeholder for {{ $item->pivot->name ?? $item->name }}" loading="lazy">
                                        @endif
                                    @endforeach
                                @else
                                    <img src="https://via.placeholder.com/240x180?text=Multi+Booking" class="booking-img" alt="Placeholder" loading="lazy">
                                @endif
                            </div>

                            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Multi Booking #{{ $multiBooking->id }}</h3>
                            <div class="booking-info">
                                <span class="date">{{ \Carbon\Carbon::parse($multiBooking->start_date)->format('F j, Y') }} - {{ \Carbon\Carbon::parse($multiBooking->end_date)->format('F j, Y') }}</span>
                                <span class="delivery-location">{{ $multiBooking->delivery_location ?? 'N/A' }}</span>
                                <span class="quantities">{{ $multiBooking->items->sum('pivot.quantity') }} quantities</span>
                                <span class="price">₦{{ number_format($multiBooking->total_price, 2) }}</span>
                                <span class="status {{ strtolower($multiBooking->status) }}">{{ ucfirst($multiBooking->status) }}</span>
                                @if ($multiBooking->logistics_fee)
                                    <span class="logistics-fee">₦{{ number_format($multiBooking->logistics_fee, 2) }} Logistics</span>
                                @endif
                                @if ($multiBooking->handling_fee)
                                    <span class="handling-fee">₦{{ number_format($multiBooking->handling_fee, 2) }} Handling</span>
                                @endif
                                @if ($multiBooking->caution_fee)
                                    <span class="caution-fee">₦{{ number_format($multiBooking->caution_fee, 2) }} Caution</span>
                                @endif
                                @if ($multiBooking->item_delivery_date)
                                    <span class="delivery-date">{{ \Carbon\Carbon::parse($multiBooking->item_delivery_date)->format('F j, Y') }}</span>
                                @endif
                                @if ($multiBooking->event_start_time && $multiBooking->event_end_time)
                                    <span class="event-time">{{ \Carbon\Carbon::parse($multiBooking->event_start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($multiBooking->event_end_time)->format('H:i') }}</span>
                                @endif
                                @if ($multiBooking->event_purpose)
                                    <span class="event-purpose">{{ $multiBooking->event_purpose }}</span>
                                @endif
                                @if ($multiBooking->phone_no)
                                    <span class="phone">{{ $multiBooking->phone_no }}</span>
                                @endif
                                @if ($multiBooking->address)
                                    <span class="address">{{ $multiBooking->address }}</span>
                                @endif
                                @if ($multiBooking->email)
                                    <span class="email">{{ $multiBooking->email }}</span>
                                @endif
                            </div>

                            @if ($multiBooking->special_requests)
                                <div class="item-details">
                                    <p><strong>Special Requests:</strong> {{ $multiBooking->special_requests }}</p>
                                </div>
                            @endif

                            <div class="item-list">
                                <p><strong>Items:</strong></p>
                                <ul>
                                    @foreach ($multiBooking->items as $item)
                                        <li>
                                            <div class="item-details">
                                                <p><strong>Name:</strong> {{ $item->pivot->name ?? $item->name }}</p>
                                                <p><strong>Price per Day:</strong> ₦{{ number_format($item->pivot->price_per_day ?? $item->price_per_day, 2) }}</p>
                                                <p><strong>Quantity:</strong> {{ $item->pivot->quantity }}</p>
                                                @if ($item->pivot->discount && $item->pivot->discount > 0)
                                                    <p><strong>Discount:</strong> {{ $item->pivot->discount }}% off</p>
                                                @endif
                                                @if ($item->pivot->location)
                                                    <p><strong>Location:</strong> {{ $item->pivot->location }}</p>
                                                @endif
                                                @if ($item->pivot->type)
                                                    <p><strong>Type:</strong> {{ $item->pivot->type }}</p>
                                                @endif
                                                @if ($item->pivot->category)
                                                    <p><strong>Category:</strong> {{ $item->pivot->category }}</p>
                                                @endif
                                                @if ($item->pivot->amenities_description)
                                                    <p><strong>Amenities:</strong> {{ $item->pivot->amenities_description }}</p>
                                                @endif
                                                @if ($item->pivot->rules)
                                                    <p><strong>Rules:</strong> {{ $item->pivot->rules }}</p>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="button-group">
                                <a href="{{ route('multi-bookings.show', $multiBooking->id) }}" class="btn btn-view" aria-label="View details for Multi Booking {{ $multiBooking->id }}">View Booking</a>
                                @if ($multiBooking->status === 'pending')
                                    <a href="https://wa.me/2347069921621?text={{ urlencode('Inquiry about Multi Booking #' . $multiBooking->id . '. Booking Details: Total Quantity: ' . $multiBooking->items->sum('pivot.quantity') . ', Delivery Location: ' . ($multiBooking->delivery_location ?? 'N/A') . ', Total: ₦' . number_format($multiBooking->total_price, 2) . ', Items: ' . $multiBooking->items->map(function($item) { return ($item->pivot->name ?? $item->name) . ' (Qty: ' . $item->pivot->quantity . ', Price/Day: ₦' . number_format($item->pivot->price_per_day ?? $item->price_per_day, 2) . ($item->pivot->discount && $item->pivot->discount > 0 ? ', Discount: ' . $item->pivot->discount . '%' : '') . ($item->pivot->location ? ', Location: ' . $item->pivot->location : '') . ($item->pivot->type ? ', Type: ' . $item->pivot->type : '') . ($item->pivot->category ? ', Category: ' . $item->pivot->category : '') . ($item->pivot->amenities_description ? ', Amenities: ' . $item->pivot->amenities_description : '') . ($item->pivot->rules ? ', Rules: ' . $item->pivot->rules : ''); })->implode('; ') . ', Image: ' . ($multiBooking->items->isNotEmpty() && $multiBooking->items->first()->image_path ? asset('storage/' . $multiBooking->items->first()->image_path) : 'https://via.placeholder.com/240x180?text=Multi+Booking')) }}" target="_blank" class="btn btn-whatsapp" aria-label="Check availability via WhatsApp">Check Availability</a>
                                @endif
                                @if ($multiBooking->status === 'approved')
                                    <button class="btn btn-bank" onclick="openModal()" aria-label="View bank details">View Bank Details</button>
                                    @if ($multiBooking->invoice_path)
                                        <a href="{{ route('multi-bookings.download-invoice', $multiBooking->id) }}" class="btn btn-download" aria-label="Download invoice for Multi Booking {{ $multiBooking->id }}">Download Invoice</a>
                                    @else
                                        <form action="{{ route('multi-bookings.generate-invoice', $multiBooking->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-generate" aria-label="Generate invoice for Multi Booking {{ $multiBooking->id }}">Generate Invoice</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pagination" role="navigation">
                    {{ $multiBookings->appends(['filter' => 'multi'])->links() }}
                </div>
            @else
                <div class="card" style="text-align: center; padding: 1.25rem;">
                    <p style="font-size: 0.875rem; color: var(--text-light);">No multi bookings yet. <a href="/multi-bookings/create" style="color: var(--primary); text-decoration: underline;">Create a multi booking</a> to start.</p>
                </div>
            @endif
        @endif
    </section>

    <!-- Navigation -->
    <nav class="navigation" role="navigation">
        <a href="/247rents/search" class="btn btn-view" aria-label="Browse available items">Browse Items</a>
        <a href="{{ url('/home') }}" class="btn btn-view" aria-label="Return to dashboard">Back to Dashboard</a>
        <button class="btn btn-bank" onclick="openModal()" aria-label="View bank details">View Bank Details</button>
    </nav>

    <!-- Bank Details Modal -->
    <div id="bankModal" class="modal" role="dialog" aria-labelledby="bank-modal-title" aria-hidden="true">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()" aria-label="Close modal">×</button>
            <h2 id="bank-modal-title">Bank Details</h2>
            <p><strong>Bank Name:</strong> Union Bank</p>
            <p><strong>Account Name:</strong> 247Rents</p>
            <p><strong>Account Number:</strong> 0234001627</p>
            <button class="btn-copy" onclick="copyBankDetails()" aria-label="Copy bank details">Copy Details</button>
        </div>
    </div>
</section>

<script>
    function openModal() {
        const modal = document.getElementById('bankModal');
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        modal.querySelector('.modal-close').focus();
    }

    function closeModal() {
        const modal = document.getElementById('bankModal');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = 'auto';
    }

    function copyBankDetails() {
        const bankDetails = `Bank Name: Union Bank\nAccount Name: 247Rents\nAccount Number: 0234001627`;
        navigator.clipboard.writeText(bankDetails).then(() => {
            alert('Bank details copied to clipboard!');
        }).catch(() => {
            alert('Failed to copy bank details.');
        });
    }

    document.getElementById('bankModal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('bankModal')) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.getElementById('bankModal').style.display === 'flex') closeModal();
    });
</script>
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Spinner Animation */
    .custom-spinner {
        width: 24px;
        height: 24px;
        border: 4px solid #3b82f6; /* Blue */
        border-top: 4px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script>
    @if (session('success'))
        Swal.fire({
            title: 'Success!',
            html: `
                <p class="mb-4">{{ addslashes(session('success')) }}</p>
                
            `,
            icon: 'success',
            confirmButtonText: 'OK',
            allowOutsideClick: false
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ addslashes(session('error')) }}',
            icon: 'error',
            confirmButtonText: 'OK',
            allowOutsideClick: false
        });
    @endif
</script>

@endsection