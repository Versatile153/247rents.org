@extends('layouts.app')

@section('content')
<!-- Include SweetAlert2 and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --primary: #0185EA;
        --primary-dark: #0163AE;
        --secondary: #F59E0B;
        --background: #F9FAFB;
        --text: #111827;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--background);
    }
    .section-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        padding: 3rem 1rem;
        border-radius: 0.5rem;
        margin-bottom: 2rem;
    }
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 2.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        transition: transform 0.3s ease;
    }
    .form-container:hover {
        transform: translateY(-4px);
    }
    .form-group {
        margin-bottom: 1.75rem;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }
    .form-group input, .form-group textarea, .form-group select {
        width: 100%;
        padding: 0.875rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(1, 133, 234, 0.2);
    }
    .form-group input[readonly] {
        background-color: #e5e7eb;
        cursor: not-allowed;
    }
    .btn-primary {
        background-color: var(--primary);
        color: white;
        padding: 1rem 2rem;
        border-radius: 0.5rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: background-color 0.3s ease, transform 0.3s ease;
        font-size: 1.1rem;
        cursor: pointer;
        border: none;
    }
    .btn-primary:hover {
        background-color: var(--primary-dark);
        transform: translateY(-3px);
    }
    .btn-secondary {
        background-color: var(--secondary);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem

;
        transition: background-color 0.3s ease, transform 0.3s ease;
        font-size: 1rem;
        cursor: pointer;
        border: none;
    }
    .btn-secondary:hover {
        background-color: #d97706;
        transform: translateY(-3px);
    }
    .item-card {
        display: flex;
        align-items: center;
        background: var(--background);
        padding: 1.5rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .item-card:hover {
        transform: translateY(-2px);
    }
    .item-image {
        width: 200px;
        height: 150px;
        object-fit: cover;
        border-radius: 0.375rem;
        margin-right: 1.5rem;
    }
    .item-details {
        flex: 1;
    }
    .total-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
        background: rgba(1, 133, 234, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
    }
    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    .alert-error {
        background-color: #fee2e2;
        color: #b91c1c;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }
    .quantity-input {
        width: 100px;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 1rem;
    }
    @media (max-width: 640px) {
        .form-container {
            padding: 1.5rem;
        }
        .item-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .item-image {
            width: 100%;
            height: auto;
            margin-right: 0;
            margin-bottom: 1rem;
        }
        .btn-primary, .btn-secondary {
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
        }
        .quantity-input {
            width: 80px;
        }
    }
</style>

<!-- Checkout Section -->
<section class="w-full py-12">
    <div class="section-header">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4 text-white text-center">Multi-Booking Checkout</h1>
        <p class="text-lg text-gray-200 text-center">Review your selections and finalize your booking</p>
    </div>

    <div class="form-container">
        <span class="block mt-2 text-sm text-red-600">Note: Delivery fees are applicable</span>
        @if ($errors->any() || session('error'))
            <div class="alert-error">
                <strong>Error:</strong>
                @if (session('error'))
                    {{ session('error') }}
                @endif
                @if ($errors->any())
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

       <form id="multi-booking-form" action="{{ route('multi-bookings.store') }}" method="POST">
        @csrf
        <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Selected Items</h2>
        @forelse ($items as $item)
            <div class="item-card">
                <input type="hidden" name="item_ids[]" value="{{ $item->id }}">
                <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/400x300' }}" alt="{{ $item->name }}" class="item-image">
                <div class="item-details">
                    <h3 class="text-xl font-semibold text-gray-800">{{ $item->name }}</h3>
                    <p class="text-sm text-gray-600">Type: {{ $item->item_type }}</p>
                    <p class="text-sm text-gray-600">Price per day: ₦{{ number_format($item->price_per_day, 2) }}</p>
                    @if ($item->discount > 0)
                        <p class="text-sm text-red-500">Discount: {{ $item->discount }}% OFF</p>
                    @endif
                    <p class="text-sm text-gray-600">Location: {{ $item->location }}</p>
                    <p class="text-sm text-gray-600">Rating: {{ $item->rating ? number_format($item->rating, 1) . '/5' : 'Unrated' }}</p>
                    <p class="text-sm text-gray-600">Amenities: {{ $item->amenities_description ?: 'None' }}</p>
                    <div class="form-group mt-2">
                        <label for="quantity_{{ $item->id }}">Quantity</label>
                        <input type="number" id="quantity_{{ $item->id }}" name="quantities[{{ $item->id }}]" class="quantity-input" min="1" value="{{ old('quantities.' . $item->id, 1) }}" required>
                        @error('quantities.' . $item->id)
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-600 text-lg">No items selected.</p>
        @endforelse

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="form-group">
                <label for="user_name">Your Name</label>
                <input type="text" id="user_name" name="user_name" value="{{ old('user_name', Auth::user()->surname ?? 'Guest') }}" readonly class="w-full">
                @error('user_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" readonly class="w-full">
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="phone_no">Phone Number</label>
                <input type="text" id="phone_no" name="phone_no" value="{{ old('phone_no', Auth::user()->phone ?? '') }}" class="w-full">
                @error('phone_no')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="{{ old('address') }}" class="w-full" placeholder="Enter your address">
                @error('address')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" id="start_date" name="start_date" required class="w-full" value="{{ old('start_date') }}">
                @error('start_date')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" id="end_date" name="end_date" required class="w-full" value="{{ old('end_date') }}">
                @error('end_date')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="item_delivery_date">Item Delivery Date</label>
                <input type="date" id="item_delivery_date" name="item_delivery_date" class="w-full" value="{{ old('item_delivery_date') }}">
                @error('item_delivery_date')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="event_start_time">Event Start Time</label>
                <input type="time" id="event_start_time" name="event_start_time" class="w-full" value="{{ old('event_start_time') }}">
                @error('event_start_time')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="event_end_time">Event End Time</label>
                <input type="time" id="event_end_time" name="event_end_time" class="w-full" value="{{ old('event_end_time') }}">
                @error('event_end_time')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group sm:col-span-2">
                <label for="event_purpose">Event Purpose</label>
                <textarea id="event_purpose" name="event_purpose" class="w-full" rows="4" placeholder="Describe the purpose of the event">{{ old('event_purpose') }}</textarea>
                @error('event_purpose')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group sm:col-span-2">
                <label for="special_requests">Special Requests</label>
                <textarea id="special_requests" name="special_requests" class="w-full" rows="4" placeholder="Any special requests">{{ old('special_requests') }}</textarea>
                @error('special_requests')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group sm:col-span-2">
                <label for="delivery_location">Delivery Location</label>
                <input type="text" id="delivery_location" name="delivery_location" class="w-full" value="{{ old('delivery_location') }}" placeholder="Enter delivery location">
                @error('delivery_location')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group sm:col-span-2">
                <label>Total Price before logistics</label>
                <p id="total-price-display" class="total-price">₦0.00</p>
            </div>
            <div class="charges-notification sm:col-span-2">
                <p><strong>Note:</strong>  A caution fee, handling fee, and delivery fee apply to all orders.
Delivery charges vary based on your location.
Caution fee are refunded once items are retrieved and confirmed they are not damaged.</p>
            </div>
            <div class="form-group sm:col-span-2 flex justify-between gap-4">
                <a href="{{ route('multi-bookings.create') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Selection
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-check-circle mr-2"></i> Confirm Booking
                </button>
            </div>
        </div>
    </form>
</section>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('multi-booking-form').addEventListener('submit', function(e) {
        e.preventDefault();

        // Collect form data
        const form = this;
        const formData = new FormData(form);
        let items = [];
        @foreach ($items as $item)
            items.push({
                id: '{{ $item->id }}',
                name: '{{ $item->name }}',
                type: '{{ $item->item_type }}',
                pricePerDay: '₦{{ number_format($item->price_per_day, 2) }}',
                discount: '{{ $item->discount > 0 ? $item->discount . "% OFF" : "None" }}',
                location: '{{ $item->location }}',
                rating: '{{ $item->rating ? number_format($item->rating, 1) . "/5" : "Unrated" }}',
                amenities: '{{ $item->amenities_description ?: "None" }}',
                quantity: formData.get('quantities[{{ $item->id }}]')
            });
        @endforeach

        // Build items HTML for SweetAlert
        const itemsHtml = items.map(item => `
            <div style="text-align: left; margin-bottom: 1rem;">
                <strong>${item.name}</strong><br>
                Type: ${item.type}<br>
                Price per Day: ${item.pricePerDay}<br>
                Discount: ${item.discount}<br>
                Location: ${item.location}<br>
                Rating: ${item.rating}<br>
                Amenities: ${item.amenities}<br>
                Quantity: ${item.quantity}
            </div>
        `).join('');

        // Build other form fields HTML
        const otherFields = `
            <div style="text-align: left; margin-bottom: 1rem;">
                <strong>Your Name:</strong> ${formData.get('user_name') || 'N/A'}<br>
                <strong>Email Address:</strong> ${formData.get('email') || 'N/A'}<br>
                <strong>Phone Number:</strong> ${formData.get('phone_no') || 'N/A'}<br>
                <strong>Address:</strong> ${formData.get('address') || 'N/A'}<br>
                <strong>Start Date:</strong> ${formData.get('start_date') || 'N/A'}<br>
                <strong>End Date:</strong> ${formData.get('end_date') || 'N/A'}<br>
                <strong>Item Delivery Date:</strong> ${formData.get('item_delivery_date') || 'N/A'}<br>
                <strong>Event Start Time:</strong> ${formData.get('event_start_time') || 'N/A'}<br>
                <strong>Event End Time:</strong> ${formData.get('event_end_time') || 'N/A'}<br>
                <strong>Event Purpose:</strong> ${formData.get('event_purpose') || 'N/A'}<br>
                <strong>Special Requests:</strong> ${formData.get('special_requests') || 'N/A'}<br>
                <strong>Delivery Location:</strong> ${formData.get('delivery_location') || 'N/A'}<br>
                <strong>Total Price (before logistics):</strong> ${document.getElementById('total-price-display').textContent}
            </div>
        `;

        Swal.fire({
            title: 'Confirm Your Booking',
            html: `
                <h3 style="font-size: 1.25rem; margin-bottom: 1rem;">Selected Items</h3>
                ${itemsHtml}
                <h3 style="font-size: 1.25rem; margin-bottom: 1rem;">Booking Details</h3>
                ${otherFields}
                <p style="color: #065f46; font-size: 0.875rem; margin-top: 1rem;">
                    <strong>Note:</strong> Additional charges may apply for Delivery Location, Logistics Fee, Handling Fee, and Caution Fee.
                </p>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Confirm Booking',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#0284c7',
            cancelButtonColor: '#ef4444',
            width: '600px',
            customClass: {
                popup: 'swal2-popup',
                title: 'swal2-title',
                htmlContainer: 'swal2-html-container'
            },
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return new Promise((resolve) => {
                    form.submit();
                    resolve();
                });
            }
        });
    });

    // Update total price dynamically
    function updateTotalPrice() {
        let total = 0;
        @foreach ($items as $item)
            const qty = parseInt(document.getElementById('quantity_{{ $item->id }}').value) || 1;
            const price = {{ $item->price_per_day }};
            const discount = {{ $item->discount }};
            total += qty * price * (1 - discount / 100);
        @endforeach
        document.getElementById('total-price-display').textContent = '₦' + total.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('input', updateTotalPrice);
    });

    // Initial total price calculation
    updateTotalPrice();
</script>
    </div>
</section>

<!-- JavaScript for Total Price Calculation and Form Validation -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const totalPriceDisplay = document.getElementById('total-price-display');
    let items = [];
    @if (!empty($items))
        try {
            items = @json($items);
        } catch (e) {
            console.error('Failed to parse items:', e);
            totalPriceDisplay.textContent = '₦0.00';
            Swal.fire({
                icon: 'error',
                title: 'Error Loading Items',
                text: 'Unable to load selected items. Please try again.',
                confirmButtonColor: 'var(--primary)'
            });
        }
    @else
        console.warn('No items available');
        totalPriceDisplay.textContent = '₦0.00';
        Swal.fire({
            icon: 'warning',
            title: 'No Items Selected',
            text: 'No items were selected for booking.',
            confirmButtonColor: 'var(--primary)'
        });
    @endif

    console.log('Checkout page loaded, items:', items);

    function updateTotalPrice() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (!startDate || !endDate) {
            totalPriceDisplay.textContent = '₦0.00';
            console.log('Invalid input for total price calculation', { startDate, endDate });
            return;
        }

        const start = new Date(startDate);
        const end = new Date(endDate);
        const days = Math.max(1, Math.ceil((end - start) / (1000 * 60 * 60 * 24)));

        let total = items.reduce((sum, item) => {
            const quantityInput = document.getElementById(`quantity_${item.id}`);
            const quantity = parseInt(quantityInput ? quantityInput.value : 1, 10);
            if (isNaN(quantity) || quantity < 1) return sum;
            let itemPrice = item.price_per_day * quantity * days;
            if (item.discount > 0) {
                itemPrice -= (itemPrice * item.discount / 100);
            }
            return sum + itemPrice;
        }, 0);

        totalPriceDisplay.textContent = '₦' + total.toFixed(2);
        console.log('Total price calculated:', total, { days });
    }

    ['start_date', 'end_date'].forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('input', () => {
                console.log(`Input changed: ${id} = ${element.value}`);
                updateTotalPrice();
            });
        }
    });

    items.forEach(item => {
        const quantityInput = document.getElementById(`quantity_${item.id}`);
        if (quantityInput) {
            quantityInput.addEventListener('input', () => {
                console.log(`Quantity changed for item ${item.id}: ${quantityInput.value}`);
                updateTotalPrice();
            });
        }
    });

    updateTotalPrice();

    const form = document.querySelector('form');
    form.addEventListener('submit', (e) => {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        const itemIds = items.map(item => item.id);
        const userName = document.getElementById('user_name').value;
        const email = document.getElementById('email').value;
        const quantities = {};
        items.forEach(item => {
            const quantityInput = document.getElementById(`quantity_${item.id}`);
            quantities[item.id] = quantityInput ? parseInt(quantityInput.value, 10) : 1;
        });
        console.log('Form submission attempted', {
            startDate, endDate, itemIds, userName, email, quantities
        });

        if (!startDate || !endDate) {
            e.preventDefault();
            console.log('Form submission prevented due to invalid fields', { startDate, endDate });
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Input',
                text: 'Please fill in all required fields with valid values.',
                confirmButtonColor: 'var(--primary)'
            });
        } else if (itemIds.length === 0) {
            e.preventDefault();
            console.log('Form submission prevented due to no items selected');
            Swal.fire({
                icon: 'warning',
                title: 'No Items Selected',
                text: 'No items were selected for booking.',
                confirmButtonColor: 'var(--primary)'
            });
        } else if (!userName || !email) {
            e.preventDefault();
            console.log('Form submission prevented due to missing user data', { userName, email });
            Swal.fire({
                icon: 'warning',
                title: 'Missing User Data',
                text: 'User name and email are required.',
                confirmButtonColor: 'var(--primary)'
            });
        } else {
            for (const item of items) {
                const quantity = quantities[item.id];
                if (isNaN(quantity) || quantity < 1) {
                    e.preventDefault();
                    console.log('Form submission prevented due to invalid quantity', { itemId: item.id, quantity });
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid Quantity',
                        text: `Please specify a valid quantity for ${item.name}.`,
                        confirmButtonColor: 'var(--primary)'
                    });
                    return;
                }
            }
        }
    });
});
</script>
@endsection