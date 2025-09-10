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
    .filter-container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        padding: 2rem;
        border-radius: 0.75rem;
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        margin-bottom: 2rem;
    }
    .item-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    .item-card {
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    .item-card:hover {
        transform: translateY(-4px);
    }
    .item-image-container {
        width: 100%;
        height: 200px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background-color: #f1f1f1;
    }
    .item-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        object-position: center;
    }
    .item-details {
        padding: 1.5rem;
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
        transition: background-color 0.3s ease, transform 0.3s ease;
        font-size: 1rem;
        cursor: pointer;
        border: none;
    }
    .btn-secondary:hover {
        background-color: #d97706;
        transform: translateY(-3px);
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 0.5rem;
    }
    .form-group select, .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 1rem;
    }
    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
    }
    .cart-count {
        background-color: var(--secondary);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
    }
    .cart-footer {
        position: sticky;
        bottom: 0;
        background: white;
        border-top: 1px solid #d1d5db;
        box-shadow: 0 -4px 8px rgba(0,0,0,0.1);
        padding: 1.5rem;
        margin-top: 2rem;
        z-index: 10;
    }
    .cart-summary {
        display: none;
        background: var(--background);
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        max-height: 300px;
        overflow-y: auto;
    }
    .cart-summary.active {
        display: block;
    }
    .cart-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e5e7eb;
    }
    @media (max-width: 640px) {
        .item-grid {
            grid-template-columns: 1fr;
        }
        .filter-container {
            padding: 1.5rem;
        }
        .btn-primary, .btn-secondary {
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
        }
        .cart-footer {
            padding: 1rem;
        }
    }
</style>

<!-- Multi-Booking Create Section -->
<section class="w-full py-12">
    <div class="section-header">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4 text-white text-center">Select Items for Booking</h1>
        <p class="text-lg text-gray-200 text-center">Choose from our curated selection of items</p>
    </div>

    <div class="filter-container">
        <form action="{{ route('multi-bookings.create') }}" method="GET">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="form-group">
                    <label for="name">Item Name</label>
                    <input type="text" name="name" id="name" value="{{ request('name') }}" placeholder="Enter item name">
                </div>
               
                <div class="form-group">
                    <label for="price">Price</label>
                    <select name="price" id="price">
                        <option value="">Sort by Price</option>
                        <option value="low-to-high" {{ request('price') == 'low-to-high' ? 'selected' : '' }}>Low to High</option>
                        <option value="high-to-low" {{ request('price') == 'high-to-low' ? 'selected' : '' }}>High to Low</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="rating">Rating</label>
                    <select name="rating" id="rating">
                        <option value="">Any Rating</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3+ Stars</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4+ Stars</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                    </select>
                </div>
                <div class="form-group flex items-end">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-filter mr-2"></i> Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="max-w-7xl mx-auto mb-6 px-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 sm:gap-0">
        <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">Available Items</h2>
        <div class="cart-count text-sm sm:text-base flex items-center">
            <i class="fas fa-cart-shopping mr-2"></i> 
            <span id="cart-count">0</span> items selected
        </div>
    </div>

    <form id="checkout-form" action="{{ route('multi-bookings.checkout') }}" method="GET">
        <div class="item-grid">
            @forelse ($items as $item)
                <div class="item-card">
                    <div class="item-image-container">
                        <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/400x300' }}" alt="{{ $item->name }}" class="item-image">
                    </div>
                    <div class="item-details">
                        <h3 class="text-xl font-semibold text-gray-800">{{ $item->name }}</h3>
                        <p class="text-sm text-gray-600">Type: {{ $item->item_type }}</p>
                        <p class="text-sm text-gray-600">Price per day: ₦{{ number_format($item->price_per_day, 2) }}</p>
                        <p class="text-sm text-gray-600">Location: {{ $item->location }}</p>
                        <p class="text-sm text-gray-600">Rating: {{ $item->rating ? number_format($item->rating, 1) . '/5' : 'Unrated' }}</p>
                        <p class="text-sm text-gray-600">Amenities: {{ $item->amenities_description ?: 'None' }}</p>
                        <div class="checkbox-container">
                            <input type="checkbox" name="item_ids[]" value="{{ $item->id }}" id="item-{{ $item->id }}" data-name="{{ $item->name }}">
                            <label for="item-{{ $item->id }}">Select Item</label>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-600 text-lg col-span-full">No items found.</p>
            @endforelse
        </div>

        <div class="cart-footer p-4 bg-white shadow-md rounded-md">
            <div id="cart-summary" class="cart-summary mb-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Selected Items</h3>
                <div id="cart-items-list"></div>
            </div>
            
            <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3">
                <button type="button" id="toggle-cart-summary" class="btn-secondary w-full sm:w-auto">
                    <i class="fas fa-cart-shopping mr-2"></i> View Cart (<span id="cart-count-footer">0</span>)
                </button>
                
                <button type="button" id="proceed-to-checkout" class="btn-primary w-full sm:w-auto">
                    <i class="fas fa-arrow-right mr-2"></i> Proceed to Checkout
                </button>
            </div>
        </div>
    </form>

    {{ $items->links() }}
</section>

<!-- JavaScript for Cart Count and Checkout -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cartCount = document.getElementById('cart-count');
    const cartCountFooter = document.getElementById('cart-count-footer');
    const cartSummary = document.getElementById('cart-summary');
    const cartItemsList = document.getElementById('cart-items-list');
    const toggleCartSummary = document.getElementById('toggle-cart-summary');
    const proceedButton = document.getElementById('proceed-to-checkout');
    const checkboxes = document.querySelectorAll('input[name="item_ids[]"]');

    const updateCartDisplay = () => {
        const checkedItems = document.querySelectorAll('input[name="item_ids[]"]:checked');
        const checkedCount = checkedItems.length;
        console.log(`Updating cart count: ${checkedCount}`);
        cartCount.textContent = checkedCount;
        cartCountFooter.textContent = checkedCount;

        cartItemsList.innerHTML = '';
        checkedItems.forEach(item => {
            const name = item.dataset.name;
            const div = document.createElement('div');
            div.className = 'cart-item';
            div.innerHTML = `
                <span>${name}</span>
                <button type="button" class="text-red-500 text-sm remove-item" data-item-id="${item.value}">Remove</button>
            `;
            cartItemsList.appendChild(div);
        });

        // Add event listeners to newly created remove buttons
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', () => {
                const itemId = button.dataset.itemId;
                const checkbox = document.getElementById(`item-${itemId}`);
                if (checkbox) {
                    checkbox.checked = false;
                    updateCartDisplay();
                    Swal.fire({
                        icon: 'success',
                        title: 'Item Removed',
                        text: `${checkbox.dataset.name} has been removed from the cart.`,
                        confirmButtonColor: 'var(--primary)',
                        timer: 1500,
                        timerProgressBar: true
                    });
                    console.log(`Item removed: ${itemId}`);
                }
            });
        });
    };

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            console.log(`Checkbox changed: ${checkbox.value} ${checkbox.checked}`);
            updateCartDisplay();
            if (checkbox.checked) {
                Swal.fire({
                    icon: 'success',
                    title: 'Item Added',
                    text: `${checkbox.dataset.name} has been added to the cart.`,
                    confirmButtonColor: 'var(--primary)',
                    timer: 1500,
                    timerProgressBar: true
                });
            }
        });
    });

    toggleCartSummary.addEventListener('click', () => {
        cartSummary.classList.toggle('active');
        console.log('Cart summary toggled:', cartSummary.classList.contains('active') ? 'visible' : 'hidden');
    });

    proceedButton.addEventListener('click', () => {
        console.log('Checkout button clicked');
        const checkedItems = document.querySelectorAll('input[name="item_ids[]"]:checked');
        console.log(`Proceed to checkout clicked, checked items: ${checkedItems.length}`);
        const itemIds = Array.from(checkedItems).map(item => item.value);
        console.log('Selected item IDs:', itemIds);
        if (itemIds.length === 0) {
            console.log('No items selected for checkout');
            Swal.fire({
                icon: 'warning',
                title: 'No Items Selected',
                text: 'Please select at least one item to proceed.',
                confirmButtonColor: 'var(--primary)'
            });
            return;
        }
        const url = `/multi-bookings/checkout?${itemIds.map(id => `item_ids[]=${encodeURIComponent(id)}`).join('&')}`;
        console.log('Redirecting to:', url);
        window.location.href = url;
    });

    // Initialize cart display
    updateCartDisplay();
});
</script>
@endsection