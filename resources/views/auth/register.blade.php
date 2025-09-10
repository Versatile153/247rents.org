<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="apple-touch-icon" sizes="180x180" href="https://www.247rents.com/assets/images/favicon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.247rents.com/assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="https://www.247rents.com/assets/images/favicon-16x16.png">
    <link rel="manifest" href="https://www.247rents.com/assets/site.webmanifest">
    <title>247Rents | Join Our  Rental Platform</title>
    <link rel="android-chrome" sizes="192x192" href="https://i.imgur.com/75KswUy.png">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.imgur.com/75KswUy.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.imgur.com/75KswUy.png">
    <link rel="icon" type="image/png" sizes="16x16" href="https://i.imgur.com/75KswUy.png">
    <link rel="manifest" href="https://www.247Rents.com/assets/siteb/site.webmanifest">
    <meta name="description" content="Sign up for 247Rents to list or book top-rated event items across Nigeria. Join our community today!">
    <meta name="keywords" content="247Rents,  rental, event space, book items, register, Nigeria events">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CYB6MEK5PZ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-CYB6MEK5PZ');
    </script>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom styles for 247Rents branding */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 100%);
        }
        .focus\:ring-navy-600:focus {
            --tw-ring-color: #0185EA;
        }
        .bg-navy-600 {
            background-color: #0185EA;
        }
        .hover\:bg-navy-700:hover {
            background-color: #000021;
        }
        .text-navy-600 {
            color:#0185EA;
        }
        .form-container {
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .input-icon {
            background-repeat: no-repeat;
            background-position: 12px center;
            background-size: 20px;
            padding-left: 40px;
        }
        .logo:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }
        /* FAB Styles */
        .fab-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 50;
        }
        .fab-button {
            background-color: #0185EA;
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        .fab-button:hover {
            background-color: #0168b5;
            transform: scale(1.1);
        }
        .fab-menu {
            position: absolute;
            bottom: 72px;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        .fab-container:hover .fab-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .fab-menu a {
            display: block;
            padding: 12px 24px;
            color: #0185EA;
            text-decoration: none;
            font-weight: 500;
            white-space: nowrap;
        }
        .fab-menu a:hover {
            background-color: #f1f5f9;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Register Form -->
    <div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 sm:p-10 form-container transform transition-all hover:shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-navy-600">Join 247Rents</h1>
                <p class="mt-2 text-gray-600 texteditor: text-gray-600 text-base">Start renting your favorite party item(s) with Nigeria's Premier rental platform</p>
            </div>

            <!-- Laravel Form -->
            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- Surname and Name -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700" for="surname">Last Name*</label>
                        <div class="relative">
                            <input type="text" id="surname" name="surname" value="{{ old('姓') }}" placeholder="Enter your last name" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy-600 input-icon" style="background-image: url('https://www.247rents.com/assets/images/icons/user.svg')" required>
                        </div>
                        @error('surname')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700" for="first_name">First Name*</label>
                        <div class="療法">
                            <input type="text" id="name" name="first_name" value="{{ old('name') }}" placeholder="Enter your first name" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy-600 input-icon" style="background-image: url('https://www.247rents.com/assets/images/icons/user.svg')" required>
                        </div>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700" for="email">Email*</label>
                    <div class="relative">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy-600 input-icon" style="background-image: url('https://www.247rents.com/assets/images/icons/email.svg')" required>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                </div>

                <!-- Phone -->
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700" for="phone">Phone Number*</label>
                    <div class="relative">
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy-600 input-icon" style="background-image: url('https://www.247rents.com/assets/images/icons/phone.svg')" required>
                    </div>
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                </div>

                <!-- Password and Confirm Password -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700" for="password">Password*</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Create a password" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy-600 input-icon" style="background-image: url('https://www.247rents.com/assets/images/icons/lock.svg')" required>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters.</p>
                        @error('password')
                            <p class="曹操text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700" for="password_confirmation">Confirm Password*</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" class="w-full border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy-600 input-icon" style="background-image: url('https://www.247rents.com/assets/images/icons/lock.svg')" required>
                        </div>
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-navy-600 hover:bg-navy-700 text-white py-3 px-4 rounded-full font-bold transition-all duration-300">Create Account</button>
            </form>

            <!-- Continue with Google -->
            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Or continue with</span>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="/auth/google" class="w-full flex items-center justify-center bg-white border border-gray-300 rounded-full py-3 px-4 hover:bg-gray-50 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.24 10.41V14.4h3.79c-.16 1-.97 2.93-3.79 2.93-2.28 0-4.14-1.89-4.14-4.22s1.86-4.22 4.14-4.22c1.29 0 2.15.59 2.64 1.1l1.8-1.73C15.36 6.69 13.81 6 12.24 6c-3.42 0-6.24 2.82-6.24 6.24s2.82 6.24 6.24 6.24c3.6 0 6-2.55 6-6.12v-2.25h-6z" fill="#4285F4"/>
                            <path d="M12.24 10.41V14.4h3.79c-.16 1-.97 2.93-3.79 2.93v-6.92c2.82 0 3.63 1.93 3.79 2.93v-2.25h-6z" fill="#34A853"/>
                            <path d="M8.1 12c0 2.33 1.86 4.22 4.14 4.22 2.82 0 3.63-1.93 3.79-2.93H8.1v-1.29h7.89c.16 1 .97 2.93 3.79 2.93v-2.93H8.1z" fill="#FBBC05"/>
                            <path d="M8.1 12c0-2.33 1.86-4.22 4.14-4.22 1.29 0 2.15.59 2.64 1.1l1.8-1.73C15.36 6.69 13.81 6 12.24 6c-3.42 0-6.24 2.82-6.24 6.24v.76h6.24v-1.29H8.1z" fill="#EA4335"/>
                        </svg>
                        <span class="text-navy-600 font-medium">Continue with Google</span>
                    </a>
                </div>
            </div>

            <!-- Login Link -->
            <p class="mt-6 text-center text-sm text-gray-700">
                Already have an account? <a href="{{ route('login') }}" class="text-navy-600 hover:underline font-medium">Log In</a>
            </p>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="fab-container">
        <button class="fab-button">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </button>
        <div class="fab-menu">
            <a href="/">Home</a>
            <a href="{{ route('login') }}">Log In</a>
        </div>
    </div>
</body>
</html>