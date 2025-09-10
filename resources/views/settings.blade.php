@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-gradient-to-br from-blue-50 to-green-50 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">

    <!-- SVG Backgrounds -->
    <svg class="absolute top-0 left-0 transform -translate-x-1/2 -translate-y-1/2 opacity-20 w-96 h-96 text-blue-300" fill="none" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
        <circle cx="200" cy="200" r="200" fill="currentColor" />
    </svg>
    <svg class="absolute bottom-0 right-0 transform translate-x-1/2 translate-y-1/2 opacity-10 w-96 h-96 text-green-300" fill="none" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
        <rect width="400" height="400" fill="currentColor" />
    </svg>

    <!-- Form Container -->
    <div class="max-w-2xl mx-auto relative bg-white shadow-2xl rounded-2xl p-8 md:p-12 border border-gray-200 overflow-hidden">

        <!-- Watermark -->
        <div class="absolute inset-0 opacity-5 bg-cover bg-center" style="background-image: url('https://i.imgur.com/g1JGixG.jpeg');"></div>

        <h2 class="text-4xl font-extrabold text-blue-700 mb-6 text-center">Account Settings</h2>

        <!-- Success Message -->
        @if(session('success'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: {!! json_encode(session('success')) !!},
                    timer: 3000,
                    showConfirmButton: false
                });
            </script>
        @endif

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6 relative z-10">
            @csrf

            <!-- First Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                    class="w-full mt-1 px-4 py-2 border rounded focus:ring focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Surname -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Surname</label>
                <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" required
                    class="w-full mt-1 px-4 py-2 border rounded focus:ring focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full mt-1 px-4 py-2 border rounded focus:ring focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                    class="w-full mt-1 px-4 py-2 border rounded focus:ring focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- New Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700">New Password <small>(optional)</small></label>
                <div class="relative">
                    <input type="password" id="password" name="password"
                        class="w-full mt-1 px-4 py-2 border rounded focus:ring focus:ring-blue-500 focus:outline-none pr-10">
                    <button type="button" onclick="togglePassword('password', 'toggleIcon1')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 focus:outline-none">
                        <svg id="toggleIcon1" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="w-full mt-1 px-4 py-2 border rounded focus:ring focus:ring-blue-500 focus:outline-none pr-10">
                    <button type="button" onclick="togglePassword('password_confirmation', 'toggleIcon2')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 focus:outline-none">
                        <svg id="toggleIcon2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition-colors" style="background:#0185EA;">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(fieldId, iconId) {
        const passwordInput = document.getElementById(fieldId);
        const icon = document.getElementById(iconId);
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.add('text-blue-500');
        } else {
            passwordInput.type = "password";
            icon.classList.remove('text-blue-500');
        }
    }
</script>
@endsection
