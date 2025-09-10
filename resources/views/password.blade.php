@extends('layouts.app1')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
    :root {
        --emerald: #047857;
        --navy: #1e3a8a;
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
</style>

<main class="container mx-auto px-4 py-8">


    <!-- Change Password Form -->
    <section class="bg-white shadow rounded-lg p-4 sm:p-6 max-w-lg mx-auto zoom-in">
        <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4 text-left">Change Password</h3>
        <p class="text-sm text-gray-600 mb-6 text-left">Update your password to keep your account secure.</p>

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
        @if ($errors->any())
            <div class="bg-red-600 text-white p-4 rounded-lg mb-6 border fade-in">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update-password') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="current_password" class="block mb-2 text-sm font-semibold text-gray-700 text-left">Current Password</label>
                <div class="relative">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('current_password') ? 'border-red-600' : '' }}"
                        required
                        aria-describedby="current_password_error"
                    >
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-emerald-600 text-sm"></i>
                </div>
                @error('current_password')
                    <p id="current_password_error" class="text-red-600 text-xs mt-1 font-medium text-left">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new_password" class="block mb-2 text-sm font-semibold text-gray-700 text-left">New Password</label>
                <div class="relative">
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('new_password') ? 'border-red-600' : '' }}"
                        required
                        aria-describedby="new_password_error"
                    >
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-emerald-600 text-sm"></i>
                </div>
                @error('new_password')
                    <p id="new_password_error" class="text-red-600 text-xs mt-1 font-medium text-left">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new_password_confirmation" class="block mb-2 text-sm font-semibold text-gray-700 text-left">Confirm New Password</label>
                <div class="relative">
                    <input
                        type="password"
                        id="new_password_confirmation"
                        name="new_password_confirmation"
                        class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-600 {{ $errors->has('new_password_confirmation') ? 'border-red-600' : '' }}"
                        required
                        aria-describedby="new_password_confirmation_error"
                    >
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-emerald-600 text-sm"></i>
                </div>
                @error('new_password_confirmation')
                    <p id="new_password_confirmation_error" class="text-red-600 text-xs mt-1 font-medium text-left">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-emerald-700 text-white font-semibold text-sm py-2 px-4 rounded-lg hover:bg-emerald-800 transition-colors"
                aria-label="Update password"
            style="background:#0167B8;">
                Update Password
            </button>
        </form>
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
</script>
@endsection