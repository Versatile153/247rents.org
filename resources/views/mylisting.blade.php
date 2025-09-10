@extends('layouts.app1')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
    :root {
        --emerald: #047857;
        --navy: #1e3a8a;
    }
    .header-banner {
        background:#0167B8;
        color: white;
        border-radius: 0.75rem;
        overflow: hidden;
    }
    .venue-card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    .venue-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }
    .action-btn {
        background: linear-gradient(90deg, var(--navy), #3b82f6);
        color: white;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    .action-btn:hover {
        background: linear-gradient(90deg, #1e40af, #2563eb);
        transform: scale(1.05);
    }
    .action-btn i {
        margin-right: 0.5rem;
        font-size: 1rem;
    }
    .status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
    }
    .status-active {
        background: #ecfdf5;
        color: var(--emerald);
    }
    .status-inactive {
        background: #fef2f2;
        color: #dc2626;
    }
    .fab-container {
        position: fixed;
        bottom: 1.5rem;
        left: 0; /* Left-aligned at 0px */
        z-index: 50;
    }
    .fab-button {
        background: linear-gradient(90deg, var(--emerald), #059669);
        color: white;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }
    .fab-button:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(0,0,0,0.3);
    }
    .fab-menu {
        position: absolute;
        bottom: 4.5rem;
        left: 0;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.2);
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        width: 200px;
    }
    .fab-menu.active {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .fab-link {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: #374151;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        border-radius: 8px;
        margin: 4px 8px;
    }
    .fab-link:hover {
        color: var(--navy);
        background: #f1f5f9;
    }
    .fab-link.active {
        color: var(--emerald);
        background: #ecfdf5;
    }
    .fab-link i {
        margin-right: 12px;
        font-size: 1.1rem;
    }
    .fab-menu::before {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 16px;
        width: 0;
        height: 0;
        border-left: 8px solid transparent;
        border-right: 8px solid transparent;
        border-top: 8px solid white;
    }
    .animate-slide-in {
        animation: slideIn 0.4s ease-out;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .zoom-in {
        animation: zoomIn 0.6s ease-out;
    }
    @keyframes zoomIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @media (max-width: 640px) {
        .header-banner {
            padding: 1.5rem;
        }
        .venue-card {
            padding: 1rem;
        }
        .action-btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .fab-container {
            bottom: 1rem;
            left: 0;
        }
        .fab-button {
            width: 48px;
            height: 48px;
        }
        .fab-menu {
            width: 180px;
        }
        .fab-link {
            font-size: 0.9rem;
            padding: 10px 12px;
        }
        .fab-link i {
            font-size: 1rem;
        }
    }
    @media (min-width: 1024px) {
        .venue-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
</style>

<main class="container mx-auto px-4 py-8">
    <!-- Header Banner -->
    <div class="header-banner mb-6 fade-in">
        <div class="flex flex-col sm:flex-row items-center justify-between p-6 sm:p-8">
            <div class="mb-4 sm:mb-0 text-left">
                <h1 class="text-2xl sm:text-3xl font-bold">Manage Your Items</h1>
                <p class="text-sm sm:text-base mt-2">List, edit, or remove your items with ease.</p>
            </div>
            <a href="{{ route('venues.create') }}" class="action-btn" aria-label="Add New Venue">
                <i class="fas fa-plus-circle"></i> Add Item
            </a>
        </div>
    </div>

   

    <!-- My Listings -->
    <section class="bg-white shadow rounded-lg p-4 sm:p-6 max-w-5xl mx-auto zoom-in">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 text-left">My Listings</h3>
            <div class="mt-4 sm:mt-0">
                <label for="status-filter" class="sr-only">Filter by Status</label>
                <select id="status-filter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600" onchange="filterVenues()">
                    <option value="all">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        @if (session('success'))
            <div class="bg-emerald-50 text-emerald-900 p-4 rounded-lg mb-6 border fade-in">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-600 text-white p-4 rounded-lg mb-6 border fade-in">
                {{ session('error') }}
            </div>
        @endif
        @if ($venues->isEmpty())
            <p class="text-gray-600 text-left text-sm sm:text-base">You haven't listed any item yet. <a href="{{ route('venues.create') }}" class="text-emerald-600 hover:underline">Add one now!</a></p>
        @else
            <div class="venue-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($venues as $venue)
                    <div class="venue-card p-4" data-status="{{ $venue->status ?? 'active' }}">
                        <div class="relative mb-3">
                            <img src="{{ $venue->image ?? asset('images/placeholder.jpg') }}" alt="{{ $venue->name }}" class="w-full h-32 object-cover rounded-lg">
                            <span class="status-badge absolute top-2 left-2 {{ $venue->status === 'inactive' ? 'status-inactive' : 'status-active' }}">
                                {{ ucfirst($venue->status ?? 'active') }}
                            </span>
                        </div>
                        <h4 class="text-base sm:text-lg font-semibold text-navy text-left">{{ $venue->name }}</h4>
                        <p class="text-xs sm:text-sm text-gray-600 text-left">{{ $venue->location }}</p>
                        <p class="text-xs sm:text-sm text-gray-700 mt-1 text-left">${{ number_format($venue->price_per_day, 2) }} / day</p>
                        <div class="flex justify-between items-center mt-3">
                            <a href="#" class="text-emerald-600 hover:text-emerald-800 text-xs sm:text-sm" aria-label="Edit {{ $venue->name }}">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="#" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $venue->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs sm:text-sm" aria-label="Delete {{ $venue->name }}">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

  
</main>

<script>
function toggleFabMenu() {
    const menu = document.getElementById('fab-menu');
    const icon = document.getElementById('fab-icon');
    menu.classList.toggle('active');
    icon.classList.toggle('fa-plus');
    icon.classList.toggle('fa-times');
}

function filterVenues() {
    const filter = document.getElementById('status-filter').value;
    const cards = document.querySelectorAll('.venue-card');
    cards.forEach(card => {
        const status = card.getAttribute('data-status');
        if (filter === 'all' || status === filter) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection