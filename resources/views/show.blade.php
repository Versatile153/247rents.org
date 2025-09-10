@extends('layouts.app')

@section('title', 'Item Show')

@section('content')
<!-- Include SweetAlert2 for notifications -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --primary: #1E3A8A; /* Deep blue */
        --secondary: #F59E0B; /* Amber */
        --accent: #10B981; /* Emerald */
        --background: #F9FAFB; /* Light gray */
        --text: #111827; /* Dark gray */
    }
    body {
        font-family: system-ui, -apple-system, sans-serif;
    }
    .fade-in {
        animation: fadeIn 0.6s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .accordion-content {
        transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
        overflow-y: auto;
        max-height: 0;
    }
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
    }
    .modal:not(.hidden) {
        opacity: 1;
        visibility: visible;
    }
    .modal-content {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        max-width: 90%;
        width: 32rem;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        transform: scale(0.95);
        transition: transform 0.3s ease-in-out;
    }
    .modal:not(.hidden) .modal-content {
        transform: scale(1);
    }
    .modal-close {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: white;
        border: 1px solid #D1D5DB;
        border-radius: 50%;
        width: 2rem;
        height: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #4B5563;
        font-size: 1rem;
        transition: color 0.2s, transform 0.2s;
    }
    .modal-close:hover {
        color: #1F2937;
        transform: scale(1.1);
    }
    .item-image {
        max-height: 28rem;
        width: 100%;
        max-width: 48rem;
        object-fit: contain;
        border-radius: 0.5rem;
        margin-left: auto;
        margin-right: auto;
    }
    .gallery-image {
        max-height: 8rem;
        width: 100%;
        object-fit: cover;
        border-radius: 0.5rem;
        transition: transform 0.3s ease;
    }
    .gallery-image:hover {
        transform: scale(1.05);
    }
    .related-item {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .related-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .related-item img {
        height: 12rem;
        width: 100%;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    .btn-primary {
        background-color: var(--primary);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 9999px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s ease, transform 0.2s ease;
        font-size: 1rem;
    }
    .btn-primary:hover {
        background-color: #1E40AF;
        transform: translateY(-2px);
    }
    .btn-secondary {
        background-color: var(--secondary);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 9999px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s ease, transform 0.2s ease;
        font-size: 1rem;
    }
    .btn-secondary:hover {
        background-color: #D97706;
        transform: translateY(-2px);
    }
    .description-text {
        transition: opacity 0.3s ease;
    }
    .description-hidden {
        opacity: 0;
        display: none;
    }
    .description-visible {
        opacity: 1;
        display: inline;
    }
    .read-more-btn {
        color: var(--primary);
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        transition: color 0.2s ease, background-color 0.2s ease;
        cursor: pointer;
    }
    .read-more-btn:hover {
        color: #1E40AF;
        background-color: rgba(30, 64, 175, 0.1);
    }
    .total-price {
        font-weight: 600;
        color: var(--text);
        margin-top: 1rem;
        font-size: 1rem;
    }
    @media (max-width: 768px) {
        .modal-content {
            width: 95%;
            padding: 1.25rem;
            max-height: 85vh;
        }
        .modal-close {
            top: 0.5rem;
            right: 0.5rem;
            width: 2.25rem;
            height: 2.25rem;
            font-size: 1.125rem;
        }
        .item-image {
            max-height: 20rem;
            max-width: 100%;
        }
        .gallery-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 0.75rem;
        }
        .gallery-image {
            max-height: 7rem;
            object-fit: contain;
            background-color: #F9FAFB;
        }
        .related-items-grid {
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
        }
        .related-item img {
            height: 10rem;
            object-fit: cover;
        }
        .related-item {
            padding: 0.75rem;
        }
        .related-item h4 {
            font-size: 0.95rem;
            line-height: 1.25rem;
        }
        .related-item p {
            font-size: 0.85rem;
        }
        .related-item .text-xs {
            font-size: 0.75rem;
        }
        h1 {
            font-size: 2rem;
            line-height: 2.5rem;
        }
        h2 {
            font-size: 1.75rem;
        }
        h3 {
            font-size: 1.25rem;
        }
        p, label, span, a:not(.btn-primary, .btn-secondary) {
            font-size: 0.95rem;
            line-height: 1.5rem;
        }
        .btn-primary, .btn-secondary {
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
            min-height: 2.5rem;
        }
        .action-buttons {
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        .hero-section {
            height: 50vh;
            padding-top: 1.5rem;
        }
        .hero-content {
            margin-top: 2rem !important;
        }
        section.py-12 {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem;
        }
        input, textarea {
            font-size: 0.95rem;
            padding: 0.75rem;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .swal2-popup {
            width: 95% !important;
            font-size: 0.95rem !important;
        }
        .swal2-title {
            font-size: 1.25rem !important;
        }
        .swal2-html-container {
            font-size: 0.9rem !important;
        }
        .swal2-confirm, .swal2-cancel {
            padding: 0.75rem 1.25rem !important;
            font-size: 0.9rem !important;
        }
    }
    @media (max-width: 480px) {
        .modal-content {
            padding: 1rem;
        }
        h1 {
            font-size: 1.75rem;
        }
        h2 {
            font-size: 1.5rem;
        }
        .btn-primary, .btn-secondary {
            padding: 0.625rem 1.25rem;
            font-size: 0.9rem;
        }
        .item-image {
            max-height: 16rem;
        }
        .gallery-grid {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }
        .gallery-image {
            max-height: 6rem;
        }
        .related-items-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .related-item img {
            height: 8rem;
        }
        .related-item h4 {
            font-size: 0.9rem;
        }
        .related-item p {
            font-size: 0.8rem;
        }
        .related-item .text-xs {
            font-size: 0.7rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-[var(--primary)] to-[var(--background)] h-[60vh] flex items-center justify-center text-white fade-in hero-section" style="color: #0185EA; margin-top:3rem;">
    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-12 max-w-7xl mx-auto hero-content" style="margin-top: 3rem;">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">{{ $item->name ?? 'Unnamed Item' }}</h1>
        <div class="flex items-center justify-center gap-3 mb-6">
            <div class="flex">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= round($item->rating ?? 0) ? 'text-yellow-400' : 'text-gray-300' }} text-lg sm:text-xl"></i>
                @endfor
            </div>
            <span class="text-lg sm:text-xl font-medium">{{ number_format($item->rating ?? 0, 1) }}/5</span>
        </div>
        <p class="text-base sm:text-lg max-w-2xl mx-auto">{{ $item->short_description ?? 'No description available.' }}</p>
    </div>
</section>

<!-- Item Details Section -->
<section class="py-12 sm:py-16 px-4 sm:px-6 lg:px-8 bg-[var(--background)]">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 lg:p-10 fade-in">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Image and Gallery -->
               <div class="lg:col-span-2 space-y-6">
    {{-- Main Image --}}
    <div class="w-full max-h-[500px] bg-white rounded-xl shadow-md overflow-hidden flex justify-center items-center">
        <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/800x600' }}"
             alt="{{ $item->name ?? 'Item Image' }}"
             class="max-h-[500px] w-auto object-contain"
             onerror="console.warn('Failed to load image for {{ $item->name }}: {{ $item->image_path }}')">
    </div>

    {{-- Gallery Images --}}
    @if ($item->images && $item->images->isNotEmpty())
        <h3 class="text-xl font-semibold text-[var(--text)]">Gallery</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @foreach ($item->images as $image)
                <div class="w-full h-40 sm:h-48 bg-white rounded-lg shadow-sm overflow-hidden flex justify-center items-center">
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         alt="Gallery image for {{ $item->name ?? 'this item' }}"
                         class="max-h-full max-w-full object-contain transition-transform duration-300 ease-in-out hover:scale-105">
                </div>
            @endforeach
        </div>
    @endif
</div>


                <!-- Right: Item Info -->
                <div class="space-y-6">
                    <div class="bg-[var(--background)] p-6 rounded-xl shadow-inner">
                        <h3 class="text-lg font-semibold text-[var(--text)] mb-4">Details</h3>
                        <div class="space-y-3 text-sm">
                            <p class="flex items-center gap-2"><i class="fas fa-map-pin text-[var(--accent)]"></i> <span>{{ $item->location ?? 'N/A' }}</span></p>
                            <p class="flex items-center gap-2"><i class="fas fa-money-bill text-[var(--accent)]"></i> <span>₦{{ number_format($item->price_per_day ?? 0, 2) }}/day</span></p>
                            <p class="flex items-center gap-2"><i class="fas fa-tag text-[var(--accent)]"></i> <span>{{ $item->item_type ?? 'General' }}</span></p>
                            <p class="flex items-center gap-2">
                                <i class="fas fa-list text-[var(--accent)]"></i> 
                                <span>
                                    @if(isset($item->category) && $item->category === 'Event Equipment')
                                        Prop Items
                                    @else
                                        {{ $item->category ?? 'N/A' }}
                                    @endif
                                </span>
                            </p>
                            
                            @if (auth()->check() && auth()->id() === $item->user_id)
                                <a href="{{ route('items.edit', $item->slug) }}"
                                   class="btn-primary mt-4">
                                    <i class="fas fa-edit"></i> Edit Item
                                </a>
                            @endif
                        </div>
                    </div>
                    @php
                        $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        $available = is_array($item->availability_days) ? $item->availability_days : [];
                    @endphp
                   
                </div>
            </div>

            <!-- Description -->
            <div class="mt-10">
                <h3 class="text-xl font-semibold text-[var(--text)] mb-4">Description</h3>
                <div class="text-gray-600 leading-relaxed text-sm">
                    @php
                        $longDescription = $item->long_description ?? 'No detailed description available.';
                        $previewLength = 200;
                        $isLong = strlen($longDescription) > $previewLength;
                        $previewText = $isLong ? substr($longDescription, 0, strrpos(substr($longDescription, 0, $previewLength), ' ') ?: $previewLength) . '...' : $longDescription;
                    @endphp
                    <span id="description-preview" class="description-text description-visible">{{ $previewText }}</span>
                    <span id="description-full" class="description-text description-hidden">{{ $longDescription }}</span>
                    @if ($isLong)
                        <button id="read-more-btn" class="read-more-btn mt-2 inline-block" onclick="toggleDescription()">
                            Read More
                        </button>
                    @endif
                </div>
            </div>
            
<div class="flex flex-row flex-nowrap justify-center items-center gap-2 sm:gap-4 mt-6 overflow-x-auto px-2">
    <a href="{{ route('venues.index') }}"
       class="btn-secondary inline-flex items-center min-w-max text-sm sm:text-base md:text-lg px-3 sm:px-4 py-1.5 sm:py-2.5 whitespace-nowrap">
       Back to Items
    </a>

    @auth
        <button onclick="openBookingModal()"
                class="btn-primary inline-flex items-center min-w-max text-sm sm:text-base md:text-lg px-3 sm:px-4 py-1.5 sm:py-2.5 whitespace-nowrap">
         Book Now
        </button>
    @else
        <a href="{{ route('login') }}"
           class="btn-primary inline-flex items-center min-w-max text-sm sm:text-base md:text-lg px-3 sm:px-4 py-1.5 sm:py-2.5 whitespace-nowrap"
           style="background: #0185EA;">
            Login to Book
        </a>
    @endauth
</div>


@if ($relatedItems && $relatedItems->isNotEmpty())
    <div class="mt-10 px-4">
        <div class="max-w-7xl mx-auto">
            <h3 class="text-lg sm:text-xl font-semibold text-[var(--text)] mb-4 text-center">Related Items</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($relatedItems as $relatedItem)
                    <a href="{{ route('venues.show', $relatedItem->slug) }}"
                       class="bg-white rounded-xl shadow hover:shadow-xl transition-all duration-300 p-4 flex flex-col"
                       title="View {{ $relatedItem->name ?? 'this item' }}">
                        
                        {{-- Improved image container with better size and quality --}}
                        <div class="w-full aspect-[4/3] overflow-hidden rounded-lg mb-3 border border-gray-100">
                            <img src="{{ $relatedItem->image_path ? asset('storage/' . $relatedItem->image_path) : 'https://placehold.co/600x400?text=No+Image' }}"
                                 alt="{{ $relatedItem->name ?? 'Related Item' }}"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 ease-in-out" />
                        </div>

                        <h4 class="text-base font-semibold text-[var(--text)] truncate">
                            {{ $relatedItem->name ?? 'Unnamed Item' }}
                        </h4>

                        <p class="text-sm text-gray-600">₦{{ number_format($relatedItem->price_per_day ?? 0, 2) }}/day</p>

                        <p class="text-xs text-gray-500 truncate">{{ $relatedItem->short_description ?? 'No description' }}</p>

                        <div class="flex items-center gap-1 mt-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= round($relatedItem->rating ?? 0) ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                            @endfor
                            <span class="text-xs text-gray-600">({{ number_format($relatedItem->rating ?? 0, 1) }})</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif


            <!-- Action Buttons -->
           
        </div>
    </div>
</section>

<!-- Booking Modal -->
<section id="bookingModal" class="modal {{ session('openBookingModal') ? '' : 'hidden' }}">
    <div class="modal-content">
        <button onclick="closeBookingModal()" class="modal-close" aria-label="Close booking modal">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="text-2xl font-bold text-[var(--text)] mb-6">Book {{ $item->name ?? 'this item' }}</h2>
        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-4 text-sm">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
        @endif
        <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST" onsubmit="return validateBookingForm(event)">
            @csrf
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
            <input type="hidden" name="name" value="{{ $item->name ?? 'Unnamed Item' }}">
            <input type="hidden" name="location" value="{{ $item->location ?? 'Not specified' }}">
            <input type="hidden" name="price_per_day" value="{{ $item->price_per_day ?? 0 }}">
            <input type="hidden" name="type" value="{{ $item->item_type ?? 'General' }}">
            <input type="hidden" name="category" value="{{ $item->category ?? 'Not specified' }}">
            <input type="hidden" name="amenities_description" value="{{ $item->amenities_description ?? '' }}">
            <input type="hidden" name="rules" value="{{ $item->rules ?? '' }}">
            <input type="hidden" name="total_price" id="total_price" value="0">
            <input type="hidden" name="email" value="{{ auth()->user()->email }}">

            <div class="bg-[var(--background)] p-4 rounded-lg mb-6">
                <p class="text-sm"><strong>Item:</strong> {{ $item->name ?? 'Unnamed Item' }}</p>
                <p class="text-sm"><strong>Price per Day:</strong> ₦{{ number_format($item->price_per_day ?? 0, 2) }}</p>
            </div>

            <div class="space-y-6">
                <div class="form-group">
                    <label for="start_date" class="block text-sm font-semibold text-[var(--text)] mb-2">Start Date</label>
                    <div class="relative">
                        <input type="date" id="start_date" name="start_date" min="{{ now()->format('Y-m-d') }}"
                               required value="{{ old('start_date') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10">
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="start_date_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('start_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date" class="block text-sm font-semibold text-[var(--text)] mb-2">End Date</label>
                    <div class="relative">
                        <input type="date" id="end_date" name="end_date" min="{{ now()->format('Y-m-d') }}"
                               required value="{{ old('end_date') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10">
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="end_date_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('end_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="item_delivery_date" class="block text-sm font-semibold text-[var(--text)] mb-2">Item Delivery Date</label>
                    <div class="relative">
                        <input type="date" id="item_delivery_date" name="item_delivery_date" min="{{ now()->format('Y-m-d') }}"
                               value="{{ old('item_delivery_date') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10">
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="item_delivery_date_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('item_delivery_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="event_start_time" class="block text-sm font-semibold text-[var(--text)] mb-2">Event Start Time</label>
                    <div class="relative">
                        <input type="time" id="event_start_time" name="event_start_time"
                               value="{{ old('event_start_time') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10">
                        <i class="fas fa-clock absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="event_start_time_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('event_start_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="event_end_time" class="block text-sm font-semibold text-[var(--text)] mb-2">Event End Time</label>
                    <div class="relative">
                        <input type="time" id="event_end_time" name="event_end_time"
                               value="{{ old('event_end_time') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10">
                        <i class="fas fa-clock absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="event_end_time_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('event_end_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="event_purpose" class="block text-sm font-semibold text-[var(--text)] mb-2">Purpose of Event</label>
                    <input type="text" id="event_purpose" name="event_purpose" maxlength="255"
                           value="{{ old('event_purpose') }}"
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)]"
                           placeholder="Enter purpose of event">
                    <p id="event_purpose_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('event_purpose')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone_no" class="block text-sm font-semibold text-[var(--text)] mb-2">Phone Number</label>
                    <div class="relative">
                        <input type="text" id="phone_no" name="phone_no" maxlength="20"
                               value="{{ old('phone_no') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10"
                               placeholder="Enter phone number">
                        <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="phone_no_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('phone_no')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="block text-sm font-semibold text-[var(--text)] mb-2">Address</label>
                    <div class="relative">
                        <input type="text" id="address" name="address" maxlength="255"
                               value="{{ old('address') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10"
                               placeholder="Enter address">
                        <i class="fas fa-map-marker-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="address_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="delivery_location" class="block text-sm font-semibold text-[var(--text)] mb-2">Delivery Location</label>
                    <div class="relative">
                        <input type="text" id="delivery_location" name="delivery_location" maxlength="255"
                               required value="{{ old('delivery_location') }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10"
                               placeholder="Enter delivery location">
                        <i class="fas fa-map-marker-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="delivery_location_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('delivery_location')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="guest_count" class="block text-sm font-semibold text-[var(--text)] mb-2">Quantity</label>
                    <div class="relative">
                        <input type="number" id="guest_count" name="guest_count" min="1" max="100"
                               required value="{{ old('guest_count', 1) }}"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)] pl-10">
                        <i class="fas fa-users absolute left-3 top-1/2 -translate-y-1/2 text-[var(--accent)]"></i>
                    </div>
                    <p id="guest_count_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('guest_count')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="special_requests" class="block text-sm font-semibold text-[var(--text)] mb-2">Special Requests</label>
                    <textarea id="special_requests" name="special_requests" rows="4"
                              placeholder="Any special requirements or requests..." maxlength="255"
                              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--accent)]">{{ old('special_requests') }}</textarea>
                    <p id="special_requests_error" class="text-red-500 text-sm mt-1 hidden"></p>
                    @error('special_requests')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <p id="total-price-display" class="total-price text-sm">Estimated Total: ₦0.00</p>

                <button type="submit" class="btn-primary w-full" style="background:#0185EA;">
                    <i class="fas fa-check-circle"></i> Confirm Booking
                </button>
            </div>
        </form>
    </div>
</section>

<script>
function toggleDescription() {
    const preview = document.getElementById('description-preview');
    const full = document.getElementById('description-full');
    const button = document.getElementById('read-more-btn');
    
    const isExpanded = full.classList.contains('description-visible');
    
    if (isExpanded) {
        preview.classList.remove('description-hidden');
        preview.classList.add('description-visible');
        full.classList.remove('description-visible');
        full.classList.add('description-hidden');
        button.textContent = 'Read More';
    } else {
        preview.classList.remove('description-visible');
        preview.classList.add('description-hidden');
        full.classList.remove('description-hidden');
        full.classList.add('description-visible');
        button.textContent = 'Read Less';
    }
}

function openBookingModal() {
    const modal = document.getElementById('bookingModal');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('.modal-content').classList.add('show'), 10);
    updateTotalPrice(); // Initialize total price
}

function closeBookingModal() {
    const modal = document.getElementById('bookingModal');
    modal.querySelector('.modal-content').classList.remove('show');
    setTimeout(() => {
        modal.classList.add('hidden');
        document.getElementById('bookingForm').reset();
        document.getElementById('total-price-display').textContent = 'Estimated Total: ₦0.00';
        document.getElementById('total_price').value = '0';
        document.querySelectorAll('.error-message:not(.server-error)').forEach(el => {
            el.classList.add('hidden');
            el.textContent = '';
        });
    }, 300);
}

function updateTotalPrice() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const quantity = parseInt(document.getElementById('guest_count').value, 10);
    const pricePerDay = {{ $item->price_per_day ?? 0 }};
    const discount = {{ $item->discount ?? 0 }} / 100; // Discount as a decimal
    const totalPriceDisplay = document.getElementById('total-price-display');
    const totalPriceInput = document.getElementById('total_price');

    if (startDate && endDate && quantity >= 1 && new Date(endDate) >= new Date(startDate)) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        const days = (end - start) / (1000 * 60 * 60 * 24); // Align with backend
        const basePrice = days * pricePerDay * quantity;
        const total = basePrice * (1 - discount);
        totalPriceDisplay.textContent = `Estimated Total: ₦${total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')}`;
        totalPriceInput.value = total.toFixed(2);
    } else {
        totalPriceDisplay.textContent = 'Estimated Total: ₦0.00';
        totalPriceInput.value = '0';
    }
}

function validateBookingForm(event) {
    event.preventDefault();
    let isValid = true;
    const today = new Date().toISOString().split('T')[0];
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const quantity = parseInt(document.getElementById('guest_count').value, 10);
    const specialRequests = document.getElementById('special_requests').value;
    const deliveryLocation = document.getElementById('delivery_location').value;
    const maxQuantity = 100;

    document.querySelectorAll('.error-message:not(.server-error)').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });

    if (!startDate) {
        document.getElementById('start_date_error').textContent = 'Start date is required.';
        document.getElementById('start_date_error').classList.remove('hidden');
        isValid = false;
    } else if (startDate < today) {
        document.getElementById('start_date_error').textContent = 'Start date must be today or later.';
        document.getElementById('start_date_error').classList.remove('hidden');
        isValid = false;
    }

    if (!endDate) {
        document.getElementById('end_date_error').textContent = 'End date is required.';
        document.getElementById('end_date_error').classList.remove('hidden');
        isValid = false;
    } else if (startDate && endDate && new Date(endDate) <= new Date(startDate)) {
        document.getElementById('end_date_error').textContent = 'End date must be after start date.';
        document.getElementById('end_date_error').classList.remove('hidden');
        isValid = false;
    }

    if (!deliveryLocation) {
        document.getElementById('delivery_location_error').textContent = 'Delivery location is required.';
        document.getElementById('delivery_location_error').classList.remove('hidden');
        isValid = false;
    } else if (deliveryLocation.length > 255) {
        document.getElementById('delivery_location_error').textContent = 'Delivery location cannot exceed 255 characters.';
        document.getElementById('delivery_location_error').classList.remove('hidden');
        isValid = false;
    }

    if (isNaN(quantity) || quantity < 1) {
        document.getElementById('guest_count_error').textContent = 'At least one item is required.';
        document.getElementById('guest_count_error').classList.remove('hidden');
        isValid = false;
    } else if (quantity > maxQuantity) {
        document.getElementById('guest_count_error').textContent = `Quantity cannot exceed ${maxQuantity}.`;
        document.getElementById('guest_count_error').classList.remove('hidden');
        isValid = false;
    }

    if (specialRequests.length > 255) {
        document.getElementById('special_requests_error').textContent = 'Special requests cannot exceed 255 characters.';
        document.getElementById('special_requests_error').classList.remove('hidden');
        isValid = false;
    }

    if (isValid) {
        const total = parseFloat(document.getElementById('total_price').value);
        Swal.fire({
            icon: 'info',
            title: 'Confirm Booking',
            html: `
                <div style="text-align: left; font-size: 0.9rem;">
                    <p><strong>Item:</strong> {{ $item->name ?? 'Unnamed Item' }}</p>
                    <p><strong>Start Date:</strong> ${startDate}</p>
                    <p><strong>End Date:</strong> ${endDate}</p>
                    <p><strong>Quantity:</strong> ${quantity}</p>
                    <p><strong>Delivery Location:</strong> ${deliveryLocation}</p>
                    <p><strong>Total Price:</strong> ₦${total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')}</p>
                    <p style="color: #EF4444; font-weight: 500; margin-top: 0.5rem;">
                        <i class="fas fa-exclamation-circle"></i> Note: A caution fee, handling fee, and delivery fee apply to all orders.
Delivery charges vary based on your location.
Caution fee are refunded once items are retrieved and confirmed they are not damaged.
                    </p>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: 'var(--primary)',
            cancelButtonColor: '#D1D5DB',
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('bookingForm').submit();
            }
        });
    }

    return false; // Prevent default submission
}

document.addEventListener('DOMContentLoaded', () => {
    @if (session('openBookingModal'))
        openBookingModal();
    @endif

    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            confirmButtonColor: 'var(--primary)'
        }).then(() => closeBookingModal());
    @elseif (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            confirmButtonColor: 'var(--primary)'
        });
    @endif

    // Attach event listeners for dynamic price updates
    document.getElementById('start_date').addEventListener('change', updateTotalPrice);
    document.getElementById('end_date').addEventListener('change', updateTotalPrice);
    document.getElementById('guest_count').addEventListener('input', updateTotalPrice);
});
</script>
@endsection