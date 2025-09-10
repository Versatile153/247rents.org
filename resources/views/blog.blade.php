@extends('layouts.app')

@section('content')
<!-- Include Axios and SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Font Awesome -->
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
    }
    .search-form {
        transition: all 0.3s ease;
    }
    .search-form input, .search-form select {
        transition: border-color 0.3s ease;
    }
    .search-form button {
        background-color: var(--primary-dark) !important;
    }
    .search-form button:hover {
        background-color: #000021 !important;
    }
    .item-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }
    .item-card a {
        text-decoration: none;
        color: inherit;
    }
    .autocomplete-dropdown {
        position: inline-block;
        top: 100%;
        left: 0;
        right: auto;
        background: white;
        border: 0.5px solid #d1d5db;
        border-radius: 0.25rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        z-index: 100;
        max-height: 400px;
        overflow-y: auto;
    }
    .autocomplete-item {
        display: flex;
        align-items: center;
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .autocomplete-item:hover {
        background-color: #f3f4f6;
    }
    .autocomplete-item img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        border-radius: 0.25rem;
        margin-right: 0.75rem;
    }
    .item-grid {
        transition: opacity 0.3s ease;
    }
    .item-grid.loading {
        opacity: 0.5;
    }
    .item-image-container {
        width: 100%;
        max-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .item-image-container img {
        width: 100%;
        height: auto;
        object-fit: contain;
        max-height: 300px;
    }
    .short-description {
        display: -webkit-box;
        -webkit-line-text: 2;
        -webkit-box-orientation: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.8s ease-out forwards;
    }
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
    }
    .modal.active {
        opacity: 1;
        visibility: visible;
    }
    .modal-content {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        max-width: 32rem;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        transform: scale(0.95);
        transition: transform 0.3s ease-in-out;
    }
    .modal.active .modal-content {
        transform: scale(1);
    }
    .modal-close {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: white;
        border: 0.5px solid #D1d5db;
        border-radius: 50%;
        width: 2rem;
        height: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #4B55563;
        font-size: 1rem;
        transition: color 0.2s, transform 0.2s;
    }
    .modal-close:hover {
        color: #1F2F2937;
        transform: scale(1.1);
    }
    .form-group {
        margin-bottom: 1.25rem;
    }
    .form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 0.5rem;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #D1d5DB;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        color: var(--text);
        transition: border-color 0.2s ease;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        border-color: var(--primary);
        outline: none;
    }
    .error-message {
        color: #EF4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: none;
    }
    .error-message.active {
        display: block;
    }
    .total-price {
        font-weight: 600;
        color: var(--text);
        margin-top: 1rem;
        font-size: 1rem;
    }
    .btn-primary {
        background-color: var(--primary);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.375rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s ease, transform 0.2s ease;
        font-size: 1rem;
    }
    .btn-primary:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
    }
    @media (max-width: 640px) {
        h1 {
            font-size: 1.875rem;
        }
        p {
            font-size: 1rem;
        }
        .item-image-container {
            max-height: 200px;
        }
        .item-image-container img {
            max-height: 200px;
        }
        .short-description {
            font-size: 0.875rem;
        }
        .modal-content {
            width: 95%;
            padding: 1.25rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="relative min-h-[80vh] flex items-center" style="background: var(--primary) !important; margin-bottom: 2rem;">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
    </div>
    <div class="relative text-center mx-auto text-black px-6 lg:px-12 max-w-full mt-4" style="margin-top: 2rem;">
        <div class="flex flex-col items-center justify-center text-center px-4 py-12 md:py-20">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold mb-4 text-white mt-5">
                Find the Item You Need
            </h1>
            <p class="text-base sm:text-lg lg:text-xl mb-8 sm:mb-12 text-white">
                Discover top party items and equipment for every event occasion.
            </p>
        </div>

        <!-- Desktop Search Form -->
        <form action="{{ route('venues.index') }}" method="GET" class="search-form hidden md:flex justify-start space-x-4 bg-white rounded-full p-2 max-w-4xl mx-auto">
            <div class="flex items-center flex-1 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                </svg>
                <input type="text" id="item-search-desktop" placeholder="Search items..." class="w-full pl-10 pr-4 py-2 rounded-full focus:outline-none" name="search" autocomplete="off">
                <div id="autocomplete-results-desktop" class="autocomplete-dropdown hidden"></div>
            </div>
            <div class="flex items-center flex-1 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 text-white" viewBox="0 0 20 20" fill="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <select style="background-color: var(--primary); color: white;" name="item_type" class="w-full pl-10 pr-4 py-2 rounded-full focus:outline-none appearance-none bg-transparent">
                    <option value="" disabled selected>Select Category</option>
                    @foreach (['Event Space', 'Chairs and Tables', 'Tents and Canopies', 'Sound Equipment', 'Lighting Equipment', 'Projectors and Screens', 'Catering Equipment', 'Party Decorations', 'Vehicles', 'Portable Toilets', 'Generator Sets', 'Air Conditioning Units', 'Photography Equipment', 'Stage Platforms', 'Costumes and Props'] as $type)
                        <option value="{{ $type }}" {{ request('item_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="text-white px-8 py-2 rounded-full focus:outline-none flex items-center">Search Items</button>
        </form>

        <!-- Mobile Search Form -->
        <form action="{{ route('venues.index') }}" method="GET" class="search-form md:hidden space-y-4 bg-white/90 p-6 rounded-lg mx-auto max-w-sm">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                </svg>
                <input type="text" id="item-search-mobile" placeholder="Search items..." class="w-full pl-10 pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-[var(--primary)]" name="search" autocomplete="off">
                <div id="autocomplete-results-mobile" class="autocomplete-dropdown hidden"></div>
            </div>
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-white" viewBox="0 0 20 20" fill="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <select style="background-color: var(--primary); color: white;" name="item_type" class="w-full pl-10 pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-[var(--primary)] appearance-none bg-transparent">
                    <option value="" disabled selected>Select Category</option>
                    @foreach (['Event Space', 'Chairs and Tables', 'Tents and Canopies', 'Sound Equipment', 'Lighting Equipment', 'Projectors and Screens', 'Catering Equipment', 'Party Decorations', 'Vehicles', 'Portable Toilets', 'Generator Sets', 'Air Conditioning Units', 'Photography Equipment', 'Stage Platforms', 'Costumes and Props'] as $type)
                        <option value="{{ $type }}" {{ request('item_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full text-white px-4 py-2 rounded-full focus:outline-none flex items-center justify-center">Search Items</button>
        </form>
    </div>
</section>

<!-- Item Listings Section -->
<section class="w-full" style="background: var(--primary-dark); margin-bottom: 2rem;">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 bg-white py-8">
        <h2 class="text-lg font-semibold mb-4">Filter</h2>
        <form action="{{ route('venues.index') }}" method="GET" class="flex flex-wrap gap-4 mb-6">
            <select name="rating" class="px-4 py-2 bg-white text-black rounded-full focus:outline-none shadow-lg">
                <option value="">All Ratings</option>
                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars & Up</option>
                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars & Up</option>
                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars & Up</option>
                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star & Up</option>
            </select>
            <select name="price" class="px-4 py-2 bg-white text-black rounded-full focus:outline-none shadow-lg">
                <option value="">Sort by Price</option>
                <option value="low-to-high" {{ request('price') == 'low-to-high' ? 'selected' : '' }}>Low to High</option>
                <option value="high-to-low" {{ request('price') == 'high-to-low' ? 'selected' : '' }}>High to Low</option>
            </select>
            <input type="hidden" name="item_type" value="{{ request('item_type') }}">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button type="submit" class="px-4 py-2 text-white rounded-full hover:bg-[var(--primary-dark)]" style="background: var(--primary);">
                <i class="fas fa-filter mr-2"></i>Apply Filters
            </button>
            <a href="/multi-bookings/create" class="px-4 py-2 text-white rounded-full hover:bg-[var(--primary-dark)]" style="background: var(--primary);">
                <i class="fas fa-layer-group mr-2"></i>Multi-Bookings
            </a>
        </form>

        <!-- Dynamic Item Cards -->
        <div id="item-grid" class="item-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($items as $item)
                <div class="item-card">
                    <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                        <div class="item-image-container relative">
                            <a href="{{ route('venues.show', $item->slug) }}">
                                <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/400x300' }}"
                                     alt="{{ $item->name }}" class="item-image"/>
                            </a>
                            @if ($item->discount > 0)
                                <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">{{ $item->discount }}% OFF</span>
                            @endif
                            <a style="color:white;" href="{{ route('venues.show', $item->slug) }}"
                               class="btn-primary absolute bottom-2 right-2 px-3 py-1 text-sm"
                               data-item-id="{{ $item->id }}"
                               data-name="{{ $item->name }}"
                               data-price="{{ $item->price_per_day }}"
                               data-location="{{ $item->location }}"
                               data-type="{{ $item->item_type }}">
                               Rent Now
                            </a>
                        </div>
                        <div class="p-4">
                            <h3 class="text-xl font-semibold mb-1">{{ $item->name }}</h3>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-map-pin text-[var(--primary)]"></i>
                                    <span>{{ $item->location }}</span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <i class="fas fa-money-bill-wave text-[var(--primary)]"></i>
                                    <span>₦{{ number_format($item->price_per_day, 2) }}/Day</span>
                                </div>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-gray-600 mr-2">Rating {{ $item->rating }}/5</span>
                                <div class="flex">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa{{ $item->rating >= $i ? 's' : 'r' }} fa-star {{ $item->rating >= $i ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-600 col-span-full">No items found matching your criteria.</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div id="pagination" class="mt-6 flex justify-center">
            {{ $items->appends(request()->query())->links() }}
        </div>
    </div>
</section>

<!-- List Your Item Section -->
<section class="bg-white text-emerald-900 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-white py-12 px-6 sm:px-8 rounded-3xl shadow-lg" style="background: var(--primary) !important;">
            <div class="text-center">
                <div class="mb-6 animate-fade-in">
                    <img src="https://i.imgur.com/F5sAnrA.png" alt="icon" class="w-16 h-20 mx-auto">
                </div>
                <h1 class="text-3xl sm:text-4xl font-semibold mb-4 font-['Inter']" style="color: #fff !important;">REWRITING THE EVENT STORY IN NIGERIA</h1>
                <p class="mb-8 text-lg sm:text-xl font-['Inter'] max-w-2xl mx-auto" style="color: #fff !important;">
                    Join thousands of event planners using our platform to transform event planning in Nigeria with just a click.
                </p>
                <a href="/about" class="inline-block bg-white text-emerald-900 px-8 py-3 rounded-full font-medium font-['Inter'] hover:bg-gray-100 transition-all duration-300 transform hover:-translate-y-1" style="color: var(--primary-dark) !important;">
                    Learn About Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Booking Modal -->
<section id="bookingModal" class="modal" role="dialog" aria-labelledby="modal-title" aria-modal="true" tabindex="-1">
    <div class="modal-content">
        <button onclick="closeBookingModal()" class="modal-close" aria-label="Close booking modal">
            <i class="fas fa-times"></i>
        </button>
        <h2 id="modal-title">Book Item</h2>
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
        <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST" onsubmit="validateBookingForm(event)">
            @csrf
            <input type="hidden" name="venue_id" id="item_id">
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
            <input type="hidden" name="name" id="item_name">
            <input type="hidden" name="location" id="item_location">
            <input type="hidden" name="price_per_day" id="item_price">
            <input type="hidden" name="type" id="item_type">
            <input type="hidden" name="total_price" id="total_price" value="0">

            <div class="bg-[var(--background)] p-4 rounded-lg mb-6">
                <p class="text-sm"><strong>Item:</strong> <span id="item_name_display">N/A</span></p>
                <p class="text-sm"><strong>Price per Day:</strong> ₦<span id="item_price_display">0.00</span></p>
            </div>

            <div class="space-y-6">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <div class="relative">
                        <input type="date" id="start_date" name="start_date" min="{{ now()->format('Y-m-d') }}"
                               required value="{{ old('start_date') }}"
                               class="pl-10">
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--primary)]"></i>
                    </div>
                    <p id="start_date_error" class="error-message"></p>
                    @error('start_date')
                        <p class="error-message active">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <div class="relative">
                        <input type="date" id="end_date" name="end_date" min="{{ now()->format('Y-m-d') }}"
                               required value="{{ old('end_date') }}"
                               class="pl-10">
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 -translate-y-1/2 text-[var(--primary)]"></i>
                    </div>
                    <p id="end_date_error" class="error-message"></p>
                    @error('end_date')
                        <p class="error-message active">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="guest_count">Quantity</label>
                    <div class="relative">
                        <input type="number" id="guest_count" name="guest_count" min="1" max="100"
                               required value="{{ old('guest_count', 1) }}"
                               class="pl-10">
                        <i class="fas fa-boxes absolute left-3 top-1/2 -translate-y-1/2 text-[var(--primary)]"></i>
                    </div>
                    <p id="guest_count_error" class="error-message"></p>
                    @error('guest_count')
                        <p class="error-message active">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="special_requests">Special Requests</label>
                    <textarea id="special_requests" name="special_requests" rows="4"
                              placeholder="Any special requirements..." maxlength="255"
                              class="w-full">{{ old('special_requests') }}</textarea>
                    <p id="special_requests_error" class="error-message"></p>
                    @error('special_requests')
                        <p class="error-message active">{{ $message }}</p>
                    @enderror
                </div>

                <p id="total-price-display" class="total-price">Estimated Total: ₦0.00</p>

                <button type="submit" class="btn-primary w-full">
                    <i class="fas fa-check-circle"></i> Confirm Booking
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Autocomplete and Filtering JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputs = [
        { inputId: 'item-search-desktop', resultsId: 'autocomplete-results-desktop' },
        { inputId: 'item-search-mobile', resultsId: 'autocomplete-results-mobile' }
    ];
    const itemGrid = document.getElementById('item-grid');
    const pagination = document.getElementById('pagination');
    let debounceTimeout;

    inputs.forEach(({ inputId, resultsId }) => {
        const input = document.getElementById(inputId);
        const results = document.getElementById(resultsId);

        if (!input || !results || !itemGrid || !pagination) return;

        input.addEventListener('input', () => {
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(() => {
                const term = input.value.trim();
                if (term.length < 2) {
                    results.classList.add('hidden');
                    results.innerHTML = '';
                    itemGrid.classList.add('loading');
                    axios.get('{{ route('venues.index') }}', {
                        params: {
                            item_type: '{{ request('item_type') }}',
                            rating: '{{ request('rating') }}',
                            price: '{{ request('price') }}'
                        }
                    })
                    .then(response => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(response.data, 'text/html');
                        itemGrid.innerHTML = doc.querySelector('#item-grid').innerHTML;
                        pagination.innerHTML = doc.querySelector('#pagination').innerHTML;
                        itemGrid.classList.remove('loading');
                    })
                    .catch(error => {
                        console.error('Reset error:', error);
                        itemGrid.innerHTML = '<p class="text-center text-gray-600 col-span-full">Error loading items.</p>';
                        itemGrid.classList.remove('loading');
                    });
                    return;
                }

                itemGrid.classList.add('loading');
                axios.get('{{ route('autocomplete') }}', { params: { term } })
                    .then(response => {
                        results.innerHTML = '';
                        itemGrid.innerHTML = '';
                        const items = response.data;

                        if (items.length === 0) {
                            results.innerHTML = '<div class="p-4 text-gray-500">No items found.</div>';
                            results.classList.remove('hidden');
                            itemGrid.innerHTML = '<p class="text-center text-gray-600 col-span-full">No items found matching your criteria.</p>';
                        } else {
                            items.forEach(item => {
                                // Autocomplete dropdown item
                                const div = document.createElement('div');
                                div.className = 'autocomplete-item';
                                div.innerHTML = `
                                    <img src="${item.image_path}" alt="${item.name}">
                                    <div>
                                        <p class="font-semibold">${item.name}</p>
                                        <p class="text-sm text-gray-500">${item.short_description || item.item_type}</p>
                                    </div>
                                `;
                                div.addEventListener('click', () => {
                                    window.location.href = `/item/${item.slug}`;
                                });
                                results.appendChild(div);

                                // Search result card (clickable, no Book Now button)
                                const card = document.createElement('div');
                                card.className = 'item-card';
                                card.innerHTML = `
                                    <a href="/item/${item.slug}" class="block">
                                        <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                                            <div class="item-image-container relative">
                                                <img src="${item.image_path}" alt="${item.name}" class="item-image"/>
                                                ${item.discount > 0 ? `<span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">${item.discount}% OFF</span>` : ''}
                                            </div>
                                            <div class="p-4">
                                                <h3 class="text-xl font-bold mb-1">${item.name}</h3>
                                                <p class="text-sm text-gray-600 short-description mb-2">${item.short_description || ''}</p>
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center space-x-2">
                                                        <i class="fas fa-map-pin text-[var(--primary)]"></i>
                                                        <span>${item.location || 'N/A'}</span>
                                                    </div>
                                                    <div class="flex items-center space-x-1">
                                                        <i class="fas fa-money-bill-wave text-[var(--primary)]"></i>
                                                        <span>₦${Number(item.price_per_day || 0).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')}/Day</span>
                                                    </div>
                                                </div>
                                                <div class="mt-2 flex items-center justify-between">
                                                    <span class="text-gray-600 mr-2">Rating ${item.rating || 0}/5</span>
                                                    <div class="flex">
                                                        ${Array.from({length: 5}, (_, i) => `
                                                            <i class="fa${(item.rating || 0) >= i + 1 ? 's' : 'r'} fa-star ${(item.rating || 0) >= i + 1 ? 'text-yellow-400' : 'text-gray-300'}"></i>
                                                        `).join('')}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                `;
                                itemGrid.appendChild(card);
                            });
                            results.classList.remove('hidden');
                        }

                        pagination.innerHTML = '';
                        itemGrid.classList.remove('loading');
                    })
                    .catch(error => {
                        console.error('Autocomplete error:', error);
                        results.innerHTML = '<p class="p-4 text-red-600 text-sm">Error fetching items.</p>';
                        results.classList.remove('hidden');
                        itemGrid.innerHTML = '<p class="text-center text-gray-600 col-span-full">Error loading items.</p>';
                        pagination.innerHTML = '';
                        itemGrid.classList.remove('loading');
                    });
            }, 300);
        });

        document.addEventListener('click', (e) => {
            if (!input.contains(e.target) && !results.contains(e.target)) {
                results.classList.add('hidden');
            }
        });
    });

    function openBookingModal(element) {
        const modal = document.getElementById('bookingModal');
        const itemId = element.getAttribute('data-item-id');
        const itemName = element.getAttribute('data-name');
        const itemPrice = element.getAttribute('data-price');
        const itemLocation = element.getAttribute('data-location');
        const itemType = element.getAttribute('data-type');

        document.getElementById('item_id').value = itemId;
        document.getElementById('item_name').value = itemName;
        document.getElementById('item_price').value = itemPrice;
        document.getElementById('item_location').value = itemLocation;
        document.getElementById('item_type').value = itemType;
        document.getElementById('item_name_display').textContent = itemName;
        document.getElementById('item_price_display').textContent = Number(itemPrice).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        modal.classList.add('active');
        modal.querySelector('#modal-title').focus();
        updateTotalPrice();
    }

    function closeBookingModal() {
        const modal = document.getElementById('bookingModal');
        modal.classList.remove('active');
        document.getElementById('bookingForm').reset();
        document.getElementById('total-price-display').textContent = 'Estimated Total: ₦0.00';
        document.getElementById('total_price').value = '0';
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.classList.remove('active');
        });
    }

    function updateTotalPrice() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        const quantity = parseInt(document.getElementById('guest_count').value, 10);
        const pricePerDay = parseFloat(document.getElementById('item_price').value);
        const totalPriceDisplay = document.getElementById('total-price-display');
        const totalPriceInput = document.getElementById('total_price');

        if (startDate && endDate && quantity >= 1 && new Date(endDate) > new Date(startDate)) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const days = (end - start) / (1000 * 60 * 60 * 24);
            const total = days * pricePerDay * quantity;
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
        const maxQuantity = 100;

        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.classList.remove('active');
        });

        if (!startDate) {
            document.getElementById('start_date_error').textContent = 'Start date is required.';
            document.getElementById('start_date_error').classList.add('active');
            isValid = false;
        } else if (startDate < today) {
            document.getElementById('start_date_error').textContent = 'Start date must be today or later.';
            document.getElementById('start_date_error').classList.add('active');
            isValid = false;
        }

        if (!endDate) {
            document.getElementById('end_date_error').textContent = 'End date is required.';
            document.getElementById('end_date_error').classList.add('active');
            isValid = false;
        } else if (startDate && endDate && new Date(endDate) <= new Date(startDate)) {
            document.getElementById('end_date_error').textContent = 'End date must be after start date.';
            document.getElementById('end_date_error').classList.add('active');
            isValid = false;
        }

        if (isNaN(quantity) || quantity < 1) {
            document.getElementById('guest_count_error').textContent = 'At least one item is required.';
            document.getElementById('guest_count_error').classList.add('active');
            isValid = false;
        } else if (quantity > maxQuantity) {
            document.getElementById('guest_count_error').textContent = `Quantity cannot exceed ${maxQuantity}.`;
            document.getElementById('guest_count_error').classList.add('active');
            isValid = false;
        }

        if (specialRequests.length > 255) {
            document.getElementById('special_requests_error').textContent = 'Special requests cannot exceed 255 characters.';
            document.getElementById('special_requests_error').classList.add('active');
            isValid = false;
        }

        if (isValid) {
            const total = parseFloat(document.getElementById('total_price').value);
            const itemName = document.getElementById('item_name').value;
            Swal.fire({
                icon: 'info',
                title: 'Confirm Booking',
                html: `
                    <div style="text-align: left; font-size: 0.9rem;">
                        <p><strong>Item:</strong> ${itemName}</p>
                        <p><strong>Start Date:</strong> ${startDate}</p>
                        <p><strong>End Date:</strong> ${endDate}</p>
                        <p><strong>Quantity:</strong> ${quantity}</p>
                        <p><strong>Total Price:</strong> ₦${total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')}</p>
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
    }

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

    document.getElementById('start_date').addEventListener('change', updateTotalPrice);
    document.getElementById('end_date').addEventListener('change', updateTotalPrice);
    document.getElementById('guest_count').addEventListener('input', updateTotalPrice);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.getElementById('bookingModal').classList.contains('active')) {
            closeBookingModal();
        }
    });
});
</script>

@endsection