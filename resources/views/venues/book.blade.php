
@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9fafb;
    }
    .card-container {
        animation: fadeIn 0.8s ease-out;
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-radius: 0.5rem;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .btn-book {
        background-color: #013660;
        color: white;
        transition: all 0.3s ease;
    }
    .btn-book:hover {
        background-color: #012a4b;
        transform: translateY(-1px);
    }
    .text-navy {
        color: #014A87;
    }
    .form-label {
        color: #0167B8;
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
    }
    .form-input {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.25rem;
        margin-bottom: 1rem;
        font-family: 'Poppins', sans-serif;
    }
    .form-error {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: -0.75rem;
        margin-bottom: 0.75rem;
    }
    .alert {
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 0.5rem;
    }
    .alert-error {
        background-color: #fee2e2;
        color: #991b1b;
    }
    @media (max-width: 640px) {
        .card-container {
            padding: 1.5rem;
        }
    }
</style>

<section class="py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card-container p-6 sm:p-8">
            <div class="flex items-center mb-6">
                <div class="w-16 h-16 rounded-lg overflow-hidden mr-4">
                    <img src="{{ $venue->image ? asset($venue->image) : 'https://placehold.co/400' }}" 
                         alt="{{ $venue->name }}" 
                         class="w-full h-full object-cover">
                </div>
                <div>
                    <h2 class="text-2xl font-semibold text-navy">{{ $venue->name }}</h2>
                    <p class="text-gray-600">₦{{ number_format($venue->price_per_day ?? 0) }} per day</p>
                </div>
            </div>

            <form action="{{ route('venues.book', $venue->id) }}" method="POST" id="booking-form">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" id="start_date" name="start_date" 
                               class="form-input" required
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               value="{{ old('start_date') }}">
                        @error('start_date')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" id="end_date" name="end_date" 
                               class="form-input" required
                               min="{{ now()->addDays(2)->format('Y-m-d') }}"
                               value="{{ old('end_date') }}">
                        @error('end_date')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="mb-4">
                    <label for="guest_count" class="form-label">Number of Guests</label>
                    <input type="number" id="guest_count" name="guest_count" 
                           class="form-input" required
                           min="1" max="{{ is_numeric($venue->capacity) ? (int)$venue->capacity : 100 }}"
                           value="{{ old('guest_count', 1) }}">
                    @error('guest_count')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="special_requests" class="form-label">Special Requests (Optional)</label>
                    <textarea id="special_requests" name="special_requests" 
                              class="form-input" rows="3">{{ old('special_requests') }}</textarea>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg mb-6">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Subtotal:</span>
                        <span class="font-medium" id="subtotal-display">₦0</span>
                    </div>
                    @if($venue->discount)
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Discount ({{ $venue->discount }}%):</span>
                        <span class="text-green-600 font-medium" id="discount-display">-₦0</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-lg font-semibold text-navy">
                        <span>Total:</span>
                        <span id="total-display">₦0</span>
                    </div>
                </div>
                <button type="submit" class="btn-book w-full py-3 rounded-full font-medium text-lg">
                    <i class="fas fa-calendar-check mr-2"></i> Confirm Booking
                </button>
            </form>
        </div>
        <div class="text-center mt-6">
            <a href="{{ route('venues.show', $venue->slug) }}" class="text-navy text-sm font-medium hover:underline" aria-label="Back to {{ $venue->name }}">
                <i class="fas fa-arrow-left mr-2"></i> Back to Venue
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Booking form loaded', { venue_id: '{{ $venue->id }}', venue_slug: '{{ $venue->slug }}' });
    
    const pricePerDay = {{ $venue->price_per_day ?? 0 }};
    const discount = {{ $venue->discount ?? 0 }};
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    function calculatePrice() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (startDate && endDate && startDate < endDate) {
            const diffTime = Math.abs(endDate - startDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            const subtotal = pricePerDay * diffDays;
            const discountAmount = subtotal * (discount / 100);
            const total = subtotal - discountAmount;
            
            document.getElementById('subtotal-display').textContent = `₦${subtotal.toLocaleString()}`;
            if (document.getElementById('discount-display')) {
                document.getElementById('discount-display').textContent = `-₦${discountAmount.toLocaleString()}`;
            }
            document.getElementById('total-display').textContent = `₦${total.toLocaleString()}`;
        }
    }
    
    startDateInput.addEventListener('change', function() {
        if (startDateInput.value) {
            const startDate = new Date(startDateInput.value);
            const minEndDate = new Date(startDate);
            minEndDate.setDate(startDate.getDate() + 1);
            endDateInput.min = minEndDate.toISOString().split('T')[0];
            
            if (endDateInput.value && new Date(endDateInput.value) <= startDate) {
                endDateInput.value = minEndDate.toISOString().split('T')[0];
            }
            calculatePrice();
        }
    });
    
    endDateInput.addEventListener('change', calculatePrice);
    
    const bookingForm = document.getElementById('booking-form');
    bookingForm.addEventListener('submit', function(e) {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (startDate < today) {
            e.preventDefault();
            alert('Start date must be in the future.');
        }
        if (startDate >= endDate) {
            e.preventDefault();
            alert('End date must be after start date.');
        }
    });
    
    // Initialize dates
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    startDateInput.value = tomorrow.toISOString().split('T')[0];
    startDateInput.min = tomorrow.toISOString().split('T')[0];
    
    const dayAfterTomorrow = new Date(tomorrow);
    dayAfterTomorrow.setDate(tomorrow.getDate() + 1);
    endDateInput.value = dayAfterTomorrow.toISOString().split('T')[0];
    endDateInput.min = dayAfterTomorrow.toISOString().split('T')[0];
    
    calculatePrice();
});
</script>
@endpush
@endsection
