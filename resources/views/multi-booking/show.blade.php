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
        --text-dark: #1f2a44;
        --text-gray: #4b5563;
        --text-light: #6b7280;
        --bg-light: #f9fafb;
        --card-bg: #ffffff;
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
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
    .booking-info .delivery-location::before { content: '🚚'; }
    .booking-info .guests::before { content: '👥'; }
    .booking-info .price::before { content: '₦'; }
    .booking-info .status::before {
        font-size: 1rem;
    }
    .booking-info .status.pending::before { content: '⏳'; }
    .booking-info .status.confirmed::before { content: '✓'; color: var(--success); }
    .booking-info .status.cancelled::before { content: '✗'; color: var(--danger); }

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

    .btn-back {
        background: var(--primary);
    }

    .btn-back:hover {
        background: var(--primary-hover);
    }

    @media (max-width: 768px) {
        .container {
            padding: 0.75rem;
        }

        .booking-info {
            grid-template-columns: 1fr;
        }

        .btn {
            width: 100%;
            padding: 0.625rem;
        }
    }
</style>

<section class="container" aria-labelledby="booking-heading">
    <h1 class="heading" id="booking-heading">Multi Booking #{{ $multiBooking->id }}</h1>

    <!-- Feedback Messages -->
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error" role="alert">{{ session('error') }}</div>
    @endif

    <div class="card">
        <h2 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Booking Details</h2>
        <div class="booking-info">
            <span class="date">{{ \Carbon\Carbon::parse($multiBooking->start_date)->format('F j, Y') }} - {{ \Carbon\Carbon::parse($multiBooking->end_date)->format('F j, Y') }}</span>
            <span class="delivery-location">{{ $multiBooking->delivery_location ?? 'N/A' }}</span>
            <span class="guests">{{ $multiBooking->guest_count }} quantities</span>
            <span class="price">₦{{ number_format($multiBooking->total_price, 2) }}</span>
            <span class="status {{ strtolower($multiBooking->status) }}">{{ ucfirst($multiBooking->status) }}</span>
        </div>
        <div class="item-list">
            <p><strong>Items:</strong></p>
            <ul>
                @foreach ($items as $multiBookingItem)
                    <li>{{ $multiBookingItem->name }} (₦{{ number_format($multiBookingItem->price_per_day, 2) }}{{ $multiBookingItem->discount ? ', ' . $multiBookingItem->discount . '% off' : '' }})</li>
                @endforeach
            </ul>
        </div>
        <a href="{{ route('bookings.my-bookings') }}" class="btn btn-back" aria-label="Back to my bookings">Back to My Bookings</a>
    </div>
</section>
@endsection