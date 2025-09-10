@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

   <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
    :root {
        --primary: #6b21a8; /* Deep Purple */
        --secondary: #14b8a6; /* Vibrant Teal */
        --accent: #f59e0b; /* Bright Amber */
        --background: #f9fafb; /* Light Gray */
    }
    body {
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
    }
    .fade-slide-in {
        animation: fadeSlideIn 1s ease-out;
    }
    @keyframes fadeSlideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .btn {
        @apply relative overflow-hidden transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-2xl bg-gradient-to-br from-primary to-secondary text-white font-semibold rounded-full px-8 py-3;
    }
    .btn::before {
        content: '';
        @apply absolute inset-0 bg-accent opacity-0 transition-opacity duration-300;
        z-index: -1;
    }
    .btn:hover::before {
        opacity: 0.3;
    }
    .form-input, .form-textarea {
        @apply transition-all duration-300 w-full bg-white border border-gray-300 rounded-xl p-4 text-base shadow-sm hover:border-secondary focus:border-accent focus:ring-4 focus:ring-accent/20 focus:outline-none;
    }
    .form-input.error, .form-textarea.error {
        @apply border-red-400 shadow-md;
    }
    .form-textarea {
        @apply resize-y min-h-[180px];
    }
    .error-message {
        @apply text-red-500 text-sm mt-2 font-medium tracking-wide;
    }
    .success-message {
        @apply bg-teal-50 text-teal-900 p-5 rounded-xl mb-8 border border-teal-200 shadow-md;
    }
    .contact-card {
        @apply relative bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100;
    }
    .contact-card::before {
        content: '';
        @apply absolute inset-0 rounded-xl -z-10 bg-gradient-to-br from-primary/10 to-accent/10;
        margin: -2px;
    }
    .title-decor {
        @apply relative inline-block;
    }
    .title-decor::after {
        content: '';
        @apply absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-accent to-secondary rounded-full;
    }
    .section-bg {
        @apply relative bg-gradient-to-b from-white/80 to-background rounded-3xl shadow-lg p-10;
    }
    .icon-circle {
        @apply flex items-center justify-center w-12 h-12 rounded-full bg-secondary/10 text-secondary;
    }
</style>

<!-- Main Content -->
<main class="container mx-auto px-6 py-16">
    <!-- Header -->
    <section class="text-center mb-16 fade-slide-in">
        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 title-decor">Support Hub</h2>
        <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
            Connect with us for swift and reliable support. Call, email, or submit a request below—we’ve got you covered!
        </p>
    </section>
<!-- Contact Information -->
<section class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 px-4 sm:px-6 lg:px-8 mb-16 max-w-6xl mx-auto">
    <!-- Phone Support -->
    <div class="contact-card fade-slide-in bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-secondary/5 opacity-50 rounded-2xl -z-10"></div>
        <div class="flex items-center space-x-4 sm:space-x-5">
            <div class="icon-circle w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-primary/10 flex items-center justify-center">
                <i class="fas fa-phone-alt text-xl sm:text-2xl text-primary"></i>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-1 sm:mb-2">Phone Support</h3>
                <a href="tel:+2347069921621" class="text-primary hover:text-accent transition-colors duration-200 text-sm sm:text-base font-medium tracking-wide" aria-label="Call support at 0810000000000">
                    +2347069921621
                </a>
            </div>
        </div>
    </div>

    <!-- Email Support -->
    <div class="contact-card fade-slide-in bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-secondary/5 opacity-50 rounded-2xl -z-10"></div>
        <div class="flex items-center space-x-4 sm:space-x-5">
            <div class="icon-circle w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-primary/10 flex items-center justify-center">
                <i class="fas fa-envelope text-xl sm:text-2xl text-primary"></i>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-1 sm:mb-2">Email Support</h3>
                <a href="mailto:247Rentsbooking@gmail.com" class="text-primary hover:text-accent transition-colors duration-200 text-sm sm:text-base font-medium tracking-wide" aria-label="Email support at 247Rentsbooking@gmail.com">
                    247Rentsbooking@gmail.com
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bg-white shadow rounded-lg p-4 sm:p-6 md:p-6 max-w-4xl mx-auto">
    <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">Submit Your Ticket</h3>
    <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6 leading-relaxed">
        Or Message and our support team will respond via your Email
    </p>

    @if (session('success'))
        <div class="bg-emerald-50 text-emerald-900 p-4 rounded-lg mb-6 border border-emerald-200 shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 text-red-900 p-4 rounded-lg mb-6 border border-red-200 shadow-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="supportForm"  class="space-y-4">
        @csrf
        <div>
            <label for="full_name" class="block mb-2 text-sm font-medium text-gray-700">Full Name</label>
            <div class="relative">
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name') }}"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('full_name') ? 'border-red-500' : '' }}"
                    required
                    aria-describedby="full_name_error"
                >
                <i class="fas fa-user absolute right-4 top-1/2 transform -translate-y-1/2 text-emerald-700"></i>
            </div>
            <input type="hidden" name="_token" id="csrf_token" value="{{ csrf_token() }}">
            @error('full_name')
                <p id="full_name_error" class="text-red-600 text-sm mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="venue_id" class="block mb-2 text-sm font-medium text-gray-700">Party Items (Optional)</label>
            <div class="relative">
                <select
                    id="venue_id"
                    name="venue_id"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('venue_id') ? 'border-red-500' : '' }}"
                    aria-describedby="venue_id_error"
                >
                    <option value="">Select a prop item (optional)</option>
                    @foreach (Auth::user()->item as $venue)
                        <option value="{{ $venue->id }}" {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                            {{ $venue->name }}
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-building absolute right-4 top-1/2 transform -translate-y-1/2 text-emerald-700"></i>
            </div>
            @error('venue_id')
                <p id="venue_id_error" class="text-red-600 text-sm mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title" class="block mb-2 text-sm font-medium text-gray-700">Title of Complaint</label>
            <div class="relative">
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('title') ? 'border-red-500' : '' }}"
                    required
                    aria-describedby="title_error"
                >
                <i class="fas fa-heading absolute right-4 top-1/2 transform -translate-y-1/2 text-emerald-700"></i>
            </div>
            @error('title')
                <p id="title_error" class="text-red-600 text-sm mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block mb-2 text-sm font-medium text-gray-700">Description</label>
            <div class="relative">
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('description') ? 'border-red-500' : '' }}"
                    required
                    aria-describedby="description_error"
                >{{ old('description') }}</textarea>
                <i class="fas fa-comment absolute right-4 top-4 text-emerald-700"></i>
            </div>
            @error('description')
                <p id="description_error" class="text-red-600 text-sm mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full bg-emerald-700 text-white font-medium py-2 px-4 rounded-full hover:bg-emerald-800 transition-colors"
            aria-label="Submit support request"
         style="background:#0185EA;color:white;">
            Submit
        </button>
    </form>
</section>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('supportForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let form = e.target;
        let formData = new FormData(form);

        axios.post("{{ route('support.store') }}", formData)
            .then(response => {
                Swal.fire({
                    title: 'Success!',
                    text: response.data.message,
                    icon: 'success',
                    confirmButtonColor: '#0185EA'
                });
                form.reset();
            })
            .catch(error => {
                if (error.response && error.response.status === 422) {
                    let errors = error.response.data.errors;
                    let firstError = Object.values(errors)[0][0];
                    Swal.fire({
                        title: 'Validation Error',
                        text: firstError,
                        icon: 'error',
                        confirmButtonColor: '#0185EA'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#0185EA'
                    });
                }
            });
    });
</script>

<style>
    .zoom-in {
        animation: zoomIn 0.6s ease-out;
    }
    @keyframes zoomIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    @media (max-width: 576px) {
        .text-sm {
            font-size: 0.85rem;
        }
        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }
        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .rounded-full {
            border-radius: 1.5rem;
        }
    }
</style>

<style>
    :root {
        --primary: #1e40af; /* Indigo */
        --secondary: #06b6d4; /* Cyan */
        --accent: #db2777; /* Pink */
    }
    .zoom-in {
        animation: zoomIn 0.6s ease-out;
    }
    @keyframes zoomIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    .form-control-custom {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 10px 40px 10px 14px;
        transition: all 0.3s ease;
        background: #f8fafc;
        font-size: 0.95rem;
    }
    .form-control-custom:hover {
        border-color: var(--secondary);
        background: white;
    }
    .form-control-custom:focus {
        border-color: var(--accent);
        box-shadow: 0 0 8px rgba(219, 39, 119, 0.3);
        outline: none;
        background: white;
    }
    .form-control-custom.error {
        border-color: #dc3545;
        background: #fef2f2;
    }
    .form-textarea {
        resize: vertical;
        min-height: 120px;
        max-height: 300px;
    }
    .input-wrapper {
        position: relative;
    }
    .input-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--secondary);
        font-size: 1rem;
        pointer-events: none;
    }
    .form-textarea + .input-icon {
        top: 20px;
        transform: none;
    }
    .btn-custom {
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
    .btn-custom::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: var(--accent);
        opacity: 0.2;
        transition: left 0.3s ease;
    }
    .btn-custom:hover::before {
        left: 0;
    }
    .success-message {
        background: #e0f7fa;
        color: var(--primary);
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--secondary);
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }
    .alert-danger {
        background: #fef2f2;
        border: 1px solid #dc3545;
        color: #dc3545;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }
    .error-message {
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.4rem;
        font-weight: 500;
    }
    .title-underline {
        position: relative;
        display: inline-block;
    }
    .title-underline::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(to right, var(--accent), var(--secondary));
        border-radius: 2px;
    }
    @media (max-width: 576px) {
        .form-control-custom {
            font-size: 0.9rem;
            padding: 8px 36px 8px 12px;
        }
        .btn-custom {
            font-size: 0.9rem;
            padding: 8px 16px;
        }
        .input-icon {
            font-size: 0.9rem;
        }
    }
    @media (min-width: 768px) {
        .form-control-custom {
            font-size: 1rem;
        }
        .btn-custom {
            font-size: 1rem;
        }
    }
</style>
</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', (e) => {
            const formData = new FormData(form);
            console.log('Submitting support form:', Object.fromEntries(formData));
        });
    }
});
</script>
@endpush
@endsection