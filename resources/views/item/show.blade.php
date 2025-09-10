@extends('layouts.app')

@section('content')
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --text: #1f2937;
            --background: #ffffff;
            --accent: #3b82f6;
            --secondary: #6b7280;
            --whatsapp: #25D366;
            --whatsapp-hover: #1EBE54;
            --view: #10b981;
            --view-hover: #059669;
            --download: #f59e0b;
            --download-hover: #d97706;
            --generate: #8b5cf6;
            --generate-hover: #7c3aed;
            --spacing-xs: 6px;
            --spacing-sm: 8px;
            --spacing-md: 12px;
            --spacing-lg: 16px;
            --spacing-xl: 24px;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Base Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: var(--spacing-sm) var(--spacing-md);
            font-size: clamp(0.75rem, 2.5vw, 0.875rem);
            width: 100%;
            max-width: clamp(100px, 25vw, 140px);
            line-height: 1.5;
            text-decoration: none;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        .btn:focus {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
        /* Specific Button Styles */
        .btn-whatsapp {
            background: var(--whatsapp);
            color: #ffffff;
        }
        .btn-whatsapp:hover {
            background: var(--whatsapp-hover);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
        }
        .btn-back {
            background: linear-gradient(90deg, #e5e7eb, #d1d5db);
            color: var(--text);
        }
        .btn-back:hover {
            background: linear-gradient(90deg, #d1d5db, #9ca3af);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .btn-bank {
            background: var(--accent);
            color: #ffffff;
        }
        .btn-bank:hover {
            background: #2563eb;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        .btn-view {
            background: var(--view);
            color: #ffffff;
        }
        .btn-view:hover {
            background: var(--view-hover);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }
        .btn-download {
            background: var(--download);
            color: #ffffff;
        }
        .btn-download:hover {
            background: var(--download-hover);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }
        .btn-generate {
            background: var(--generate);
            color: #ffffff;
        }
        .btn-generate:hover {
            background: var(--generate-hover);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
        }
        .btn-read-more {
            background: var(--accent);
            color: #ffffff;
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-top: var(--spacing-md);
            width: auto;
            max-width: none;
        }
        .btn-read-more:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        .hero-section {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            padding: var(--spacing-xl) var(--spacing-md);
            text-align: center;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .card {
            background: var(--background);
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            padding: var(--spacing-lg);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-6px);
        }
        .gallery-grid img {
            object-fit: cover;
            width: 100%;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }
        .gallery-grid img:hover {
            transform: scale(1.08);
        }
        .booking-table {
            width: 100%;
            border-collapse: collapse;
        }
        .booking-table th, .booking-table td {
            padding: var(--spacing-md);
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .booking-table th {
            background: #f9fafb;
            font-weight: 600;
            color: var(--text);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .booking-table tr:nth-child(even) {
            background: #f9fafb;
        }
        .booking-table tr:hover {
            background: #f3f4f6;
        }
        .sidebar {
            border-left: 4px solid var(--accent);
            padding-left: var(--spacing-md);
        }
        .quick-actions-mobile {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--background);
            padding: var(--spacing-md);
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
            z-index: 50;
        }
        .quick-actions-mobile .card {
            box-shadow: none;
            padding: 0;
            border-radius: 0;
        }
        .quick-actions-mobile h2 {
            font-size: clamp(1rem, 3.5vw, 1.125rem);
            font-weight: 600;
            color: var(--text);
            margin-bottom: var(--spacing-sm);
            text-align: center;
        }
        .quick-actions-mobile .btn-whatsapp,
        .quick-actions-mobile .btn-back,
        .quick-actions-mobile .btn-bank {
            width: 100%;
            max-width: none;
            font-size: clamp(0.875rem, 3.5vw, 1rem);
            padding: var(--spacing-md) var(--spacing-lg);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeInBackdrop 0.3s ease-out;
        }
        .modal-content {
            background: var(--background);
            border-radius: 12px;
            padding: var(--spacing-lg);
            max-width: 480px;
            width: 90%;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            position: relative;
            animation: scaleIn 0.3s ease-out;
        }
        .modal-close {
            position: absolute;
            top: var(--spacing-sm);
            right: var(--spacing-sm);
            background: none;
            border: none;
            font-size: 20px;
            color: var(--secondary);
            cursor: pointer;
            transition: color 0.2s ease;
        }
        .modal-close:hover {
            color: var(--text);
        }
        .modal-content h2 {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: var(--spacing-md);
        }
        .modal-content p {
            font-size: 1rem;
            color: var(--secondary);
            margin-bottom: var(--spacing-sm);
        }
        .modal-content .btn-copy {
            background: var(--accent);
            color: #ffffff;
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-top: var(--spacing-md);
            width: auto;
            max-width: none;
        }
        .modal-content .btn-copy:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        @keyframes fadeInBackdrop {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: var(--spacing-xs);
            justify-content: flex-start;
        }
        .overview-text {
            max-height: 100px;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .overview-text.expanded {
            max-height: none;
        }
        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .booking-table th, .booking-table td {
                padding: var(--spacing-sm);
            }
            .btn {
                font-size: clamp(0.6875rem, 2.2vw, 0.8125rem);
                max-width: clamp(90px, 20vw, 120px);
                padding: var(--spacing-xs) var(--spacing-sm);
            }
            .button-group {
                gap: var(--spacing-xs);
            }
        }
        @media (max-width: 640px) {
            .hero-section {
                padding: var(--spacing-lg) var(--spacing-sm);
            }
            .card {
                padding: var(--spacing-md);
            }
            .booking-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            .booking-table th, .booking-table td {
                min-width: 100px;
            }
            .booking-table .button-group {
                flex-direction: column;
                gap: var(--spacing-sm);
            }
            .btn {
                font-size: clamp(0.75rem, 3vw, 0.875rem);
                max-width: none;
                width: 100%;
                padding: var(--spacing-sm) var(--spacing-md);
            }
            .sidebar {
                display: none;
            }
            .quick-actions-mobile {
                display: block;
            }
            main {
                padding-bottom: clamp(100px, 25vw, 140px);
            }
            .modal-content {
                padding: var(--spacing-md);
            }
        }
        @media (min-width: 641px) {
            .quick-actions-mobile {
                display: none;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .modal, .modal-content, .fade-in, .btn {
                animation: none;
                transition: none;
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="hero-section fade-in">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">{{ $item->name }}</h1>
        <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-2xl mx-auto font-medium">{{ $item->short_description ?? 'Discover this amazing item and check its availability.' }}</p>
        <div class="space-x-4">
            <a href="{{ $bookings->isEmpty() ? 'https://wa.me/+2347069921621?text=' . urlencode('I’m interested in renting ' . $item->name . '. Can you confirm availability?') : 'https://wa.me/+2347069921621?text=' . urlencode('Inquiry about ' . $item->name . '. Booking Details: Quantity: ' . $bookings->last()->guest_count . ', Total: N' . number_format($bookings->last()->total_price, 2) . ', Image: ' . asset('storage/' . $item->image_path)) }}" target="_blank" class="btn btn-whatsapp">
                <i class="fab fa-whatsapp"></i> Check Renting Availability
            </a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Item Details -->
            <div class="lg:col-span-2 space-y-12">
                <!-- Your Bookings -->
                <section class="card fade-in">
                    <h2 class="text-3xl font-semibold text-gray-900 mb-6">Your Bookings</h2>
                    @if ($bookings->isEmpty())
                        <p class="text-gray-600 font-medium">You have no bookings for this item. Contact us via WhatsApp to make a reservation.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="booking-table">
                                <thead>
                                    <tr>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Quantity</th>
                                        <th>Delivery Location</th>
                                        <th>Logistics Fee</th>
                                        <th>Handling Fee</th>
                                        <th>Caution Fee</th>
                                        <th>Total Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</td>
                                            <td>{{ $booking->guest_count }}</td>
                                            <td>{{ $booking->delivery_location ?? 'N/A' }}</td>
                                            <td>N{{ number_format($booking->logistics_fee ?? 0, 2) }}</td>
                                            <td>N{{ number_format($booking->handling_fee ?? 0, 2) }}</td>
                                            <td>N{{ number_format($booking->caution_fee ?? 0, 2) }}</td>
                                            <td>N{{ number_format($booking->price_per_day * $booking->guest_count * (\Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) + 1), 2) }}</td>
                                            <td>
                                                <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : ($booking->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="button-group">
                                                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-view" aria-label="View details for {{ $booking->name }}">View Rents</a>
                                                    @if ($booking->status === 'pending')
                                                        <a href="https://wa.me/+2347069921621?text={{ urlencode('Inquiry about ' . ($booking->item ? $booking->item->name : $booking->name) . '. Booking Details: Quantity: ' . $booking->guest_count . ', Delivery Location: ' . ($booking->delivery_location ?? 'N/A') . ', Total: N' . number_format($booking->price_per_day * $booking->guest_count * (\Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) + 1), 2)) }}" target="_blank" class="btn btn-whatsapp" aria-label="Check availability via WhatsApp">Check Availability</a>
                                                    @endif
                                                    @if ($booking->status === 'confirmed')
                                                        <button class="btn btn-bank" onclick="openModal()" aria-label="View bank details">View Bank Details</button>
                                                        @if ($booking->invoice_path)
                                                            <a href="{{ route('bookings.download-invoice', $booking->id) }}" class="btn btn-download" aria-label="Download invoice for {{ $booking->name }}">Download Invoice</a>
                                                        @else
                                                            <form action="{{ route('bookings.generate-invoice', $booking->id) }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                <button type="submit" class="btn btn-generate" aria-label="Generate invoice for {{ $booking->name }}">Generate Invoice</button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <!-- Featured Image -->
                @if ($item->image_path)
                    <section class="card fade-in">
                        <h2 class="text-3xl font-semibold text-gray-900 mb-6">Featured Image</h2>
                        <div class="flex justify-center">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="w-full max-w-md h-80 object-contain rounded-lg">
                        </div>
                    </section>
                @endif

                <!-- Overview -->
                <section class="card fade-in">
                    <h2 class="text-3xl font-semibold text-gray-900 mb-6">Overview</h2>
                    <p class="text-gray-600 leading-relaxed font-medium overview-text" id="overview-text">{{ $item->long_description ?? 'No detailed description available.' }}</p>
                    <button class="btn btn-read-more" id="read-more-btn" aria-label="Read more about {{ $item->name }}">Read More</button>
                </section>

                <!-- Details -->
                <section class="card fade-in">
                    <h2 class="text-3xl font-semibold text-gray-900 mb-6">Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Location</p>
                            <p class="text-gray-900 font-medium">{{ $item->location ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Type</p>
                            <p class="text-gray-900 font-medium">{{ $item->item_type ?? 'General' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Category</p>
                            <p class="text-gray-900 font-medium">{{ $item->category ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Price per Day</p>
                            <p class="text-gray-900 font-medium">N{{ number_format($item->price_per_day, 2) }}</p>
                        </div>
                        @if ($item->discount)
                            <div>
                                <p class="text-sm font-semibold text-gray-500 uppercase">Discount</p>
                                <p class="text-gray-900 font-medium">{{ $item->discount }}%</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Rating</p>
                            <p class="text-gray-900 font-medium">{{ $item->rating ? number_format($item->rating, 1) . '/5' : 'Not rated' }}</p>
                        </div>
                    </div>
                </section>

                <!-- Gallery -->
                @if ($item->images->count())
                    <section class="card fade-in">
                        <h2 class="text-3xl font-semibold text-gray-900 mb-6">Gallery</h2>
                        <div class="gallery-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            @foreach ($item->images as $index => $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $item->name }} Image" class="w-full h-{{ $index % 2 ? '64' : '80' }} object-cover rounded-lg">
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <!-- Sidebar (Desktop) -->
            <aside class="lg:col-span-1 sidebar">
                <div class="card sticky top-8 fade-in">
                    <h2 class="text-2xl font-semibold text-gray-900 mb-6">Quick Actions</h2>
                    <div class="space-y-6">
                        <a href="{{ $bookings->isEmpty() ? 'https://wa.me/+2347069921621?text=' . urlencode('I’m interested in renting ' . $item->name . '. Can you confirm availability?') : 'https://wa.me/+2347069921621?text=' . urlencode('Inquiry about ' . $item->name . '. Booking Details: Quantity: ' . $bookings->last()->guest_count . ', Total: N' . number_format($bookings->last()->total_price, 2) . ', Image: ' . asset('storage/' . $item->image_path)) }}" target="_blank" class="btn btn-whatsapp w-full" aria-label="Check Renting Availability via WhatsApp">
                            <i class="fab fa-whatsapp"></i> Check Renting Availability
                        </a>
                        <a href="/247rents/search" class="btn btn-back w-full" aria-label="Back to Items List">
                            <i class="fas fa-arrow-left"></i> Back to Items
                        </a>
                        <button id="openBankModal" class="btn btn-bank w-full" aria-label="View Bank Details">
                            <i class="fas fa-bank"></i> View Bank Details
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Quick Actions (Mobile) -->
        <div class="quick-actions-mobile" role="region" aria-label="Quick Actions">
            <div class="card">
                <h2>Quick Actions</h2>
                <div class="space-y-4">
                    <a href="{{ $bookings->isEmpty() ? 'https://wa.me/+2347069921621?text=' . urlencode('I’m interested in renting ' . $item->name . '. Can you confirm availability?') : 'https://wa.me/+2347069921621?text=' . urlencode('Inquiry about ' . $item->name . '. Booking Details: Quantity: ' . $bookings->last()->guest_count . ', Total: N' . number_format($bookings->last()->total_price, 2) . ', Image: ' . asset('storage/' . $item->image_path)) }}" target="_blank" class="btn btn-whatsapp" aria-label="Check Renting Availability via WhatsApp">
                        <i class="fab fa-whatsapp"></i> Check Renting Availability
                    </a>
                    <a href="/247rents/search" class="btn btn-back" aria-label="Back to Items List">
                        <i class="fas fa-arrow-left"></i> Back to Items
                    </a>
                    <button id="openBankModalMobile" class="btn btn-bank" aria-label="View Bank Details">
                        <i class="fas fa-bank"></i> View Bank Details
                    </button>
                </div>
            </div>
        </div>

        <!-- Bank Details Modal -->
        <div id="bankModal" class="modal" role="dialog" aria-labelledby="bankModalTitle" aria-hidden="true">
            <div class="modal-content">
                <button class="modal-close" id="closeBankModal" aria-label="Close Modal">×</button>
                <h2 id="bankModalTitle" class="text-2xl font-semibold">Bank Details</h2>
                <p><strong>Bank Name:</strong> Union Bank</p>
                <p><strong>Account Name:</strong> 247Rents</p>
                <p><strong>Account Number:</strong> 0234001627</p>
                <button class="btn btn-copy" id="copyBankDetails">
                    <i class="fas fa-copy"></i> Copy Details
                </button>
            </div>
        </div>
    </main>

    <script>
        @if (session('success'))
            Swal.fire({
                title: 'Success!',
                html: `
                    <p class="mb-4">{{ session('success') }}</p>
                    <div class="flex justify-center">
                        <div class="w-6 h-6 border-4 border-blue-500 border-dotted rounded-full animate-spin"></div>
                    </div>
                `,
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        @endif

        // Modal Functionality
        const bankModal = document.getElementById('bankModal');
        const openBankModal = document.getElementById('openBankModal');
        const openBankModalMobile = document.getElementById('openBankModalMobile');
        const closeBankModal = document.getElementById('closeBankModal');
        const copyBankDetails = document.getElementById('copyBankDetails');

        function openModal() {
            bankModal.style.display = 'flex';
            bankModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            document.getElementById('closeBankModal').focus();
        }

        function closeModal() {
            bankModal.style.display = 'none';
            bankModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = 'auto';
        }

        openBankModal.addEventListener('click', openModal);
        openBankModalMobile.addEventListener('click', openModal);
        closeBankModal.addEventListener('click', closeModal);

        bankModal.addEventListener('click', (e) => {
            if (e.target === bankModal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && bankModal.style.display === 'flex') {
                closeModal();
            }
        });

        copyBankDetails.addEventListener('click', () => {
            const bankDetails = `Bank Name: Union Bank\nAccount Name: 247Rents\nAccount Number: 0234001627`;
            navigator.clipboard.writeText(bankDetails).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Bank details copied to clipboard.',
                    timer: 1500,
                    showConfirmButton: false
                });
            }).catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to copy bank details.',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        });

        bankModal.addEventListener('keydown', (e) => {
            const focusable = bankModal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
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

        // Read More Functionality
        const overviewText = document.getElementById('overview-text');
        const readMoreBtn = document.getElementById('read-more-btn');

        if (overviewText.scrollHeight > overviewText.clientHeight) {
            readMoreBtn.style.display = 'inline-flex';
        } else {
            readMoreBtn.style.display = 'none';
        }

        readMoreBtn.addEventListener('click', () => {
            if (overviewText.classList.contains('expanded')) {
                overviewText.classList.remove('expanded');
                readMoreBtn.textContent = 'Read More';
                readMoreBtn.setAttribute('aria-label', 'Read more about {{ $item->name }}');
            } else {
                overviewText.classList.add('expanded');
                readMoreBtn.textContent = 'Read Less';
                readMoreBtn.setAttribute('aria-label', 'Read less about {{ $item->name }}');
            }
        });
    </script>
@endsection