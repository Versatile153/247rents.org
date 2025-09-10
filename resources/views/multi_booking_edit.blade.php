@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<section class="min-h-screen bg-gray-50 py-8 sm:py-12 lg:py-16 px-4 sm:px-6 lg:px-8">
    <div class="container max-w-md mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 text-center">Update Multi-Booking Status & Fees</h1>
        <form action="{{ route('admin.bookings.multi.update', $booking->id) }}" method="POST" aria-describedby="multiBookingFormDesc" aria-live="polite" class="space-y-5 bg-white shadow-md rounded-lg p-6">
            @csrf
            @method('PUT')
            <div id="multiBookingFormDesc" class="sr-only">This form allows you to update the status and fees of a multi-booking.</div>
            <div class="form-group">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="status" name="status" required class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    <option value="" disabled {{ !$booking->status ? 'selected' : '' }}>Select Status</option>
                    <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $booking->status === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="canceled" {{ $booking->status === 'canceled' ? 'selected' : '' }}>Canceled</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="logistics_fee" class="block text-sm font-medium text-gray-700 mb-2">Logistics Fee (₦)</label>
                <input type="number" id="logistics_fee" name="logistics_fee" step="0.01" min="0" value="{{ $booking->logistics_fee ?? 0 }}" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0.00" />
                @error('logistics_fee')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="handling_fee" class="block text-sm font-medium text-gray-700 mb-2">Handling Fee (₦)</label>
                <input type="number" id="handling_fee" name="handling_fee" step="0.01" min="0" value="{{ $booking->handling_fee ?? 0 }}" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0.00" />
                @error('handling_fee')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="caution_fee" class="block text-sm font-medium text-gray-700 mb-2">Caution Fee (₦)</label>
                <input type="number" id="caution_fee" name="caution_fee" step="0.01" min="0" value="{{ $booking->caution_fee ?? 0 }}" class="form-input w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="0.00" />
                @error('caution_fee')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.bookings', ['filter' => 'multi']) }}" class="btn btn-secondary px-6 py-2">Cancel</a>
                <button type="submit" class="btn btn-primary px-6 py-2">Update Status & Fees</button>
            </div>
        </form>
    </div>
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
    @media (max-width: 640px) {
        .container {
            padding: 16px;
        }
        .form-input,
        .btn {
            font-size: 0.85rem;
        }
    }
    @media (max-width: 480px) {
        h1 {
            font-size: 1.875rem;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .btn {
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
</script>
@endsection