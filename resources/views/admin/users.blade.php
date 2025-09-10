<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Management - 247Rents</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Axios and SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #0185EA;
            --accent-dark: #0167C1;
            --success: #2ecc71;
            --danger: #ef4444;
            --warning: #f59e0b;
            --modal-border: #e5e7eb;
            --background: #f8fafc;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--primary);
            min-height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem;
        }
        .card {
            background-color: #ffffff;
            border-radius: 0.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--modal-border);
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .btn {
            border-radius: 0.375rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            line-height: 1.5;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            min-height: 1.5rem;
            touch-action: manipulation;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .btn:focus {
            outline: 2px solid var(--accent);
            outline-offset: 1px;
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .btn-primary {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }
        .btn-primary:hover {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
        }
        .btn-danger {
            background: var(--danger);
            color: #ffffff;
            border-color: var(--danger);
        }
        .btn-danger:hover {
            background: #dc2626;
            border-color: #dc2626;
        }
        .btn-success {
            background: var(--success);
            color: #ffffff;
            border-color: var(--success);
        }
        .btn-success:hover {
            background: #22c55e;
            border-color: #22c55e;
        }
        .btn-warning {
            background: var(--warning);
            color: #ffffff;
            border-color: var(--warning);
        }
        .btn-warning:hover {
            background: #d97706;
            border-color: #d97706;
        }
        .grid-container {
            overflow-x: auto;
            border-radius: 0.5rem;
            background: #ffffff;
        }
        .grid-header, .grid-row {
            display: grid;
            grid-template-columns: minmax(100px, 1fr) minmax(120px, 1.5fr) minmax(100px, 1fr) minmax(70px, 0.8fr) minmax(120px, 1.2fr) minmax(200px, 1.5fr);
            border-bottom: 1px solid var(--modal-border);
        }
        .grid-header {
            background: #f1f5f9;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-bottom: 2px solid var(--accent);
        }
        .grid-header > div, .grid-row > div {
            padding: 0.5rem;
            text-align: left;
            overflow-wrap: break-word;
            word-break: break-word;
            font-size: 0.75rem;
        }
        .grid-row:hover {
            background: #f8fafc;
        }
        .pagination a, .pagination span {
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--primary);
            background: #f1f5f9;
            border: 1px solid var(--modal-border);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .pagination a:hover {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
            transform: translateY(-1px);
        }
        .pagination .current {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
            font-weight: 600;
        }
        .pagination .disabled {
            color: #9ca3af;
            cursor: not-allowed;
            background: #e5e7eb;
            border-color: #e5e7eb;
        }
        .search-input {
            border: 1px solid var(--modal-border);
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
            max-width: 250px;
        }
        .search-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(1, 133, 234, 0.2);
            outline: none;
        }
        .swal2-popup {
            border-radius: 0.5rem !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        }
        .swal2-title {
            font-size: 1.125rem !important;
            font-weight: 600 !important;
            color: var(--accent) !important;
        }
        .swal2-html-container {
            font-size: 0.75rem !important;
            color: var(--primary) !important;
        }
        .swal2-confirm, .swal2-cancel {
            min-width: 70px !important;
            padding: 0.375rem 0.75rem !important;
            border-radius: 0.375rem !important;
            font-family: 'Inter', sans-serif !important;
            font-weight: 500 !important;
            font-size: 0.75rem !important;
            transition: all 0.2s ease !important;
            border: 1px solid transparent !important;
        }
        .swal2-confirm {
            background: var(--accent) !important;
            color: #ffffff !important;
            border-color: var(--accent) !important;
        }
        .swal2-confirm:hover {
            background: var(--accent-dark) !important;
            border-color: var(--accent-dark) !important;
            transform: translateY(-1px);
        }
        .swal2-cancel {
            background: #e5e7eb !important;
            color: var(--primary) !important;
            border-color: #e5e7eb !important;
        }
        .swal2-cancel:hover {
            background: #d1d5db !important;
            border-color: #d1d5db !important;
            transform: translateY(-1px);
        }
        header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--modal-border);
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 20;
            padding: 0.5rem 1rem;
        }
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .nav-menu a {
            color: var(--primary);
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .nav-menu a:hover {
            background: var(--accent);
            color: #ffffff;
        }
        .nav-menu a.active {
            background: var(--accent);
            color: #ffffff;
            font-weight: 600;
        }
        .menu-toggle {
            display: none;
            font-size: 1.25rem;
            color: var(--primary);
            cursor: pointer;
        }
        @media (max-width: 640px) {
            .grid-header {
                display: none;
            }
            .grid-row {
                display: block;
                margin-bottom: 0.75rem;
                border-bottom: 1px solid var(--modal-border);
            }
            .grid-row > div {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.375rem 0.5rem;
                border-bottom: 1px solid var(--modal-border);
            }
            .grid-row > div:before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--primary);
                flex: 0 0 40%;
                font-size: 0.75rem;
            }
            .grid-row > div[data-label="Actions"] {
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.25rem;
            }
            .grid-row > div[data-label="Actions"]:before {
                content: none;
            }
            .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.675rem;
                min-height: 1.5rem;
            }
            .swal2-confirm, .swal2-cancel {
                min-width: 60px !important;
                font-size: 0.675rem !important;
                padding: 0.25rem 0.5rem !important;
            }
            .search-input {
                max-width: 100%;
            }
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: #ffffff;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                padding: 0.5rem;
            }
            .nav-menu.active {
                display: flex;
            }
            .menu-toggle {
                display: block;
            }
        }
        @media (min-width: 641px) {
            .grid-row > div:before {
                content: none;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .card, .btn, .swal2-confirm, .swal2-cancel, .nav-menu a {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-user-cog text-[var(--accent)] text-lg"></i>
                <h1 class="text-base font-bold text-[var(--accent)]">247Rents Admin</h1>
            </div>
            <i class="fas fa-bars menu-toggle" aria-label="Toggle navigation menu"></i>
            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
                <a href="{{ route('admin.users') }}">Users</a>
                <a href="{{ route('admin.feedback') }}">Feedback</a>
                <a href="{{ route('logout') }}">Logout</a>
            </nav>
        </div>
    </header>
    <section class="py-4 px-4 bg-optical-[var(--background)] min-h-screen">
        <div class="container">
            <h1 class="text-lg font-bold text-[var(--accent)] mb-4 text-center">User Management</h1>

            <!-- SweetAlert2 for Session Errors -->
            <script>
                @if (session('error'))
                    Swal.fire({
                        title: 'Error!',
                        text: '{{ session('error') }}',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        customClass: {
                            popup: 'swal2-popup',
                            title: 'swal2-title',
                            htmlContainer: 'swal2-html-container',
                            confirmButton: 'swal2-confirm',
                            cancelButton: 'swal2-cancel'
                        },
                        buttonsStyling: false
                    });
                @endif
            </script>

            <!-- Users Section -->
            <div class="card p-3 mb-4">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-3 gap-3">
                    <h2 class="text-base font-bold text-[var(--accent)]">All Users</h2>
                    <input type="text" id="searchUsers" placeholder="Search by surname, email, or phone" 
                           class="search-input" aria-label="Search users by surname, email, or phone">
                </div>
                <div aria-live="polite" id="userGrid">
                    @if ($users->isNotEmpty())
                        <div class="grid-container">
                            <div class="grid-header">
                                <div>Surname</div>
                                <div>Email</div>
                                <div>Phone</div>
                                <div>Status</div>
                                <div>Created At</div>
                                <div>Actions</div>
                            </div>
                            <div class="grid-body">
                                @foreach ($users as $user)
                                    <div class="grid-row">
                                        <div data-label="Surname">{{ $user->surname ?? $user->name }}</div>
                                        <div data-label="Email">{{ $user->email }}</div>
                                        <div data-label="Phone">
                                            @if($user->phone)
                                                {{ '+234' . ltrim($user->phone, '0') }}
                                            @else
                                                N/A
                                            @endif
                                        </div>
                                        <div data-label="Status">{{ $user->active ? 'Active' : 'Inactive' }}</div>
                                        <div data-label="Created At">{{ \Carbon\Carbon::parse($user->created_at)->format('M j, Y, g:i A') }}</div>
                                        <div data-label="Actions" class="flex flex-col sm:flex-row gap-1 justify-start">
                                            @if($user->phone)
                                                <a href="https://wa.me/{{ preg_replace('/^0/', '+234', $user->phone) }}?text=Hello%20{{ urlencode($user->surname ?? $user->name) }}%2C%20this%20is%20from%20247Rents" 
                                                   target="_blank" class="btn btn-primary" 
                                                   aria-label="Message {{ $user->surname ?? $user->name }} on WhatsApp">
                                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                                </a>
                                            @endif
                                            <button class="btn btn-danger" 
                                                    onclick="confirmDelete({{ $user->id }})" 
                                                    aria-label="Delete user {{ $user->surname ?? $user->name }}"
                                                    @if($user->id === auth()->id()) disabled @endif>
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                            <button class="btn {{ $user->active ? 'btn-warning' : 'btn-success' }}" 
                                                    onclick="toggleStatus({{ $user->id }}, {{ $user->active ? 'false' : 'true' }})" 
                                                    aria-label="{{ $user->active ? 'Deactivate' : 'Activate' }} user {{ $user->surname ?? $user->name }}"
                                                    @if($user->id === auth()->id()) disabled @endif>
                                                <i class="fas {{ $user->active ? 'fa-user-slash' : 'fa-user-check' }}"></i> 
                                                {{ $user->active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pagination mt-3 flex justify-center gap-1 flex-wrap">
                            {{ $users->links() }}
                        </div>
                    @else
                        <p class="text-gray-600 text-sm text-center py-3">No users found.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script>
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof axios === 'undefined' || typeof Swal === 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Required scripts not loaded. Please check your network connection.',
                    customClass: {
                        popup: 'swal2-popup',
                        title: 'swal2-title',
                        htmlContainer: 'swal2-html-container',
                        confirmButton: 'swal2-confirm'
                    },
                    buttonsStyling: false
                });
                return;
            }

            // Menu toggle for mobile
            const menuToggle = document.querySelector('.menu-toggle');
            const navMenu = document.querySelector('.nav-menu');
            menuToggle.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });

            async function confirmDelete(userId) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will permanently delete the user.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel',
                    customClass: {
                        popup: 'swal2-popup',
                        title: 'swal2-title',
                        htmlContainer: 'swal2-html-container',
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        const button = document.querySelector(`button[onclick="confirmDelete(${userId})"]`);
                        button.disabled = true;
                        try {
                            const response = await axios.post('{{ route('admin.users.delete') }}', { id: userId });
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.data.success,
                                timer: 1500,
                                showConfirmButton: false,
                                customClass: {
                                    popup: 'swal2-popup',
                                    title: 'swal2-title',
                                    htmlContainer: 'swal2-html-container'
                                }
                            });
                            setTimeout(() => location.reload(), 1500);
                        } catch (error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: error.response?.data?.error || 'Failed to delete user.',
                                customClass: {
                                    popup: 'swal2-popup',
                                    title: 'swal2-title',
                                    htmlContainer: 'swal2-html-container',
                                    confirmButton: 'swal2-confirm'
                                },
                                buttonsStyling: false
                            });
                        } finally {
                            button.disabled = false;
                        }
                    }
                });
            }

            async function toggleStatus(userId, currentStatus) {
                const action = currentStatus ? 'deactivate' : 'activate';
                Swal.fire({
                    title: `Are you sure?`,
                    text: `This will ${action} the user.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: action.charAt(0).toUpperCase() + action.slice(1),
                    cancelButtonText: 'Cancel',
                    customClass: {
                        popup: 'swal2-popup',
                        title: 'swal2-title',
                        htmlContainer: 'swal2-html-container',
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        const button = document.querySelector(`button[onclick="toggleStatus(${userId}, ${currentStatus})"]`);
                        button.disabled = true;
                        try {
                            const response = await axios.post('{{ route('admin.users.toggle-status') }}', { id: userId });
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.data.success,
                                timer: 1500,
                                showConfirmButton: false,
                                customClass: {
                                    popup: 'swal2-popup',
                                    title: 'swal2-title',
                                    htmlContainer: 'swal2-html-container'
                                }
                            });
                            setTimeout(() => location.reload(), 1500);
                        } catch (error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: error.response?.data?.error || `Failed to ${action} user.`,
                                customClass: {
                                    popup: 'swal2-popup',
                                    title: 'swal2-title',
                                    htmlContainer: 'swal2-html-container',
                                    confirmButton: 'swal2-confirm'
                                },
                                buttonsStyling: false
                            });
                        } finally {
                            button.disabled = false;
                        }
                    }
                });
            }

            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            const searchInput = document.getElementById('searchUsers');
            if (searchInput) {
                searchInput.addEventListener('input', debounce(async function(e) {
                    const query = e.target.value.trim();
                    try {
                        const response = await axios.get('{{ route('admin.users') }}', {
                            params: { search: query },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        document.getElementById('userGrid').innerHTML = response.data;
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to search users.',
                            customClass: {
                                popup: 'swal2-popup',
                                title: 'swal2-title',
                                htmlContainer: 'swal2-html-container',
                                confirmButton: 'swal2-confirm'
                            },
                            buttonsStyling: false
                        });
                    }
                }, 300));
            }

            window.confirmDelete = confirmDelete;
            window.toggleStatus = toggleStatus;
        });
    </script>
</body>
</html>