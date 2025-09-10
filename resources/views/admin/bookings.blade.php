
@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<section class="min-h-screen bg-gray-50 py-8 sm:py-12 lg:py-16 px-4 sm:px-6 lg:px-8">
    <div class="container max-w-7xl mx-auto">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-8 sm:mb-12 text-center">Admin Booking Management</h1>

        <!-- Filter Navigation -->
        <nav class="flex justify-center gap-4 mb-8" role="navigation">
            <a href="?filter=single{{ request()->query() ? '&' . http_build_query(request()->except('filter', 'page')) : '' }}"
               class="px-4 py-2 rounded-md text-sm font-medium {{ $filter === 'single' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-blue-700 hover:text-white transition"
               aria-current="{{ $filter === 'single' ? 'page' : 'false' }}">Single Bookings</a>
            <a href="?filter=multi{{ request()->query() ? '&' . http_build_query(request()->except('filter', 'page')) : '' }}"
               class="px-4 py-2 rounded-md text-sm font-medium {{ $filter === 'multi' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-blue-700 hover:text-white transition"
               aria-current="{{ $filter === 'multi' ? 'page' : 'false' }}">Multi Bookings</a>
        </nav>

        <!-- Filter Section -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-8" role="region" aria-label="Booking Filters">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-6">Filter {{ $filter === 'multi' ? 'Multi' : 'Single' }} Bookings</h2>
            <form id="filterForm" action="{{ route('admin.bookings') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="flex flex-col">
                    <label for="specific_date" class="text-sm font-medium text-gray-700 mb-2">Specific Date</label>
                    <input type="date" id="specific_date" name="specific_date" value="{{ request('specific_date') }}" class="form-input rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex flex-col">
                    <label for="start_date" class="text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-input rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex flex-col">
                    <label for="end_date" class="text-sm font-medium text-gray-700 mb-2">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-input rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex flex-col">
                    <label for="month" class="text-sm font-medium text-gray-700 mb-2">Month</label>
                    <select id="month" name="month" class="form-input rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Month</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col">
                    <label for="year" class="text-sm font-medium text-gray-700 mb-2">Year</label>
                    <select id="year" name="year" class="form-input rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Year</option>
                        @foreach (range(\Carbon\Carbon::now()->year - 5, \Carbon\Carbon::now()->year + 5) as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn btn-primary w-full flex items-center justify-center">
                        <i class="fas fa-filter mr-2"></i> Apply Filters
                    </button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('admin.bookings', ['filter' => $filter]) }}" class="btn btn-secondary w-full flex items-center justify-center">
                        <i class="fas fa-eraser mr-2"></i> Clear Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Bookings Section -->
        <div class="bg-white shadow-md rounded-lg p-6" role="region" aria-label="Bookings Section">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-6">{{ $filter === 'multi' ? 'Multi' : 'Single' }} Bookings</h2>
            @if ($bookings->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($bookings as $booking)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-5 hover:shadow-lg transition-shadow duration-200">
                            @if ($filter === 'multi')
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">Booking ID</span>
                                    <p class="text-base text-gray-900">Multi-{{ $booking->id }}</p>
                                </div>
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">User Email</span>
                                    <p class="text-base text-gray-900 truncate" title="{{ $booking->user->email ?? $booking->email ?? 'N/A' }}">{{ $booking->user->email ?? $booking->email ?? 'N/A' }}</p>
                                </div>
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">Items</span>
                                    <ul class="list-disc pl-5 text-base text-gray-900">
                                        @foreach ($booking->items as $item)
                                            <li class="flex items-center gap-2">
                                                <a href="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/400x300' }}" target="_blank" title="View {{ $item->pivot->name ?? $item->name ?? 'N/A' }} image">
                                                    <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/400x300' }}" alt="{{ $item->pivot->name ?? $item->name ?? 'N/A' }}" class="w-12 h-12 object-contain rounded-md">
                                                </a>
                                                {{ $item->pivot->name ?? $item->name ?? 'N/A' }} 
                                                (Qty: {{ $item->pivot->quantity }},
                                                ₦{{ number_format($item->pivot->price_per_day ?? $item->price_per_day ?? 0, 2) }}
                                                {{ $item->pivot->discount ? ', ' . $item->pivot->discount . '% off' : '' }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">Special Requests</span>
                                    <p class="text-base text-gray-900 truncate" title="{{ $booking->special_requests ?? 'N/A' }}">{{ $booking->special_requests ?? 'N/A' }}</p>
                                </div>
                            @else
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">Booking ID</span>
                                    <p class="text-base text-gray-900">{{ $booking->id }}</p>
                                </div>
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">User Email</span>
                                    <p class="text-base text-gray-900 truncate" title="{{ $booking->user->email ?? $booking->email ?? 'N/A' }}">{{ $booking->user->email ?? $booking->email ?? 'N/A' }}</p>
                                </div>
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">Item</span>
                                    <div class="flex items-center gap-2">
                                        @if ($booking->item)
                                            <a href="{{ $booking->item->image_path ? asset('storage/' . $booking->item->image_path) : 'https://placehold.co/400x300' }}" target="_blank" title="View {{ $booking->item->name ?? 'N/A' }} image">
                                                <img src="{{ $booking->item->image_path ? asset('storage/' . $booking->item->image_path) : 'https://placehold.co/400x300' }}" alt="{{ $booking->item->name ?? 'N/A' }}" class="w-12 h-12 object-contain rounded-md">
                                            </a>
                                            <p class="text-base text-gray-900 truncate" title="{{ $booking->item->name ?? 'N/A' }}">{{ $booking->item->name ?? 'N/A' }}</p>
                                        @else
                                            <img src="https://placehold.co/400x300" alt="Deleted Item" class="w-12 h-12 object-contain rounded-md">
                                            <p class="text-base text-gray-900 truncate" title="Item deleted">Item deleted</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-600">Quantity</span>
                                    <p class="text-base text-gray-900">{{ $booking->guest_count ?? 'N/A' }}</p>
                                </div>
                            @endif
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Start Date</span>
                                <p class="text-base text-gray-900">{{ \Carbon\Carbon::parse($booking->start_date)->format('M j, Y') }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">End Date</span>
                                <p class="text-base text-gray-900">{{ \Carbon\Carbon::parse($booking->end_date)->format('M j, Y') }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Item Delivery Date</span>
                                <p class="text-base text-gray-900">{{ $booking->item_delivery_date ? \Carbon\Carbon::parse($booking->item_delivery_date)->format('M j, Y') : 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Event Start Time</span>
                                <p class="text-base text-gray-900">{{ $booking->event_start_time ? \Carbon\Carbon::parse($booking->event_start_time)->format('H:i') : 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Event End Time</span>
                                <p class="text-base text-gray-900">{{ $booking->event_end_time ? \Carbon\Carbon::parse($booking->event_end_time)->format('H:i') : 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Event Purpose</span>
                                <p class="text-base text-gray-900 truncate" title="{{ $booking->event_purpose ?? 'N/A' }}">{{ $booking->event_purpose ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Phone Number</span>
                                <p class="text-base text-gray-900 truncate" title="{{ $booking->phone_no ?? 'N/A' }}">{{ $booking->phone_no ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Address</span>
                                <p class="text-base text-gray-900 truncate" title="{{ $booking->address ?? 'N/A' }}">{{ $booking->address ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Total Price</span>
                                <p class="text-base text-gray-900">₦{{ number_format($booking->total_price, 2) }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Delivery Location</span>
                                <p class="text-base text-gray-900 truncate" title="{{ $booking->delivery_location ?? 'N/A' }}">{{ $booking->delivery_location ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Logistics Fee</span>
                                <p class="text-base text-gray-900">₦{{ number_format($booking->logistics_fee ?? 0, 2) }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Handling Fee</span>
                                <p class="text-base text-gray-900">₦{{ number_format($booking->handling_fee ?? 0, 2) }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Caution Fee</span>
                                <p class="text-base text-gray-900">₦{{ number_format($booking->caution_fee ?? 0, 2) }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-600">Status</span>
                                <p class="text-base text-gray-900 capitalize">{{ $booking->status }}</p>
                            </div>
                            @if ($filter === 'multi')
                                <a href="{{ route('admin.bookings.multi.edit', $booking->id) }}"
                                   class="btn btn-primary w-full flex items-center justify-center"
                                   title="Update multi-booking status and fees">
                                    <i class="fas fa-edit mr-2"></i> Update Status & Fees
                                </a>
                            @else
                                <button class="btn btn-primary w-full flex items-center justify-center"
                                        onclick="openStatusModal('single', {{ $booking->id }}, '{{ $booking->status }}', {{ $booking->logistics_fee ?? 0 }}, {{ $booking->handling_fee ?? 0 }}, {{ $booking->caution_fee ?? 0 }})"
                                        title="Update booking status and fees">
                                    <i class="fas fa-edit mr-2"></i> Update Status & Fees
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">
                    {{ $bookings->appends(request()->query())->links() }}
                </div>
            @else
                <p class="text-gray-600 text-center text-base">No {{ $filter === 'multi' ? 'multi' : 'single' }} bookings found. Try adjusting your filters!</p>
            @endif
        </div>

        <!-- Status Update Modal (Single Bookings Only) -->
        @if ($filter === 'single')
        <div id="statusModal" class="modal" role="dialog" aria-labelledby="statusModalTitle" aria-hidden="true">
            <div class="modal-content max-w-md w-full max-h-[85vh] overflow-y-auto bg-white rounded-xl shadow-2xl p-6">
                <button class="modal-close absolute top-4 right-4 text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full p-2" id="closeStatusModal" aria-label="Close Modal">
                    <i class="fas fa-times text-lg"></i>
                </button>
                <h2 id="statusModalTitle" class="text-2xl font-bold text-gray-800 mb-6 text-center">Update Booking Status & Fees</h2>
                <form id="statusUpdateForm" aria-describedby="statusFormDesc" aria-live="polite" class="space-y-5">
                    @csrf
                    <div id="statusFormDesc" class="sr-only">This form allows you to update the status and fees of a booking.</div>
                    <input type="hidden" id="bookingId" name="booking_id">
                    <div class="form-group">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" required class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                            <option value="" disabled>Select Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="delivery_location" class="block text-sm font-medium text-gray-700 mb-2">Delivery Location</label>
                        <input type="text" id="delivery_location" name="delivery_location" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="Enter delivery location" />
                    </div>
                    <div class="form-group">
                        <label for="logistics_fee" class="block text-sm font-medium text-gray-700 mb-2">Logistics Fee (₦)</label>
                        <input type="number" id="logistics_fee" name="logistics_fee" step="0.01" min="0" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0.00" />
                    </div>
                    <div class="form-group">
                        <label for="handling_fee" class="block text-sm font-medium text-gray-700 mb-2">Handling Fee (₦)</label>
                        <input type="number" id="handling_fee" name="handling_fee" step="0.01" min="0" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0.00" />
                    </div>
                    <div class="form-group">
                        <label for="caution_fee" class="block text-sm font-medium text-gray-700 mb-2">Caution Fee (₦)</label>
                        <input type="number" id="caution_fee" name="caution_fee" step="0.01" min="0" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0.00" />
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="button" class="btn btn-secondary px-6 py-2" id="closeStatusModalBtn">Cancel</button>
                        <button type="submit" class="btn btn-primary px-6 py-2" id="statusSubmit">Update Status & Fees</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </section>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        .container {
            padding: 24px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 16px;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background-color: #2563eb;
            color: white;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }
        .btn-secondary:hover {
            background-color: #d1d5db;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .form-input {
            padding: 10px 14px;
            font-size: 0.875rem;
            background-color: #fff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .form-input::placeholder {
            color: #9ca3af;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeInBackdrop 0.3s ease-out forwards;
        }
        .modal-content {
            position: relative;
            max-width: 28rem;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #d1d5db #f3f4f6;
        }
        .modal-content::-webkit-scrollbar {
            width: 8px;
        }
        .modal-content::-webkit-scrollbar-track {
            background: #f3f4f6;
            border-radius: 4px;
        }
        .modal-content::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }
        .modal-content::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
        .modal-close {
            transition: all 0.2s ease;
        }
        .modal-close:hover {
            background-color: #f3f4f6;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 24px;
        }
        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .pagination a:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
            transform: translateY(-1px);
        }
        .pagination .current {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
            font-weight: 600;
        }
        .pagination .disabled {
            color: #9ca3af;
            cursor: not-allowed;
            background: #f3f4f6;
            border-color: #e5e7eb;
        }
        .btn.loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid #ffffff;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-left: 8px;
        }
        @keyframes fadeInBackdrop {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        @media (max-width: 640px) {
            .container {
                padding: 16px;
            }
            .form-input,
            .btn {
                font-size: 0.85rem;
            }
            .modal-content {
                padding: 16px;
                max-width: 95%;
            }
        }
        @media (max-width: 480px) {
            h1 {
                font-size: 1.875rem;
            }
            .modal-content h2 {
                font-size: 1.5rem;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .modal,
            .btn,
            .modal-content {
                animation: none;
                transition: none;
            }
        }
    </style>

    <script>
        Swal.mixin({
            customClass: {
                popup: 'bg-white rounded-xl shadow-2xl p-6',
                title: 'text-gray-800 font-inter font-bold',
                content: 'text-gray-600',
                confirmButton: 'bg-blue-600 text-white font-inter rounded-lg px-6 py-2',
            },
            buttonsStyling: false,
        });
        @if (session('error'))
            Swal.fire({
                title: 'Oops!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'Got it'
            });
        @endif
        @if (session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'Got it'
            });
        @endif

        @if ($filter === 'single')
        const statusModal = document.getElementById('statusModal');
        const closeStatusModal = document.getElementById('closeStatusModal');
        const closeStatusModalBtn = document.getElementById('closeStatusModalBtn');
        const statusUpdateForm = document.getElementById('statusUpdateForm');
        const statusSubmit = document.getElementById('statusSubmit');

        function openStatusModal(bookingType, bookingId, currentStatus, logisticsFee, handlingFee, cautionFee) {
            const validSingleStatuses = ['pending', 'confirmed', 'cancelled'];
            let sanitizedStatus = validSingleStatuses.includes(currentStatus) ? currentStatus : 'pending';
            statusModal.style.display = 'flex';
            statusModal.setAttribute('aria-hidden', 'false');
            document.getElementById('bookingId').value = bookingId;
            document.getElementById('status').value = sanitizedStatus;
            document.getElementById('delivery_location').value = '';
            document.getElementById('logistics_fee').value = logisticsFee || 0;
            document.getElementById('handling_fee').value = handlingFee || 0;
            document.getElementById('caution_fee').value = cautionFee || 0;
            document.body.style.overflow = 'hidden';
            closeStatusModal.focus();
        }

        function closeModal(modal) {
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = 'auto';
            statusUpdateForm.reset();
        }

        closeStatusModal.addEventListener('click', () => closeModal(statusModal));
        closeStatusModalBtn.addEventListener('click', () => closeModal(statusModal));
        statusModal.addEventListener('click', (e) => {
            if (e.target === statusModal) closeModal(statusModal);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && statusModal.style.display === 'flex') {
                closeModal(statusModal);
            }
        });

        statusUpdateForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const bookingId = document.getElementById('bookingId').value;
            const status = document.getElementById('status').value;
            const deliveryLocation = document.getElementById('delivery_location').value;
            const logisticsFee = document.getElementById('logistics_fee').value;
            const handlingFee = document.getElementById('handling_fee').value;
            const cautionFee = document.getElementById('caution_fee').value;
            const csrfToken = document.querySelector('input[name="_token"]').value;

            if (!status) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Please select a status.',
                    confirmButtonText: 'Got it'
                });
                return;
            }
            const validStatuses = ['pending', 'confirmed', 'cancelled'];
            if (!validStatuses.includes(status)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Invalid status selected.',
                    confirmButtonText: 'Got it'
                });
                return;
            }

            // Validate fee inputs
            if (logisticsFee && (isNaN(logisticsFee) || parseFloat(logisticsFee) < 0)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Please enter a valid logistics fee.',
                    confirmButtonText: 'Got it'
                });
                return;
            }
            if (handlingFee && (isNaN(handlingFee) || parseFloat(handlingFee) < 0)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Please enter a valid handling fee.',
                    confirmButtonText: 'Got it'
                });
                return;
            }
            if (cautionFee && (isNaN(cautionFee) || parseFloat(cautionFee) < 0)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Please enter a valid caution fee.',
                    confirmButtonText: 'Got it'
                });
                return;
            }

            const formData = new FormData();
            formData.append('booking_id', bookingId);
            formData.append('status', status);
            formData.append('delivery_location', deliveryLocation || '');
            formData.append('logistics_fee', logisticsFee ? parseFloat(logisticsFee).toFixed(2) : '0.00');
            formData.append('handling_fee', handlingFee ? parseFloat(handlingFee).toFixed(2) : '0.00');
            formData.append('caution_fee', cautionFee ? parseFloat(cautionFee).toFixed(2) : '0.00');
            formData.append('_token', csrfToken);

            // Log form data and CSRF token for debugging
            const formDataEntries = Object.fromEntries(formData.entries());
            console.log('CSRF Token:', csrfToken);
            console.log('Form Data:', formDataEntries);

            statusSubmit.classList.add('loading');
            statusSubmit.disabled = true;
            statusSubmit.setAttribute('aria-busy', 'true');

            try {
                const response = await axios.post(`/admin/bookings/${bookingId}/status`, formData, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    timeout: 10000 // 10-second timeout
                });

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.data.success || 'Booking status and fees updated successfully!',
                    timer: 1500,
                    showConfirmButton: false
                });
                closeModal(statusModal);
                setTimeout(() => location.reload(), 1500);
            } catch (error) {
                console.error('Update Error:', {
                    status: error.response?.status,
                    statusText: error.response?.statusText,
                    message: error.response?.data?.error || error.message,
                    errors: error.response?.data?.errors || null,
                    headers: error.response?.headers || null,
                    formData: formDataEntries
                });
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: error.response?.data?.error || `Failed to update booking status and fees. Status: ${error.response?.status || 'Unknown'}`,
                    confirmButtonText: 'Got it'
                });
            } finally {
                statusSubmit.classList.remove('loading');
                statusSubmit.disabled = false;
                statusSubmit.setAttribute('aria-busy', 'false');
            }
        });

        statusModal.addEventListener('keydown', (e) => {
            const focusable = statusModal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            const firstFocusable = focusable[0];
            const lastFocusable = focusable[focusable.length - 1];
            if (e.key === 'Tab') {
                if (e.shiftKey && document.activeElement === firstFocusable) {
                    e.preventDefault();
                    lastFocusable.focus();
                } else if (!e.shiftKey && document.activeElement === lastFocusable) {
                    e.preventDefault();
                    firstFocusable.focus();
                }
            }
        });
        @endif
    </script>
@endsection
