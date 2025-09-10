@php
    // Ensure $venues is defined
    $venues = $venues ?? collect([]);
@endphp

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: #f8fafc;
    }
    .venues-grid {
        display: grid;
        grid-template-columns: 50px 150px 150px 100px 100px 100px 100px 100px 100px 100px;
        gap: 0.5rem;
        padding: 1rem;
        background-color: #f9fafb;
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    }
    .venue-header {
        background-color: #1e3a8a;
        color: #ffffff;
        font-weight: 600;
        padding: 0.75rem;
        text-align: left;
        font-size: 0.875rem;
        border-radius: 4px;
        position: sticky;
        top: 0;
        z-index: 5;
    }
    .venue-card {
        display: contents; /* Makes child elements direct grid items */
    }
    .venue-field {
        background-color: #ffffff;
        padding: 0.75rem;
        font-size: 0.875rem;
        color: #374151;
        border-bottom: 1px solid #e5e7eb;
        transition: background-color 0.2s;
    }
    .venue-card:nth-child(even) .venue-field {
        background-color: #f3f4f6;
    }
    .venue-card:hover .venue-field {
        background-color: #eff6ff;
    }
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 2.5rem;
        height: 1.25rem;
    }
    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #d1d5db;
        transition: background-color 0.4s;
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
    }
    .slider:before {
        content: "";
        height: 1rem;
        width: 1rem;
        background-color: #ffffff;
        transition: transform 0.4s;
        border-radius: 50%;
        margin: 0 0.125rem;
    }
    input:checked + .slider {
        background-color: #3b82f6;
    }
    input:checked + .slider:before {
        transform: translateX(1.25rem);
    }
    .spinner {
        border: 2px solid #ffffff;
        border-top: 2px solid transparent;
        border-radius: 50%;
        width: 0.75rem;
        height: 0.75rem;
        animation: spin 1s linear infinite;
        margin: auto;
    }
    .action-link {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }
    .action-link:hover {
        color: #2563eb;
        text-decoration: underline;
    }
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 2rem;
        font-size: 1rem;
        color: #6b7280;
        background-color: #f9fafb;
        border-radius: 8px;
        border: 1px dashed #d1d5db;
    }
    .pagination {
        margin-top: 1.5rem;
    }
    .pagination .page-link {
        border-radius: 6px;
        color: #374151;
        transition: background-color 0.2s;
    }
    .pagination .page-link:hover {
        background-color: #f3f4f6;
    }
    .pagination .page-item.active .page-link {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: #ffffff;
        font-weight: 600;
    }
    .pagination .page-item.disabled .page-link {
        color: #9ca3af;
        cursor: not-allowed;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    @media (max-width: 768px) {
        .venues-grid {
            grid-template-columns: 50px 120px 120px 80px 80px 80px 80px 80px 80px 80px;
            gap: 0.25rem;
        }
        .venue-field, .venue-header {
            font-size: 0.75rem;
            padding: 0.5rem;
        }
    }
    @media (max-width: 576px) {
        .venues-grid {
            display: block; /* Stack rows for small screens */
        }
        .venue-card {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2-column layout for fields */
            gap: 0.5rem;
            padding: 0.5rem;
            margin-bottom: 0.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        .venue-field {
            border: none;
        }
        .venue-header {
            display: none; /* Hide headers on mobile */
        }
        .venue-card:nth-child(even) .venue-field {
            background-color: #ffffff;
        }
        .venue-card:hover .venue-field {
            background-color: #ffffff;
        }
    }
</style>

<!-- Venues Grid -->
<div class="venues-grid" id="venues-grid">
    <!-- Header Row -->
    <div class="venue-header">ID</div>
    <div class="venue-header">Name</div>
    <div class="venue-header">Location</div>
    <div class="venue-header">Price/Day</div>
    <div class="venue-header">Type</div>
    <div class="venue-header">Capacity</div>
    <div class="venue-header">Status</div>
    <div class="venue-header">Approved</div>
    <div class="venue-header">Created</div>
    <div class="venue-header">Actions</div>

    <!-- Venue Rows -->
    @forelse ($venues as $venue)
        <div class="venue-card">
            <div class="venue-field">{{ $venue->id }}</div>
            <div class="venue-field">{{ $venue->name }}</div>
            <div class="venue-field">{{ $venue->location }}</div>
            <div class="venue-field">${{ number_format($venue->price_per_day, 2) }}</div>
            <div class="venue-field">{{ $venue->venue_type }}</div>
            <div class="venue-field">{{ $venue->guest_capacity }}</div>
            <div class="venue-field">{{ ucfirst($venue->status) }}</div>
            <div class="venue-field">
                <label class="toggle-switch" title="Toggle approval for {{ $venue->name }}">
                    <input type="checkbox" {{ $venue->approved === 'yes' ? 'checked' : '' }}
                           data-venue-id="{{ $venue->id }}" aria-label="Approve {{ $venue->name }}"
                           onchange="window.toggleVenueStatus({{ $venue->id }}, this)">
                    <span class="slider"><span class="spinner" hidden></span></span>
                </label>
            </div>
            <div class="venue-field">{{ $venue->created_at->format('M d, Y') }}</div>
            <div class="venue-field">
                <a href="{{ route('venues.show', $venue->slug) }}" class="action-link" title="View {{ $venue->name }} details">
                    <i class="fas fa-eye"></i> View
                </a>
            </div>
        </div>
    @empty
        <div class="empty-state">
            No venues found
        </div>
    @endforelse
</div>

<!-- Pagination -->
<nav class="pagination d-flex justify-content-center" aria-label="Venue pagination">
    <ul class="pagination">
        @if ($venues->onFirstPage())
            <li class="page-item disabled" aria-disabled="true">
                <span class="page-link"><i class="fas fa-chevron-left"></i></span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $venues->previousPageUrl() }}" rel="prev" aria-label="Previous">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        @endif
        @foreach ($venues->getUrlRange(1, $venues->lastPage()) as $page => $url)
            <li class="page-item {{ $page == $venues->currentPage() ? 'active' : '' }}" aria-current="{{ $page == $venues->currentPage() ? 'page' : '' }}">
                <a class="page-link" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
            </li>
        @endforeach
        @if ($venues->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $venues->nextPageUrl() }}" rel="next" aria-label="Next">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        @else
            <li class="page-item disabled" aria-disabled="true">
                <span class="page-link"><i class="fas fa-chevron-right"></i></span>
            </li>
        @endif
    </ul>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>