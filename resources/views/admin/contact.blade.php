@extends('layouts.app')

@section('content')
    <section class="py-6 sm:py-8 lg:py-12 px-3 sm:px-4 lg:px-6 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-[clamp(1.75rem,5vw,2.5rem)] font-semibold text-gray-900 mb-6 sm:mb-8 text-center">Admin Contact Management</h1>

            <!-- Session Error Message -->
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Subscribers Section -->
            <div class="card p-3 sm:p-4 lg:p-6 mb-4 sm:mb-6">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-3 sm:mb-4">
                    <h2 class="text-[clamp(1.25rem,4vw,1.5rem)] font-semibold text-gray-800 mb-3 sm:mb-0">Subscribers</h2>
                    <button class="btn btn-accent w-full sm:w-auto text-[clamp(0.8rem,2.5vw,0.9rem)]" onclick="openBulkModal('subscribers')" aria-label="Send bulk email to subscribers">
                        <i class="fas fa-envelope mr-1 sm:mr-2"></i> Send Bulk Email
                    </button>
                </div>
                @if ($subscribers->isNotEmpty())
                    <div class="grid-container">
                        <div class="grid-header">
                            <div>Email</div>
                            <div>Subscribed At</div>
                            <div>Actions</div>
                        </div>
                        <div class="grid-body">
                            @foreach ($subscribers as $subscriber)
                                <div class="grid-row">
                                    <div data-label="Email">{{ $subscriber->email }}</div>
                                    <div data-label="Subscribed At">{{ \Carbon\Carbon::parse($subscriber->created_at)->format('M j, Y, g:i A') }}</div>
                                    <div data-label="Actions">
                                        <button class="btn btn-accent w-full sm:w-auto text-[clamp(0.75rem,2vw,0.85rem)]" onclick="openIndividualModal('{{ $subscriber->email }}')" aria-label="Send email to {{ $subscriber->email }}">
                                            <i class="fas fa-envelope mr-1"></i> Email
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="pagination mt-3 sm:mt-4">
                        {{ $subscribers->links() }}
                    </div>
                @else
                    <p class="text-gray-600 text-[clamp(0.85rem,2.5vw,0.95rem)] text-center">No subscribers found.</p>
                @endif
            </div>

            <!-- Support Tickets Section -->
            <div class="card p-3 sm:p-4 lg:p-6 mb-4 sm:mb-6">
                <h2 class="text-[clamp(1.25rem,4vw,1.5rem)] font-semibold text-gray-800 mb-3 sm:mb-4">Support Tickets</h2>
                @if ($supports->isNotEmpty())
                    <div class="grid-container">
                        <div class="grid-header">
                            <div>Name</div>
                            <div>Email</div>
                            <div>Title</div>
                            <div>Description</div>
                            <div>Created At</div>
                            <div>Actions</div>
                        </div>
                        <div class="grid-body">
                            @foreach ($supports as $support)
                                <div class="grid-row">
                                    <div data-label="Name">{{ $support->full_name }}</div>
                                    <div data-label="Email">{{ $support->email }}</div>
                                    <div data-label="Title">{{ $support->title }}</div>
                                    <div data-label="Description">{{ Str::limit($support->description, 25) }}</div>
                                    <div data-label="Created At">{{ \Carbon\Carbon::parse($support->created_at)->format('M j, Y, g:i A') }}</div>
                                    <div data-label="Actions">
                                        <button class="btn btn-accent w-full sm:w-auto text-[clamp(0.75rem,2vw,0.85rem)]" onclick="openIndividualModal('{{ $support->email }}')" aria-label="Send email to {{ $support->email }}">
                                            <i class="fas fa-envelope mr-1"></i> Email
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="pagination mt-3 sm:mt-4">
                        {{ $supports->links() }}
                    </div>
                @else
                    <p class="text-gray-600 text-[clamp(0.85rem,2.5vw,0.95rem)] text-center">No support tickets found.</p>
                @endif
            </div>

            <!-- Contacts Section -->
            <div class="card p-3 sm:p-4 lg:p-6 mb-4 sm:mb-6">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-3 sm:mb-4">
                    <h2 class="text-[clamp(1.25rem,4vw,1.5rem)] font-semibold text-gray-800 mb-3 sm:mb-0">Contacts</h2>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4">
                        <button class="btn btn-accent w-full sm:w-auto text-[clamp(0.8rem,2.5vw,0.9rem)] mt-2 sm:mt-0" onclick="openBulkModal('contacts')" aria-label="Send bulk email to contacts">
                            <i class="fas fa-envelope mr-1 sm:mr-2"></i> Send Bulk Email
                        </button>
                        <form action="{{ route('admin.contact.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete all contacts?');">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-danger w-full sm:w-auto text-[clamp(0.8rem,2.5vw,0.9rem)] mt-2 sm:mt-0" aria-label="Clear all contacts">
                                <i class="fas fa-trash mr-1 sm:mr-2"></i> Clear All Contacts
                            </button>
                        </form>
                    </div>
                </div>
                @fragment('contacts-grid')
                    @if ($contacts->isNotEmpty())
                        <div class="grid-container">
                            <div class="grid-header">
                                <div>Name</div>
                                <div>Email</div>
                                <div>Phone</div>
                                <div>Subject</div>
                                <div>Message</div>
                                <div>Created At</div>
                                <div>Actions</div>
                            </div>
                            <div class="grid-body">
                                @foreach ($contacts as $contact)
                                    <div class="grid-row">
                                        <div data-label="Name">{{ $contact->name }}</div>
                                        <div data-label="Email">{{ $contact->email }}</div>
                                        <div data-label="Phone">{{ $contact->phone }}</div>
                                        <div data-label="Subject">{{ $contact->subject }}</div>
                                        <div data-label="Message">{{ Str::limit($contact->message, 25) }}</div>
                                        <div data-label="Created At">{{ \Carbon\Carbon::parse($contact->created_at)->format('M j, Y, g:i A') }}</div>
                                        <div data-label="Actions">
                                            <button class="btn btn-accent w-full sm:w-auto text-[clamp(0.75rem,2vw,0.85rem)] mb-1 sm:mb-0 sm:mr-2" onclick="openIndividualModal('{{ $contact->email }}')" aria-label="Send email to {{ $contact->email }}">
                                                <i class="fas fa-envelope mr-1"></i> Email
                                            </button>
                                            <form action="{{ route('admin.contact.delete', $contact->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this contact?');" style="display: inline;">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-danger w-full sm:w-auto text-[clamp(0.75rem,2vw,0.85rem)]" aria-label="Delete contact {{ $contact->email }}">
                                                    <i class="fas fa-trash mr-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pagination mt-3 sm:mt-4" id="contacts-pagination">
                            {{ $contacts->links() }}
                        </div>
                    @else
                        <p class="text-gray-600 text-[clamp(0.85rem,2.5vw,0.95rem)] text-center">No contacts found.</p>
                    @endif
                @endfragment
            </div>

            <!-- Individual Email Modal -->
            <div id="individualModal" class="modal" role="dialog" aria-labelledby="individualModalTitle" aria-hidden="true">
                <div class="modal-content">
                    <button class="modal-close" id="closeIndividualModal" aria-label="Close Modal">×</button>
                    <h2 id="individualModalTitle" class="text-[clamp(1.1rem,4vw,1.25rem)] font-semibold">Send Individual Email</h2>
                    <div class="form-container">
                        <form id="individualEmailForm">
                            @csrf
                            <div>
                                <label for="individualEmail" class="text-[clamp(0.8rem,2.5vw,0.9rem)]">Recipient Email</label>
                                <input type="email" id="individualEmail" name="email" readonly class="text-[clamp(0.8rem,2.5vw,0.9rem)]">
                            </div>
                            <div>
                                <label for="individualSubject" class="text-[clamp(0.8rem,2.5vw,0.9rem)]">Subject</label>
                                <input type="text" id="individualSubject" name="subject" required class="text-[clamp(0.8rem,2.5vw,0.9rem)]">
                            </div>
                            <div>
                                <label for="individualMessage" class="text-[clamp(0.8rem,2.5vw,0.9rem)]">Message</label>
                                <textarea id="individualMessage" name="message" required class="text-[clamp(0.8rem,2.5vw,0.9rem)]"></textarea>
                            </div>
                            <button type="submit" class="btn btn-accent text-[clamp(0.8rem,2.5vw,0.9rem)]" id="individualSubmit">Send Email</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bulk Email Modal -->
            <div id="bulkModal" class="modal" role="dialog" aria-labelledby="bulkModalTitle" aria-hidden="true">
                <div class="modal-content">
                    <button class="modal-close" id="closeBulkModal" aria-label="Close Modal">×</button>
                    <h2 id="bulkModalTitle" class="text-[clamp(1.1rem,4vw,1.25rem)] font-semibold">Send Bulk Email</h2>
                    <div class="form-container">
                        <form id="bulkEmailForm">
                            @csrf
                            <div>
                                <label for="bulkType" class="text-[clamp(0.8rem,2.5vw,0.9rem)]">Recipient Group</label>
                                <select id="bulkType" name="type" required class="text-[clamp(0.8rem,2.5vw,0.9rem)]">
                                    <option value="subscribers">Subscribers</option>
                                    <option value="contacts">Contacts</option>
                                </select>
                            </div>
                            <div>
                                <label for="bulkSubject" class="text-[clamp(0.8rem,2.5vw,0.9rem)]">Subject</label>
                                <input type="text" id="bulkSubject" name="subject" required class="text-[clamp(0.8rem,2.5vw,0.9rem)]">
                            </div>
                            <div>
                                <label for="bulkMessage" class="text-[clamp(0.8rem,2.5vw,0.9rem)]">Message</label>
                                <textarea id="bulkMessage" name="message" required class="text-[clamp(0.8rem,2.5vw,0.9rem)]"></textarea>
                            </div>
                            <button type="submit" class="btn btn-accent text-[clamp(0.8rem,2.5vw,0.9rem)]" id="bulkSubmit">Send Bulk Email</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #e67e22;
            --accent: #0185EA;
            --danger: #dc2626;
            --success: #2ecc71;
            --modal-bg: #f9fafb;
            --modal-text: #1a202c;
            --modal-secondary: #6b7280;
            --modal-border: #e5e7eb;
            --modal-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            --modal-backdrop: rgba(0, 0, 0, 0.7);
            --spacing-sm: 6px;
            --spacing-md: 8px;
            --spacing-lg: 12px;
        }
        @media (min-width: 640px) {
            :root {
                --spacing-sm: 8px;
                --spacing-md: 12px;
                --spacing-lg: 16px;
            }
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
            border-left: 2px solid var(--accent);
        }
        .card:hover {
            transform: scale(1.01);
        }
        .btn {
            border-radius: 5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            line-height: 1.2;
            min-height: 40px;
            min-width: 40px;
            padding: clamp(6px, 1.5vw, 8px) clamp(10px, 2.5vw, 12px);
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-accent {
            background: var(--accent);
            color: #ffffff;
        }
        .btn-accent:hover {
            background: #0167C1;
        }
        .btn-danger {
            background: var(--danger);
            color: #ffffff;
        }
        .btn-danger:hover {
            background: #b91c1c;
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .grid-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            min-width: 100%;
        }
        .grid-header, .grid-row {
            display: grid;
            border-bottom: 1px solid #e5e7eb;
        }
        .grid-header {
            background: #f9fafb;
            font-weight: 600;
            color: var(--primary);
        }
        .grid-header > div, .grid-row > div {
            padding: var(--spacing-md);
            text-align: left;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .grid-row:hover {
            background: #f3f4f6;
        }
        /* Subscribers Grid */
        .grid-container:nth-child(2) .grid-header,
        .grid-container:nth-child(2) .grid-row {
            grid-template-columns: minmax(150px, 2fr) minmax(150px, 2fr) minmax(80px, 1fr);
        }
        /* Support Tickets Grid */
        .grid-container:nth-child(4) .grid-header,
        .grid-container:nth-child(4) .grid-row {
            grid-template-columns: minmax(100px, 1fr) minmax(120px, 1fr) minmax(100px, 1fr) minmax(150px, 1.5fr) minmax(120px, 1fr) minmax(80px, 0.5fr);
        }
        /* Contacts Grid */
        .grid-container:nth-child(8) .grid-header,
        .grid-container:nth-child(8) .grid-row {
            grid-template-columns: minmax(100px, 1fr) minmax(120px, 1fr) minmax(100px, 1fr) minmax(100px, 1fr) minmax(150px, 1.5fr) minmax(120px, 1fr) minmax(160px, 0.5fr);
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--modal-backdrop);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: var(--modal-bg);
            border-radius: 8px;
            padding: var(--spacing-md);
            max-width: 95vw;
            max-height: 85vh;
            width: 100%;
            border: 1px solid var(--modal-border);
            box-shadow: var(--modal-shadow);
            position: relative;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }
        .modal-close {
            position: absolute;
            top: 4px;
            right: 4px;
            background: transparent;
            border: none;
            font-size: 14px;
            color: var(--modal-secondary);
            cursor: pointer;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.2s ease;
        }
        .modal-close:hover,
        .modal-close:focus {
            background: var(--modal-border);
            color: var(--modal-text);
            outline: none;
        }
        .modal-content h2 {
            font-weight: 700;
            color: var(--modal-text);
            text-align: center;
            margin-bottom: var(--spacing-md);
        }
        .form-container {
            display: flex;
            justify-content: center;
            flex-grow: 1;
        }
        .modal-content form {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-md);
            max-width: 400px;
            width: 100%;
        }
        .modal-content label {
            font-weight: 600;
            color: var(--modal-text);
            text-align: center;
        }
        .modal-content input,
        .modal-content textarea,
        .modal-content select {
            padding: clamp(6px, 1.5vw, 8px);
            border: 1px solid var(--modal-border);
            border-radius: 5px;
            color: var(--modal-text);
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }
        .modal-content textarea {
            resize: vertical;
            min-height: 70px;
            text-align: left;
        }
        .modal-content .btn {
            justify-content: center;
            position: relative;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }
        .pagination a,
        .pagination span {
            padding: clamp(5px, 1.5vw, 6px) clamp(8px, 2vw, 10px);
            border-radius: 5px;
            font-size: clamp(0.75rem, 2vw, 0.85rem);
            font-weight: 500;
            color: var(--primary);
            background: #f9fafb;
            border: 1px solid var(--modal-border);
            text-decoration: none;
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
        @media (max-width: 640px) {
            .card {
                padding: var(--spacing-md);
                border-left-width: 1px;
            }
            .grid-container {
                margin: calc(-1 * var(--spacing-md));
                padding: var(--spacing-md);
            }
            .grid-header {
                display: none;
            }
            .grid-row {
                display: block;
                margin-bottom: var(--spacing-md);
                border-bottom: 2px solid #e5e7eb;
            }
            .grid-row > div {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: clamp(6px, 1.5vw, 8px);
                border-bottom: 1px solid #e5e7eb;
            }
            .grid-row > div:before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--primary);
                flex: 0 0 35%;
                margin-right: 6px;
            }
            .grid-row > div[data-label="Actions"] {
                justify-content: center;
            }
            .grid-row > div[data-label="Actions"]:before {
                content: none;
            }
            .modal-content form {
                max-width: 100%;
            }
        }
        @media (min-width: 641px) {
            .grid-row > div:before {
                content: none;
            }
        }
        @media (max-width: 480px) {
            .btn {
                min-height: 36px;
                padding: clamp(5px, 1.2vw, 6px) clamp(8px, 2vw, 10px);
                font-size: clamp(0.7rem, 2vw, 0.8rem);
            }
            .modal-content {
                padding: var(--spacing-sm);
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .modal-content,
            .card,
            .btn {
                transition: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const individualModal = document.getElementById('individualModal');
            const bulkModal = document.getElementById('bulkModal');
            const closeIndividualModal = document.getElementById('closeIndividualModal');
            const closeBulkModal = document.getElementById('closeBulkModal');
            const individualEmailForm = document.getElementById('individualEmailForm');
            const bulkEmailForm = document.getElementById('bulkEmailForm');

            function openIndividualModal(email) {
                if (!individualModal) {
                    console.error('Individual modal not found');
                    return;
                }
                individualModal.style.display = 'flex';
                individualModal.setAttribute('aria-hidden', 'false');
                document.getElementById('individualEmail').value = email;
                document.body.style.overflow = 'hidden';
                closeIndividualModal.focus();
            }

            function openBulkModal(type) {
                if (!bulkModal) {
                    console.error('Bulk modal not found');
                    return;
                }
                bulkModal.style.display = 'flex';
                bulkModal.setAttribute('aria-hidden', 'false');
                document.getElementById('bulkType').value = type;
                document.body.style.overflow = 'hidden';
                closeBulkModal.focus();
            }

            function closeModal(modal) {
                if (!modal) return;
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = 'auto';
                if (modal === individualModal) individualEmailForm.reset();
                if (modal === bulkModal) bulkEmailForm.reset();
            }

            if (closeIndividualModal) {
                closeIndividualModal.addEventListener('click', () => closeModal(individualModal));
            }
            if (closeBulkModal) {
                closeBulkModal.addEventListener('click', () => closeModal(bulkModal));
            }

            if (individualModal) {
                individualModal.addEventListener('click', (e) => {
                    if (e.target === individualModal) closeModal(individualModal);
                });
            }
            if (bulkModal) {
                bulkModal.addEventListener('click', (e) => {
                    if (e.target === bulkModal) closeModal(bulkModal);
                });
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (individualModal?.style.display === 'flex') closeModal(individualModal);
                    if (bulkModal?.style.display === 'flex') closeModal(bulkModal);
                }
            });

            async function handleFormSubmit(form, url, submitButton) {
                if (!form || !url || !submitButton) {
                    console.error('Form, URL, or submit button missing');
                    alert('Form configuration error.');
                    return;
                }

                submitButton.disabled = true;
                try {
                    const response = await axios.post(url, new FormData(form), {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value
                        }
                    });
                    alert(response.data.success);
                    closeModal(form.closest('.modal'));
                } catch (error) {
                    console.error('Form submission error:', error);
                    alert(error.response?.data?.error || 'Failed to send email.');
                } finally {
                    submitButton.disabled = false;
                }
            }

            if (individualEmailForm) {
                individualEmailForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    handleFormSubmit(individualEmailForm, '{{ route('admin.email.individual') }}', document.getElementById('individualSubmit'));
                });
            }

            if (bulkEmailForm) {
                bulkEmailForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    handleFormSubmit(bulkEmailForm, '{{ route('admin.email.bulk') }}', document.getElementById('bulkSubmit'));
                });
            }

            [individualModal, bulkModal].forEach(modal => {
                if (modal) {
                    modal.addEventListener('keydown', (e) => {
                        const focusable = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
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
                }
            });

            window.openIndividualModal = openIndividualModal;
            window.openBulkModal = openBulkModal;
        });
    </script>
@endsection