<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - 247Rents</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white/90 backdrop-blur-lg rounded-2xl p-8 shadow-lg animate-slide-in">
        <div class="flex items-center justify-center gap-2 mb-6">
            <i class="fas fa-home text-2xl text-blue-900"></i>
            <h1 class="text-2xl sm:text-3xl font-bold text-blue-900">Admin Login</h1>
        </div>

        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'Try Again',
                    customClass: {
                        popup: 'bg-white/90 backdrop-blur-lg rounded-xl shadow-lg',
                        title: 'font-sans text-blue-900',
                        content: 'text-gray-700',
                        confirmButton: 'bg-gradient-to-r from-blue-600 to-blue-500 text-white font-sans rounded-lg px-6 py-2'
                    },
                    buttonsStyling: false
                });
            </script>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" class="flex flex-col gap-6" aria-labelledby="login-form-title">
            @csrf
            <div class="flex flex-col">
                <label for="email" class="text-sm font-semibold text-blue-900 mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="p-3 rounded-lg border-none bg-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 placeholder-gray-500"
                       placeholder="Enter your email" required aria-describedby="email-error">
                @error('email')
                    <p class="text-red-500 text-xs mt-1" id="email-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-col">
                <label for="password" class="text-sm font-semibold text-blue-900 mb-2">Password</label>
                <input type="password" id="password" name="password"
                       class="p-3 rounded-lg border-none bg-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 placeholder-gray-500"
                       placeholder="Enter your password" required aria-describedby="password-error">
                @error('password')
                    <p class="text-red-500 text-xs mt-1" id="password-error">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold py-3 rounded-lg hover:-translate-y-1 hover:shadow-lg transition-all">
                Login
            </button>
            <p class="text-center text-blue-900 text-sm mt-4">
                Not an admin? <a href="{{ url('/login') }}" class="underline hover:text-blue-600">User Login</a>
            </p>
        </form>
    </div>
</body>
</html>