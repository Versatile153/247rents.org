@extends('layouts.admin')

@section('title', 'User Feedback - 247Rents')

@section('content')
<div class="container mt-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">User Feedback</h2>
        
    </div>

    <!-- Feedback List -->
    <div class="row">
        @forelse ($feedbacks as $feedback)
            <div class="col-12 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-1">{{ $feedback->user->name ?? 'Anonymous' }}</h5>
                                <p class="card-text">{{ $feedback->message }}</p>
                                <small class="text-muted">
                                    Submitted: {{ $feedback->created_at->format('M d, Y h:i A') }} 
                                    ({{ $feedback->created_at->diffForHumans() }})
                                </small>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Reply">
                                    <i class="bi bi-reply"></i>
                                </button>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">No feedback messages available.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($feedbacks->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $feedbacks->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Bootstrap Icons and Tooltip Initialization -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<style>
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .pagination .page-link {
        color: #007bff;
    }
    .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
    }
</style>
@endsection