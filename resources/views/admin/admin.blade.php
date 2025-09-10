<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Capital Crests</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --text-primary: #0185EA;
            --primary: #1e40af;
            --accent: #60a5fa;
            --accent-light: #bfdbfe;
            --success: #25D366;
            --modal-bg: rgba(255, 255, 255, 0.3);
            --spacing-sm: 16px;
            --spacing-md: 24px;
            --spacing-lg: 32px;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f3f6ff 0%, #dbeafe 100%);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .wrapper {
            display: flex;
            flex: 1;
        }
        .sidebar {
            width: 250px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(12px);
            padding: var(--spacing-md);
            transition: transform 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: none; /* Hidden by default */
        }
        .sidebar.active {
            display: block; /* Show when active */
        }
        @media (min-width: 768px) {
            .sidebar {
                display: block; /* Always visible on desktop */
            }
        }
        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: var(--spacing-md);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }
        .sidebar-nav a:hover {
            background: var(--accent-light);
            transform: translateX(4px);
        }
        .sidebar-nav a.active {
            background: var(--accent);
            color: #fff;
            font-weight: 600;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(12px);
            padding: var(--spacing-sm) var(--spacing-md);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 900;
        }
        .navbar-menu-btn {
            display: none;
            font-size: 1.5rem;
            color: var(--text-primary);
            background: none;
            border: none;
            cursor: pointer;
        }
        @media (max-width: 767px) {
            .navbar-menu-btn {
                display: block;
            }
        }
        .main-content {
            flex: 1;
            padding: var(--spacing-lg);
            margin-left: 0;
            min-height: calc(100vh - 64px);
            animation: slideIn 0.5s ease-out;
        }
        @media (min-width: 768px) {
            .main-content {
                margin-left: 250px;
            }
        }
        .footer {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(12px);
            padding: var(--spacing-sm);
            text-align: center;
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: auto;
        }
        .footer a {
            color: var(--text-primary);
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .fab-container {
            position: fixed;
            bottom: 32px;
            right: 32px;
            z-index: 1000;
        }
        .fab-button {
            background: linear-gradient(90deg, var(--accent), #3b82f6);
            color: #fff;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .fab-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
        }
        .fab-menu {
            display: none;
            flex-direction: column;
            gap: 12px;
            position: absolute;
            bottom: 76px;
            right: 0;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(12px);
            border-radius: 12px;
            padding: var(--spacing-sm);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }
        .fab-menu.active {
            display: flex;
        }
        .fab-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 8px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .fab-link:hover {
            background: var(--accent-light);
            transform: translateX(-4px);
        }
        .fab-link.active {
            background: var(--accent);
            color: #fff;
            font-weight: 600;
        }
        .fab-link i {
            font-size: 1.2rem;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 767px) {
            .fab-container {
                bottom: 24px;
                right: 24px;
            }
            .fab-button {
                width: 50px;
                height: 50px;
            }
            .fab-menu {
                bottom: 64px;
                padding: 12px;
            }
            .fab-link {
                padding: 10px 16px;
                font-size: 0.9rem;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .fab-button, .fab-link, .main-content, .sidebar {
                animation: none;
                transition: none;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-shield-alt text-2xl"></i>
                <h2 class="text-xl font-semibold text-[var(--text-primary)]">Admin Panel</h2>
            </div>
            <nav class="sidebar-nav mt-6">
                <a href="{{ url('/admin/contact') }}" class="{{ request()->is('admin/contact*') ? 'active' : '' }}">
                    <i class="fas fa-address-book"></i> Contacts
                </a>
                <a href="{{ url('/admin/bookings') }}" class="{{ request()->is('admin/bookings*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
                <a href="{{ url('/emails') }}" class="{{ request()->is('emails*') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i> Mailings
                </a>
                <a href="{{ url('/create') }}" class="{{ request()->is('create*') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> Create Item
                </a>
                <a href="{{ url('/my-listings') }}" class="{{ request()->is('my-listings*') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> Listings
                </a>
                <a href="{{ url('/admin/247rents') }}" class="{{ request()->is('admin/venues*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Admin Actions
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex flex-col flex-1">
            <!-- Navbar -->
            <header class="navbar">
                <button class="navbar-menu-btn" id="menu-btn" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="flex items-center gap-4">
                    <span class="font-medium text-[var(--text-primary)]">
                        Welcome, {{ Auth::user()->first_name ?? 'Admin' }} {{ Auth::user()->surname ?? '' }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-[var(--text-primary)] hover:text-[var(--accent)] font-medium" aria-label="Logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Content -->
            <main class="main-content">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="footer">
                <p>© {{ date('Y') }} 247Rents. All rights reserved.</p>
                <p>
                    <a href="{{ url('/contact') }}">Contact Us</a> |
                    <a href="{{ url('/privacy') }}">Privacy Policy</a> |
                    <a href="{{ url('/terms') }}">Terms of Service</a>
                </p>
            </footer>
        </div>
    </div>

    <!-- FAB Menu -->
    @auth
        @if (Auth::user()->is_admin)
            <div class="fab-container">
                <button class="fab-button" aria-label="Toggle navigation menu" onclick="toggleFabMenu()">
                    <i class="fas fa-plus text-xl transition-transform duration-300" id="fab-icon"></i>
                </button>
                <div class="fab-menu" id="fab-menu">
                    <a href="{{ url('/admin/contact') }}" class="fab-link animate-slide-in {{ request()->is('admin/contact*') ? 'active' : '' }}" title="Contacts" aria-label="Contacts">
                        <i class="fas fa-address-book"></i>
                        <span>Contacts</span>
                    </a>
                    <a href="{{ url('/admin/bookings') }}" class="fab-link animate-slide-in {{ request()->is('admin/bookings*') ? 'active' : '' }}" title="Bookings" aria-label="Bookings">
                        <i class="fas fa-calendar-check"></i>
                        <span>Bookings</span>
                    </a>
                    <a href="{{ url('/emails') }}" class="fab-link animate-slide-in {{ request()->is('emails*') ? 'active' : '' }}" title="Mailings" aria-label="Mailings">
                        <i class="fas fa-envelope"></i>
                        <span>Mailings</span>
                    </a>
                    <a href="{{ url('/create') }}" class="fab-link animate-slide-in {{ request()->is('create*') ? 'active' : '' }}" title="Create Item" aria-label="Create Item">
                        <i class="fas fa-plus-circle"></i>
                        <span>Create Item</span>
                    </a>
                    <a href="{{ url('/my-listings') }}" class="fab-link animate-slide-in {{ request()->is('my-listings*') ? 'active' : '' }}" title="Listings" aria-label="Listings">
                        <i class="fas fa-list"></i>
                        <span>Listings</span>
                    </a>
                    <a href="{{ url('/admin/247rentts') }}" class="fab-link animate-slide-in {{ request()->is('admin/venues*') ? 'active' : '' }}" title="Admin Actions" aria-label="Admin Actions">
                        <i class="fas fa-cog"></i>
                        <span>Admin Actions</span>
                    </a>
                </div>
            </div>
        @endif
    @endauth

    <script>
        // Toggle FAB Menu
        function toggleFabMenu() {
            const menu = document.getElementById('fab-menu');
            const icon = document.getElementById('fab-icon');
            menu.classList.toggle('active');
            icon.classList.toggle('fa-plus');
            icon.classList.toggle('fa-times');
            console.log('FAB menu toggled:', menu.classList.contains('active'));
        }

        // Toggle Sidebar on Mobile
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            console.log('Sidebar toggled:', sidebar.classList.contains('active'));
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 768 && !sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                sidebar.classList.remove('active');
                console.log('Sidebar closed (outside click)');
            }
        });

        // Ensure sidebar is visible on desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('active');
                sidebar.classList.add('active'); // Ensure visibility
                console.log('Sidebar forced visible on desktop');
            } else {
                sidebar.classList.remove('active');
                console.log('Sidebar hidden on mobile');
            }
        });

        // Initial check for sidebar visibility
        if (window.innerWidth >= 768) {
            sidebar.classList.add('active');
            console.log('Sidebar initialized as visible on desktop');
        }

        // SweetAlert2 Customization
        Swal.mixin({
            customClass: {
                popup: 'bg-white bg-opacity-30 backdrop-blur-lg rounded-xl shadow-lg',
                title: 'font-poppins text-[var(--text-primary)]',
                content: 'text-[var(--text-primary)]',
                confirmButton: 'bg-gradient-to-r from-[var(--accent)] to-[#3b82f6] text-white font-poppins rounded-lg px-6 py-2',
            },
            buttonsStyling: false,
        });
    </script>
</body>
</html>