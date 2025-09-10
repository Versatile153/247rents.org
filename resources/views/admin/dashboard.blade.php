@extends('layouts.admin')

@section('title', 'Admin Dashboard - 247Rents')

@section('content')
    <div class="max-w-7xl mx-auto">
        <header class="mb-8">
            <h1 class="text-3xl font-semibold text-[var(--text-primary)]">
                Welcome, {{ Auth::user()->first_name ?? 'Admin' }}!
            </h1>
            <p class="text-[var(--text-primary)] mt-2">
                Manage your 247Rents operations from this dashboard.
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Bookings Card -->
            <div class="bg-[rgba(255,255,255,0.3)] backdrop-filter blur-[12px] rounded-xl p-6 shadow-lg transition-transform hover:-translate-y-1">
                <div class="flex items-center gap-4">
                    <i class="fas fa-calendar-check text-3xl text-[var(--text-primary)]"></i>
                    <h2 class="text-xl font-semibold text-[var(--text-primary)]">Bookings</h2>
                </div>
                <p class="text-2xl font-bold text-[var(--text-primary)] mt-4">{{ $bookingsCount }}</p>
                <p class="text-sm text-[var(--text-primary)]">Total bookings this month</p>
                <a href="{{ url('/admin/bookings') }}" class="mt-4 inline-block text-[var(--accent)] hover:text-[#3b82f6] font-medium" aria-label="View all bookings">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Messages Card -->
            <div class="bg-[rgba(255,255,255,0.3)] backdrop-filter blur-[12px] rounded-xl p-6 shadow-lg transition-transform hover:-translate-y-1">
                <div class="flex items-center gap-4">
                    <i class="fas fa-address-book text-3xl text-[var(--text-primary)]"></i>
                    <h2 class="text-xl font-semibold text-[var(--text-primary)]">Messages</h2>
                </div>
                <p class="text-2xl font-bold text-[var(--text-primary)] mt-4">{{ $contactsCount }}</p>
                <p class="text-sm text-[var(--text-primary)]">Pending inquiries</p>
                <a href="{{ url('/admin/contact') }}" class="mt-4 inline-block text-[var(--accent)] hover:text-[#3b82f6] font-medium" aria-label="View all messages">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Subscribers Card -->
            <div class="bg-[rgba(255,255,255,0.3)] backdrop-filter blur-[12px] rounded-xl p-6 shadow-lg transition-transform hover:-translate-y-1">
                <div class="flex items-center gap-4">
                    <i class="fas fa-envelope text-3xl text-[var(--text-primary)]"></i>
                    <h2 class="text-xl font-semibold text-[var(--text-primary)]">Subscribers</h2>
                </div>
                <p class="text-2xl font-bold text-[var(--text-primary)] mt-4">{{ $subscribersCount }}</p>
                <p class="text-sm text-[var(--text-primary)]">Total email subscribers</p>
                <a href="{{ url('/emails') }}" class="mt-4 inline-block text-[var(--accent)] hover:text-[#3b82f6] font-medium" aria-label="View all subscribers">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Quick Actions Card -->
            <div class="bg-[rgba(255,255,255,0.3)] backdrop-filter blur-[12px] rounded-xl p-6 shadow-lg transition-transform hover:-translate-y-1">
                <div class="flex items-center gap-4">
                    <i class="fas fa-cog text-3xl text-[var(--text-primary)]"></i>
                    <h2 class="text-xl font-semibold text-[var(--text-primary)]">Quick Actions</h2>
                </div>
                <div class="mt-4 flex flex-col gap-3">
                    <a href="{{ url('/items/create') }}" class="text-[var(--text-primary)] hover:text-[var(--accent)] flex items-center gap-2" aria-label="Create new item">
                        <i class="fas fa-plus-circle"></i> Create Item
                    </a>
                    
                    <a href="{{ url('/admin/247rents') }}" class="text-[var(--text-primary)] hover:text-[var(--accent)] flex items-center gap-2" aria-label="Manage items">
                        <i class="fas fa-building"></i> Manage Items
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .grid > div {
            animation: slideIn 0.6s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 640px) {
            .grid > div {
                padding: 16px;
            }
            .grid > div h2 {
                font-size: 1.25rem;
            }
            .grid > div p.text-2xl {
                font-size: 1.5rem;
            }
        }
    </style>
@endsection