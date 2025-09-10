
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="apple-touch-icon" sizes="180x180" href="https://www.247rents.com/assets/images/favicon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.247rents.com/assets/images/favicon-32x32.png">
<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="https://i.imgur.com/Q0Voznk.jpeg">

<!-- Android Chrome icon -->
<link rel="icon" type="image/png" sizes="192x192" href="https://i.imgur.com/Q0Voznk.jpeg">

<!-- 32x32 is standard -->
<link rel="icon" type="image/png" sizes="32x32" href="https://i.imgur.com/Q0Voznk.jpeg">

<!-- Add higher resolution versions -->
<link rel="icon" type="image/png" sizes="96x96" href="https://i.imgur.com/Q0Voznk.jpeg">
<link rel="icon" type="image/png" sizes="192x192" href="https://i.imgur.com/Q0Voznk.jpeg">
<link rel="icon" type="image/png" sizes="512x512" href="https://i.imgur.com/Q0Voznk.jpeg">

    <link rel="manifest" href="https://www.247rents.com/assets/site.webmanifest">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <title>247Rents - @yield('title', 'Dashboard')</title>
    <meta name="description" content="Manage your bookings, listings, and profile with 247Rents, Nigeria's premier items rental platform.">
    <meta name="keywords" content="247Rents,  event, bookings, listings, dashboard, Nigeria">
      <link rel="android-chrome" sizes="192x192" href="https://i.imgur.com/75KswUy.png">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.imgur.com/75KswUy.png">
   <link rel="apple-touch-icon" sizes="180x180" href="https://i.imgur.com/F5sAnrA.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.imgur.com/F5sAnrA.png">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.imgur.com/F5sAnrA.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.imgur.com/F5sAnrA.png">
    <link rel="manifest" href="https://www.247Rents.com/assets/siteb/site.webmanifest">
    <style>
        :root {
            --navy: #000034;
            --navy-dark: #000021;
            --f5f7fa: #f5f7fa;
            --e4e7eb: #e4e7eb;
            --teal: #4fd1c5;
            --coral: #f56565;
            --whatsapp: #25d366;
            --gray: #333333;
        }
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            overflow-x: hidden;
            background: linear-gradient(135deg, var(--f5f7fa) 0%, var(--e4e7eb) 100%);
        }
        .bg-navy { background-color: var(--navy); }
        .text-navy { color: var(--navy); }
        .hover\:bg-navy-dark:hover { background-color: var(--navy-dark); }
        .navbar {
            height: 4rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        .sidebar {
            width: 16rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            transition: width 0.3s ease, transform 0.3s ease;
            transform: translateX(-100%);
        }
        .sidebar.collapsed {
            width: 4.5rem;
        }
        .sidebar.open {
            transform: translateX(0);
        }
        .sidebar.collapsed .nav-text {
            display: none;
        }
        .sidebar.collapsed .tooltip {
            display: block;
            position: absolute;
            left: 100%;
            margin-left: 8px;
            background: var(--navy);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 50;
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .sidebar.collapsed .nav-link:hover .tooltip {
            opacity: 1;
        }
        .nav-link {
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .nav-link:hover {
            background-color: #e6f0ff;
            transform: scale(1.02);
        }
        .nav-link.active {
            background-color: var(--navy);
            color: white;
        }
        .top-nav-link:hover {
            color: var(--navy);
        }
        .top-nav-link.active {
            color: var(--navy);
            border-bottom: 2px solid var(--navy);
        }
        .main-content {
            transition: margin-left 0.3s ease;
            margin-top: 4rem;
        }
        .dropdown-menu {
            display: none;
            min-width: 12rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            background: white;
            border-radius: 8px;
        }
        .dropdown:hover .dropdown-menu {
            display: block;
        }
        .search-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 50;
        }
        .search-bar:focus + .search-dropdown {
            display: block;
        }
        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .animate-slide-in {
            animation: slideIn 0.5s ease-out forwards;
        }
        @keyframes bounce {
            0% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0); }
        }
        .animate-bounce {
            animation: bounce 0.6s ease-out forwards;
        }
        .contact-buttons {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        .contact-buttons.hidden {
            transform: translateY(100px);
            opacity: 0;
        }
        .contact-button {
            width: 3rem;
            height: 3rem;
            background: rgba(0, 0, 52, 0.8);
            backdrop-filter: blur(8px);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .contact-button:hover {
            background: rgba(0, 0, 33, 1);
            transform: scale(1.15);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        }
        .contact-button i {
            font-size: 1.25rem;
        }
        .contact-tooltip {
            position: absolute;
            right: 100%;
            margin-right: 0.5rem;
            background: var(--navy);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }
        .contact-button:hover .contact-tooltip {
            opacity: 1;
        }
        .toggle-contact {
            width: 3rem;
            height: 3rem;
            background: rgba(0, 0, 52, 0.8);
            backdrop-filter: blur(8px);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, background 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }
        .toggle-contact:hover {
            background: rgba(0, 0, 33, 1);
            transform: scale(1.15);
        }
        .toggle-contact i {
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }
        .toggle-contact.active i {
            transform: rotate(45deg);
        }
        .notification-badge {
            background: var(--coral);
            color: white;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 9999px;
            margin-left: 8px;
        }
        @media (max-width: 640px) {
            .main-content {
                margin-left: 0 !important;
            }
            .navbar .logo, .navbar .top-nav-link:not(.user-icon, .search-icon) {
                display: none;
            }
            .search-bar {
                width: 100%;
            }
            .contact-button, .toggle-contact {
                width: 2.5rem;
                height: 2.5rem;
            }
            .contact-button i, .toggle-contact i {
                font-size: 1rem;
            }
            .contact-tooltip {
                font-size: 0.65rem;
            }
        }
        @media (min-width: 640px) and (max-width: 1024px) {
            .sidebar {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 16rem;
            }
            .main-content.collapsed {
                margin-left: 4.5rem;
            }
            .navbar .top-nav-link span {
                display: none;
            }
        }
        @media (min-width: 1024px) {
            .sidebar {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 16rem;
            }
            .main-content.collapsed {
                margin-left: 4.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
  <header class="navbar fixed top-0 left-0 w-full bg-white/95 backdrop-blur-md shadow-md z-50 h-28">
    <div class="max-w-7xl mx-auto h-full flex items-center justify-between px-4 sm:px-6">
        <div class="flex items-center">
            <button class="text-primary mr-4" id="toggle-sidebar" aria-label="Toggle Sidebar">
                <i class="fas fa-bars text-2xl"></i>
            </button>
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="https://i.imgur.com/g1JGixG.jpeg" alt="247Rent Logo" class="h-24 w-auto">
                <span class="ml-3 text-2xl font-semibold text-text-dark hidden sm:inline">247Rent</span>
            </a>
        </div>

        <nav class="flex items-center gap-4">
            <a href="/my/notifications" class="btn-nav flex items-center text-text-muted hover:text-primary {{ request()->is('notifications*') ? 'active' : '' }}" aria-label="Notifications">
                <i class="fas fa-bell text-xl"></i>
                <span class="ml-2 hidden lg:inline">Notifications</span>
                @if ($unreadNotifications ?? false)
                    <span class="notification-badge">{{ $unreadNotifications }}</span>
                @endif
            </a>

            <!--<a href="#" class="btn-nav flex items-center text-text-muted hover:text-primary {{ request()->is('messages*') ? 'active' : '' }}" aria-label="Messages">-->
            <!--    <i class="fas fa-envelope text-xl"></i>-->
            <!--    <span class="ml-2 hidden lg:inline">Messages</span>-->
            <!--    @if ($unreadMessages ?? false)-->
            <!--        <span class="notification-badge">{{ $unreadMessages }}</span>-->
            <!--    @endif-->
            <!--</a>-->

            <a href="/mybookings" class="btn-nav flex items-center text-text-muted hover:text-primary {{ request()->is('mybookings*') ? 'active' : '' }}" aria-label="Bookings">
                <i class="fas fa-calendar-alt text-xl"></i>
                <span class="ml-2 hidden lg:inline">Rentings</span>
            </a>

            <a href="/247rent/support" class="btn-nav flex items-center text-text-muted hover:text-primary {{ request()->is('support*') ? 'active' : '' }}" aria-label="Support">
                <i class="fas fa-headset text-xl"></i>
                <span class="ml-2 hidden lg:inline">Ticket</span>
            </a>
            @if(Auth::user()->is_admin)
             <a href="{{ route('admin.dashboard') }}" class="btn-nav flex items-center text-text-muted hover:text-primary {{ request()->is('support*') ? 'active' : '' }}" aria-label="Support">
                <i class="fas fa-headset text-xl"></i>
                <span class="ml-2 hidden lg:inline">247Rent Admin</span>
            </a>
 @endif
 
            <div class="relative dropdown">
                <a href="#" class="btn-nav flex items-center text-text-muted hover:text-primary" aria-label="User Menu">
                    <i class="fas fa-user-circle text-2xl"></i>
                    <span class="ml-2 hidden lg:inline">{{ auth()->user()->first_name ?? 'User' }}</span>
                </a>
                <div class="dropdown-menu absolute right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg min-w-48">
                    <a href="/settings" class="block px-4 py-2 text-text-dark hover:bg-primary hover:text-white">Settings</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-text-dark hover:bg-primary hover:text-white">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
</header>


    <!-- Sidebar Navigation -->
    <div class="fixed top-0 left-0 h-full shadow-xl sidebar z-40" id="sidebar">
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="https://i.imgur.com/KkdoMUs.png" alt="247Rents Logo" class="h-10 w-10 object-contain">
                <span class="ml-2 text-xl font-semibold text-navy nav-text">247Rents</span>
            </a>
        </div>
        <nav class="mt-6">
            <a href="/" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in relative" data-active="{{ request()->is('dashboard') ? 'active' : '' }}" title="Dashboard" aria-label="Dashboard">
                <i class="fas fa-home mr-3"></i>
                <span class="nav-text">Home</span>
    
            </a>
             <a href="{{ route('home') }}" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in relative" data-active="{{ request()->is('dashboard') ? 'active' : '' }}" title="Dashboard" aria-label="Dashboard">
                <i class="fas fa-home mr-3"></i>
                <span class="nav-text">Dashboard</span>
    
            </a>
             <a href="/247rents/search" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in animation-delay-200 relative" data-active="{{ request()->is('bookings*') ? 'active' : '' }}" title="Bookings" aria-label="Bookings">
                <i class="fas fa-calendar-alt mr-3"></i>
                <span class="nav-text">Browse Items</span>

            </a>
            <a href="/mybookings" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in animation-delay-200 relative" data-active="{{ request()->is('bookings*') ? 'active' : '' }}" title="Bookings" aria-label="Bookings">
                <i class="fas fa-calendar-alt mr-3"></i>
                <span class="nav-text">Rentings</span>

            </a>
            @if(Auth::user()->is_admin)
            <a href="{{ route('admin.users')}}" style="background:red; color:white;" class="fab-link animate-slide-in {{ request()->is('my-listings*') ? 'active' : '' }}" title="Listings" aria-label="Listings">
                        <i class="fas fa-list"></i>
                        <span>Safe Actions</span>
                    </a>
                     @endif
             @if(Auth::user()->is_admin)
              <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in animation-delay-200 relative" data-active="{{ request()->is('bookings*') ? 'active' : '' }}" title="Bookings" aria-label="Bookings">
                <i class="fas fa-calendar-alt mr-3"></i>
                <span class="nav-text">247Rent Admin</span>

            </a>
             @endif
            
            <a href="/247rent/support" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in animation-delay-1200 relative" data-active="{{ request()->is('support*') ? 'active' : '' }}" title="Support" aria-label="Support">
                <i class="fas fa-headset mr-3"></i>
                <span class="nav-text">Support</span>
                
            </a>
            <a href="/profile/change-password" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in animation-delay-1400 relative" data-active="{{ request()->is('profile*') ? 'active' : '' }}" title="Profile" aria-label="Profile">
                <i class="fas fa-user mr-3"></i>
                <span class="nav-text">Password Update</span>
                
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link flex items-center w-full text-left px-4 py-3 text-gray-700 hover:text-navy transition duration-200 animate-slide-in animation-delay-1600 relative" title="Logout" aria-label="Logout">
                    <i class="fas fa-sign-out-alt mr-3"></i>
        
                    <span class="tooltip">Logout</span>
                </button>
            </form>
        </nav>
    </div>

<!-- WhatsApp Link -->
<a href="https://wa.me/2347069921621?text=Hello%21%20I%27m%20a%20vendor%20and%20I%27d%20love%20to%20speak%20with%20a%20customer%20care%20agent." target="_blank" class="whatsapp-float">
    <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp" />
</a>

<style>
    .whatsapp-float {
        position: fixed;
        top: 70%;
        left: 0;
        transform: translateY(-50%);
        z-index: 1000;
        padding: 8px;
        
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
        text-align: center;
    }

    .whatsapp-float img {
        width: 48px;
        height: 48px;
    }

    .whatsapp-float:hover {
        background-color: #25D366;
    }
</style>
    <!-- Main Content -->
    <div class="main-content min-h-screen" id="main-content">
        <main class="p-6 sm:p-8">
            @yield('content')
        </main>
    </div>

    <!-- Contact Buttons -->
 <!-- Font Awesome CDN (Required for icons) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<!-- Contact Buttons Styles -->
<style>
    .contact-buttons {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }

    .contact-buttons.hidden {
        transform: translateY(100px);
        opacity: 0;
        pointer-events: none;
    }

    .contact-button {
        width: 3rem;
        height: 3rem;
        background: #0163AE;
        backdrop-filter: blur(8px);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .contact-button:hover {
        background: #000021;
        transform: scale(1.15);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    .contact-button i {
        font-size: 1.25rem;
    }

    .contact-tooltip {
        position: absolute;
        right: 100%;
        margin-right: 0.5rem;
        background: #0163AE;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.2s ease;
        pointer-events: none;
        font-family: 'Poppins', sans-serif;
    }

    .contact-button:hover .contact-tooltip {
        opacity: 1;
    }

    .toggle-contact {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        width: 3rem;
        height: 3rem;
        background: rgba(0, 0, 52, 0.8);
        backdrop-filter: blur(8px);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, background 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        z-index: 1001;
    }

    .toggle-contact:hover {
        background: rgba(0, 0, 33, 1);
        transform: scale(1.15);
    }

    .toggle-contact i {
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }

    .toggle-contact.active i {
        transform: rotate(45deg);
    }

    @keyframes bounce {
        0% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
        100% { transform: translateY(0); }
    }

    .animate-bounce {
        animation: bounce 0.6s ease-out forwards;
    }

    /* Optional delay animation */
    .delay-200 { animation-delay: 0.2s; }
    .delay-400 { animation-delay: 0.4s; }
    .delay-600 { animation-delay: 0.6s; }

    @media (max-width: 640px) {
        .contact-button, .toggle-contact {
            width: 2.5rem;
            height: 2.5rem;
        }

        .contact-button i, .toggle-contact i {
            font-size: 1rem;
        }

        .contact-tooltip {
            font-size: 0.65rem;
        }
    }
</style>

<!-- Contact Buttons -->
<div class="contact-buttons hidden" id="contact-buttons">
    <a href="tel:+2347069921621" class="contact-button animate-bounce" role="button" tabindex="0" aria-label="Call 247Rents Support">
        <i class="fas fa-phone-alt"></i>
        <span class="contact-tooltip">Call Support</span>
    </a>
    <a href="mailto:247Rentsbooking@gmail.com" class="contact-button animate-bounce delay-200" role="button" tabindex="0" aria-label="Email 247Rents Support">
        <i class="fas fa-envelope"></i>
        <span class="contact-tooltip">Email Support</span>
    </a>
    <a href="https://wa.me/+2347069921621" class="contact-button animate-bounce delay-400" role="button" tabindex="0" aria-label="WhatsApp 247Rents Support">
        <i class="fab fa-whatsapp"></i>
        <span class="contact-tooltip">WhatsApp Support</span>
    </a>
    <a href="#live-chat" class="contact-button animate-bounce delay-600" role="button" tabindex="0" aria-label="Live Chat with 247Rents">
        <i class="fas fa-comment-dots"></i>
        <span class="contact-tooltip">Live Chat</span>
    </a>
</div>

<!--<div class="toggle-contact animate-bounce" id="toggle-contact" role="button" tabindex="0" aria-label="Toggle Contact Options">-->
<!--    <i class="fas fa-plus"></i>-->
<!--</div>-->

<!-- Contact Buttons Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleContact = document.getElementById('toggle-contact');
        const contactButtons = document.getElementById('contact-buttons');

        if (!toggleContact || !contactButtons) {
            console.error('Contact buttons or toggle not found in DOM');
            return;
        }

        toggleContact.addEventListener('click', () => {
            contactButtons.classList.toggle('hidden');
            toggleContact.classList.toggle('active');
        });

        toggleContact.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleContact.click();
            }
        });

        document.querySelectorAll('.contact-button').forEach(button => {
            button.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    button.click();
                }
            });
        });
    });
</script>


<style>
    :root {
        --navy: #1e3a8a; /* Matches hover:text-navy from provided links */
        --emerald: #047857; /* Matches emerald-700 from form */
    }
    .fab-container {
        position: fixed;
        bottom: 1.5rem;
        left: 1.5rem; /* Changed from right to left */
        z-index: 50;
    }
    .fab-button {
        background:#0185EA;;
        color: white;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    .fab-button:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }
    .fab-menu {
        position: absolute;
        bottom: 4.5rem;
        left: 0; /* Changed from right to left */
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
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
        left: 16px; /* Aligned to left edge */
        width: 0;
        height: 0;
        border-left: 8px solid transparent;
        border-right: 8px solid transparent;
        border-top: 8px solid white;
    }
    .animate-slide-in {
        animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 640px) {
        .fab-container {
            bottom: 1rem;
            left: 1rem; /* Changed from right to left */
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

<div class="fab-container">
    <button class="fab-button" aria-label="Toggle navigation menu" onclick="toggleFabMenu()">
        <i class="fas fa-plus text-xl transition-transform duration-300" id="fab-icon"></i>
    </button>
    <div class="fab-menu" id="fab-menu">

    <a href="/mybookings" class="fab-link animate-slide-in {{ request()->is('bookings*') ? 'active' : '' }}" title="Bookings" aria-label="Bookings">
        <i class="fas fa-calendar-alt"></i>
        <span>Rentings</span>
    </a>

    @if(Auth::user()->is_admin)
        <a href="{{ route('admin.users') }}" style="background:red; color:white;" class="fab-link animate-slide-in {{ request()->is('my-listings*') ? 'active' : '' }}" title="Safe Actions" aria-label="Safe Actions">
            <i class="fas fa-list"></i>
            <span>Safe Actions</span>
        </a>
    @endif

    @if(Auth::user()->is_admin)
        <a href="{{ route('admin.dashboard') }}" class="fab-link animate-slide-in {{ request()->is('admin/dashboard') ? 'active' : '' }}" title="Admin Dashboard" aria-label="Admin Dashboard">
            <i class="fas fa-calendar-alt"></i>
            <span>247Rent Admin</span>
        </a>
    @endif

    <a href="/247rent/support" class="fab-link animate-slide-in {{ request()->is('support*') ? 'active' : '' }}" title="Support" aria-label="Support">
        <i class="fas fa-headset"></i>
        <span>Support</span>
    </a>

    <a href="/profile/change-password" class="fab-link animate-slide-in {{ request()->is('profile*') ? 'active' : '' }}" title="Profile" aria-label="Profile">
        <i class="fas fa-user"></i>
        <span>Password Update</span>
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="fab-link animate-slide-in" title="Logout" aria-label="Logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </form>

</div>

</div>

<script>
function toggleFabMenu() {
    const menu = document.getElementById('fab-menu');
    const icon = document.getElementById('fab-icon');
    menu.classList.toggle('active');
    icon.classList.toggle('fa-plus');
    icon.classList.toggle('fa-times');
}
</script>
    <!-- Footer Section -->
    <footer class="bg-navy text-white py-10 px-6 sm:px-8" style="background:#0167B8;">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="font-semibold text-lg mb-4">247Rents</h3>
                    <p class="text-sm text-white-300">
                        Transfroming event planning in Nigeria by Connecting event planners to large variety of party items through a seamless platform
                    </p>
                    <div class="flex gap-3 mt-4">
                         <a href="https://www.facebook.com/profile.php?id=61576231247481&mibextid=ZbWKwL"
   target="_blank"
   class="text-white hover:text-blue-500 transition-colors duration-200"
   aria-label="Facebook">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103v3.24h-2.418c-1.837 0-2.473.89-2.473 2.67v1.545h4.437l-.713 3.666h-3.724v7.98h-2.435z"/>
    </svg>
</a>

                       
                       <!-- Instagram -->
<a href="https://www.instagram.com/247_rents?igsh=aXpoMXljeHVsNXdy"
   target="_blank"
   class="text-white hover:text-pink-500 transition-colors duration-200"
   aria-label="Instagram">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
    </svg>
</a>

<!-- Twitter / X -->
<a href="https://twitter.com/247rents"
   target="_blank"
   class="text-white hover:text-blue-400 transition-colors duration-200"
   aria-label="Twitter / X">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
    </svg>
</a>

                       
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Learning Center</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/faqs" class="hover:text-gray-300 transition">FAQs</a></li>
                        <li><a href="/blogs" class="hover:text-gray-300 transition">Blogs</a></li>
                        <li><a href="/contact" class="hover:text-gray-300 transition">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Company</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/about" class="hover:text-gray-300 transition">About Us</a></li>
                       
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Stay Updated</h3>
                    <form id="subscribeForm" class="flex flex-col gap-2">
    @csrf
    <input type="email" name="email" placeholder="Enter your email"
        class="px-4 py-2 rounded-full border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-navy"
        aria-label="Newsletter Email" required>
    <button type="submit"
        class="bg-navy hover:bg-navy-dark text-white px-4 py-2 rounded-full text-sm font-medium"
        style="background:#FFC107;color:black;">Subscribe</button>
</form>

                </div>
            </div>
            <div class="pt-6 border-t border-gray-500 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm">
                <div class="text-center sm:text-left">
                    <div>© <span id="current-year"></span> 247Rents. All Rights Reserved.</div>
                    <div>Designed by 12hp Studio.</div>
                </div>
                <div class="flex gap-4">
                    <a href="/privacy" class="hover:text-gray-300 transition">Privacy Policy</a>
                    <a href="/terms" class="hover:text-gray-300 transition">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('subscribeForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const url = "{{ route('subscriber.store') }}";

        axios.post(url, formData)
            .then(response => {
                Swal.fire({
                    icon: 'success',
                    title: 'Subscribed!',
                    text: response.data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                form.reset();
            })
            .catch(error => {
                if (error.response && error.response.status === 422) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: error.response.data.errors.email[0],
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong.',
                    });
                }
            });
    });
</script>

    <script>
        const toggleSidebar = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const navLinks = document.querySelectorAll('.nav-link');
        const topNavLinks = document.querySelectorAll('.top-nav-link');
        const toggleContact = document.getElementById('toggle-contact');
        const contactButtons = document.getElementById('contact-buttons');

        // Load sidebar state from localStorage (desktop/tablet)
        const isDesktop = window.innerWidth >= 640;
        if (isDesktop) {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('collapsed');
            }
        }

        toggleSidebar.addEventListener('click', () => {
            const isMobile = window.innerWidth < 640;
            if (isMobile) {
                sidebar.classList.toggle('open');
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                }
            } else {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        });

        // Toggle contact buttons
        toggleContact.addEventListener('click', () => {
            contactButtons.classList.toggle('hidden');
            toggleContact.classList.toggle('active');
        });
        toggleContact.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleContact.click();
            }
        });
        document.querySelectorAll('.contact-button').forEach(button => {
            button.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    button.click();
                }
            });
        });

        // Highlight active links
        navLinks.forEach(link => {
            if (link.dataset.active === 'active') {
                link.classList.add('active');
            }
        });
        topNavLinks.forEach(link => {
            if (link.dataset.active === 'active') {
                link.classList.add('active');
            }
        });

        // Update year in footer
        document.getElementById('current-year').textContent = new Date().getFullYear();
    </script>
</body>
</html>
