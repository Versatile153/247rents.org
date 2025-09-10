@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: #ffffff !important;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }
    .container {
        max-width: 800px;
        width: 100%;
        padding: 20px;
        margin: 0 auto;
    }
    .card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 32px;
        margin-top: 6rem;
    }
    h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 24px;
        text-align: center;
    }
    .detail-group {
        margin-bottom: 16px;
    }
    .detail-label {
        font-size: 15px;
        font-weight: 600;
        color: #1f2937;
        display: block;
        margin-bottom: 8px;
    }
    .detail-value {
        font-size: 14px;
        color: #374151;
        background-color: #f9fafb;
        padding: 12px;
        border-radius: 8px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    .image-preview {
        max-width: 100%;
        border-radius: 8px;
        margin-top: 8px;
    }
    .back-link {
        display: inline-block;
        margin-top: 20px;
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    @media (max-width: 640px) {
        .container {
            padding: 12px;
        }
        .card {
            padding: 16px;
        }
        h1 {
            font-size: 24px;
        }
    }
</style>

<div class="container">
    <div class="card">
        <h1>Venue Details</h1>

        <div class="detail-group">
            <span class="detail-label">Name</span>
            <div class="detail-value">{{ $venue->name }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Slug</span>
            <div class="detail-value">{{ $venue->slug }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Image</span>
            <div class="detail-value">
                @if ($venue->image)
                    <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->name }}" class="image-preview">
                @else
                    No image available
                @endif
            </div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Location</span>
            <div class="detail-value">{{ $venue->location }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Price Per Day</span>
            <div class="detail-value">${{ number_format($venue->price_per_day, 2) }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Venue Type</span>
            <div class="detail-value">{{ $venue->venue_type }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Guest Capacity</span>
            <div class="detail-value">{{ $venue->guest_capacity }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Rating</span>
            <div class="detail-value">{{ $venue->rating }} ({{ $venue->ratings_count }} reviews)</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Discount</span>
            <div class="detail-value">{{ $venue->discount ? $venue->discount . '%' : 'None' }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">User ID</span>
            <div class="detail-value">{{ $venue->user_id }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Amenities</span>
            <div class="detail-value">{{ $venue->amenities ?: 'None' }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Amenities Description</span>
            <div class="detail-value">{{ $venue->amenities_description ?: 'None' }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Availability</span>
            <div class="detail-value">{{ $venue->availability ?: 'Not specified' }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Rules</span>
            <div class="detail-value">{{ $venue->rules ?: 'None' }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Status</span>
            <div class="detail-value">{{ ucfirst($venue->status) }}</div>
        </div>
        <div class="detail-group">
            <span class="detail-label">Approved</span>
            <div class="detail-value">{{ $venue->approved ? 'Yes' : 'No' }}</div>
        </div>

        <a href="{{ route('admin-venues.index') }}" class="back-link">Back to Venues</a>
    </div>
</div>
@endsection