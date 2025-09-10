
@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: #ffffff !important;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }
    .container {
        max-width: 1200px;
        width: 100%;
        padding: 20px;
        margin: 0 auto;
    }
    .card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 16px;
        margin-top: 4rem;
    }
    h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 24px;
        text-align: center;
    }
    .venue-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    .venue-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 16px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .venue-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 16px rgba(0, 0,0, 0.6);
    }
    .venue-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 8px;
    }
    .venue-info {
        font-size: 14px;
        color: #6b7280;
        margin: 4px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .venue-info i {
        color: #3b82f6;
        width: 16px;
    }
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 20px;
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
        transition: 0.4s;
        border-radius: 20px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 2px;
        bottom: 2px;
        background-color: #ffffff;
        transition: 0.4s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: #3b82f6;
    }
    input:checked + .slider:before {
        transform: translateX(20px);
    }
    .action-link {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
    }
    .action-link:hover {
        text-decoration: underline;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        background-color: #ffffff;
        border: none;
        box-shadow: 0 0 0 1px;
    }
    .alert.success {
        box-shadow: 0 0 0 1px #15803d;
        color: #15803d;
    }
    .alert.error {
        box-shadow: 0 0 0 1px #b91c1c;
        color: #b91c1c;
    }
    .pagination {
        margin-top: 20px;
        text-align: center;
    }
    .edit-button {
        cursor: pointer;
        color: #3b82f6;
        margin-left: 8px;
        font-size: 14px;
    }
    .edit-button:hover {
        color: #2563eb;
    }
    .price-edit, .tags-edit, .rating-edit {
        display: none;
        align-items: center;
        gap: 8px;
    }
    .price-edit input, .tags-edit input, .rating-edit input {
        width: 150px;
        padding: 4px 8px;
        font-size: 14px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
    }
    .save-button {
        cursor: pointer;
        color: #15803d;
        font-size: 14px;
    }
    .save-button:hover {
        color: #166534;
    }
    .action-buttons {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }
    .edit-venue-button, .delete-venue-button {
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .edit-venue-button {
        background-color: #3b82f6;
        color: #ffffff;
    }
    .edit-venue-button:hover {
        background-color: #2563eb;
    }
    .delete-venue-button {
        background-color: #b91c1c;
        color: #ffffff;
    }
    .delete-venue-button:hover {
        background-color: #991b1b;
    }
    @media (max-width: 768px) {
        .container {
            padding: 12px;
        }
        .card {
            padding: 16px;
            margin-top: 2rem;
        }
        h1 {
            font-size: 24px;
        }
        .venue-grid {
            grid-template-columns: 1fr;
        }
        .venue-title {
            font-size: 16px;
        }
        .venue-info {
            font-size: 13px;
        }
        .price-edit input, .tags-edit input, .rating-edit input {
            width: 100px;
        }
        .action-buttons {
            flex-direction: column;
            gap: 8px;
        }
        .edit-venue-button, .delete-venue-button {
            width: 100%;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
    function toggleVenueStatus(venueId, element) {
        const formData = new FormData();
        formData.append('id', venueId);
        formData.append('_token', '{{ csrf_token() }}');

        axios.post('{{ route("admin-venues.toggle") }}', formData)
            .then(response => {
                if (response.data.success) {
                    element.checked = response.data.approved === 'yes';
                    const successDiv = document.createElement('div');
                    successDiv.className = 'alert success';
                    successDiv.textContent = 'Status updated successfully!';
                    document.querySelector('.card').prepend(successDiv);
                    setTimeout(() => successDiv.remove(), 3000);
                } else {
                    console.error('Unexpected response:', response.data);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update status: ' + (response.data.message || 'Invalid response'),
                    });
                    element.checked = !element.checked;
                }
            })
            .catch(error => {
                console.error('Toggle error:', {
                    status: error.response?.status,
                    message: error.response?.data?.message || error.message,
                    errors: error.response?.data?.errors
                });
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update status: ' + (error.response?.data?.message || 'Unknown error'),
                });
                element.checked = !element.checked;
            });
    }

    function editPrice(venueId, element) {
        const priceDisplay = element.closest('.venue-info').querySelector('.price-display');
        const priceEdit = element.closest('.venue-info').querySelector('.price-edit');
        priceDisplay.style.display = 'none';
        priceEdit.style.display = 'flex';
        priceEdit.querySelector('input').focus();
    }

    function savePrice(venueId, element) {
        const priceEdit = element.closest('.price-edit');
        const newPrice = priceEdit.querySelector('input').value;
        const priceDisplay = element.closest('.venue-info').querySelector('.price-display');

        if (isNaN(newPrice) || newPrice <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Input',
                text: 'Please enter a valid price.',
            });
            return;
        }

        const formData = new FormData();
        formData.append('id', venueId);
        formData.append('price_per_day', newPrice);
        formData.append('_token', '{{ csrf_token() }}');

        axios.post('{{ route("admin-venues.update-price") }}', formData)
            .then(response => {
                if (response.data.success) {
                    priceDisplay.textContent = `₦${parseFloat(newPrice).toFixed(2)}/Day`;
                    priceDisplay.style.display = 'flex';
                    priceEdit.style.display = 'none';
                    const successDiv = document.createElement('div');
                    successDiv.className = 'alert success';
                    successDiv.textContent = 'Price updated successfully!';
                    document.querySelector('.card').prepend(successDiv);
                    setTimeout(() => successDiv.remove(), 3000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update price: ' + (response.data.message || 'Invalid response'),
                    });
                }
            })
            .catch(error => {
                console.error('Price update error:', {
                    status: error.response?.status,
                    message: error.response?.data?.message || error.message
                });
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update price: ' + (error.response?.data?.message || 'Unknown error'),
                });
            });
    }

    function editTags(venueId, element) {
        const tagsDisplay = element.closest('.venue-info').querySelector('.tags-display');
        const tagsEdit = element.closest('.venue-info').querySelector('.tags-edit');
        tagsDisplay.style.display = 'none';
        tagsEdit.style.display = 'flex';
        tagsEdit.querySelector('input').focus();
    }

    function saveTags(venueId, element) {
        const tagsEdit = element.closest('.tags-edit');
        const newTags = tagsEdit.querySelector('input').value;
        const tagsDisplay = element.closest('.venue-info').querySelector('.tags-display');

        const tagsArray = newTags.split(',').map(tag => tag.trim()).filter(tag => tag);
        if (tagsArray.length > 10) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Input',
                text: 'Maximum 10 tags allowed.',
            });
            return;
        }

        const formData = new FormData();
        formData.append('id', venueId);
        formData.append('tags', JSON.stringify(tagsArray));
        formData.append('_token', '{{ csrf_token() }}');

        axios.post('{{ route("admin-items.update-tags") }}', formData)
            .then(response => {
                if (response.data.success) {
                    tagsDisplay.textContent = tagsArray.length ? tagsArray.join(', ') : 'None';
                    tagsDisplay.style.display = 'flex';
                    tagsEdit.style.display = 'none';
                    const successDiv = document.createElement('div');
                    successDiv.className = 'alert success';
                    successDiv.textContent = 'Tags updated successfully!';
                    document.querySelector('.card').prepend(successDiv);
                    setTimeout(() => successDiv.remove(), 3000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update tags: ' + (response.data.message || 'Invalid response'),
                    });
                }
            })
            .catch(error => {
                console.error('Tags update error:', {
                    status: error.response?.status,
                    message: error.response?.data?.message || error.message
                });
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update tags: ' + (error.response?.data?.message || 'Unknown error'),
                });
            });
    }

    function editRating(venueId, element) {
        const ratingDisplay = element.closest('.venue-info').querySelector('.rating-display');
        const ratingEdit = element.closest('.venue-info').querySelector('.rating-edit');
        ratingDisplay.style.display = 'none';
        ratingEdit.style.display = 'flex';
        ratingEdit.querySelector('input').focus();
    }

    function saveRating(venueId, element) {
        const ratingEdit = element.closest('.rating-edit');
        const newRating = ratingEdit.querySelector('input').value;
        const ratingDisplay = element.closest('.venue-info').querySelector('.rating-display');

        if (isNaN(newRating) || newRating < 0 || newRating > 5) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Input',
                text: 'Please enter a valid rating between 0 and 5.',
            });
            return;
        }

        const formData = new FormData();
        formData.append('id', venueId);
        formData.append('rating', newRating);
        formData.append('_token', '{{ csrf_token() }}');

        axios.post('{{ route("admin-venues.update-rating") }}', formData)
            .then(response => {
                if (response.data.success) {
                    ratingDisplay.textContent = newRating ? `${parseFloat(newRating).toFixed(1)}/5` : 'N/A';
                    ratingDisplay.style.display = 'flex';
                    ratingEdit.style.display = 'none';
                    const successDiv = document.createElement('div');
                    successDiv.className = 'alert success';
                    successDiv.textContent = 'Rating updated successfully!';
                    document.querySelector('.card').prepend(successDiv);
                    setTimeout(() => successDiv.remove(), 3000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update rating: ' + (response.data.message || 'Invalid response'),
                    });
                }
            })
            .catch(error => {
                console.error('Rating update error:', {
                    status: error.response?.status,
                    message: error.response?.data?.message || error.message
                });
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update rating: ' + (error.response?.data?.message || 'Unknown error'),
                });
            });
    }

    function deleteItem(slug) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('_method', 'DELETE');

                axios.post('{{ route("admin-items.destroy", ":slug") }}'.replace(':slug', slug), formData)
                    .then(response => {
                        if (response.data.success) {
                            const venueCard = document.querySelector(`.venue-card[data-slug="${slug}"]`);
                            if (venueCard) {
                                venueCard.remove();
                            }
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Item deleted successfully!',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to delete item: ' + (response.data.message || 'Invalid response'),
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', {
                            status: error.response?.status,
                            message: error.response?.data?.message || error.message
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete item: ' + (error.response?.data?.message || 'Unknown error'),
                        });
                    });
            }
        });
    }
</script>

<div class="container">
    <div class="card">
        <h1 style="color:#0185EA;">Manage Items</h1>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="venue-grid">
            @foreach ($venues as $venue)
                <div class="venue-card" data-slug="{{ $venue->slug }}">
                    <h2 class="venue-title">{{ $venue->name }}</h2>
                    <div class="venue-info">
                        <i class="fas fa-hashtag"></i>
                        ID: {{ $venue->id }}
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-map-pin"></i>
                        {{ $venue->location }}
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-money-bill-wave"></i>
                        <span class="price-display">₦{{ number_format($venue->price_per_day, 2) }}/Day</span>
                        <i class="fas fa-edit edit-button" onclick="editPrice({{ $venue->id }}, this)"></i>
                        <div class="price-edit">
                            <input type="number" step="0.01" min="0" value="{{ $venue->price_per_day }}">
                            <i class="fas fa-save save-button" onclick="savePrice({{ $venue->id }}, this)"></i>
                        </div>
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-tags"></i>
                        <span class="tags-display">{{ $venue->tags ? implode(', ', $venue->tags) : 'None' }}</span>
                        <i class="fas fa-edit edit-button" onclick="editTags({{ $venue->id }}, this)"></i>
                        <div class="tags-edit">
                            <input type="text" value="{{ $venue->tags ? implode(', ', $venue->tags) : '' }}" placeholder="e.g., outdoor, wedding">
                            <i class="fas fa-save save-button" onclick="saveTags({{ $venue->id }}, this)"></i>
                        </div>
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-star"></i>
                        <span class="rating-display">{{ $venue->rating ? number_format($venue->rating, 1) . '/5' : 'N/A' }}</span>
                        <i class="fas fa-edit edit-button" onclick="editRating({{ $venue->id }}, this)"></i>
                        <div class="rating-edit">
                            <input type="number" step="0.1" min="0" max="5" value="{{ $venue->rating ?? 0 }}">
                            <i class="fas fa-save save-button" onclick="saveRating({{ $venue->id }}, this)"></i>
                        </div>
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-tag"></i>
                        {{ $venue->item_type }}
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-users"></i>
                        Guest Capacity: {{ $venue->guest_capacity ?? 'N/A' }}
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-info-circle"></i>
                        Status: {{ ucfirst($venue->status ?? 'N/A') }}
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-check-circle"></i>
                        Approved:
                        <label class="toggle-switch">
                            <input type="checkbox" {{ $venue->approved === 'yes' ? 'checked' : '' }}
                                   onchange="toggleVenueStatus({{ $venue->id }}, this)">
                            <span class="slider"></span>
                        </label>
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-calendar-alt"></i>
                        Created: {{ $venue->created_at->format('M d, Y') }}
                    </div>
                    <div class="venue-info">
                        <i class="fas fa-eye"></i>
                        <a href="{{ route('venues.show', $venue->slug) }}" class="action-link">View Details</a>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('admin-items.edit', $venue->slug) }}" class="edit-venue-button">Edit Item</a>
                        <button class="delete-venue-button" onclick="deleteItem('{{ $venue->slug }}')">Delete Item</button>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="pagination">
            {{ $venues->links() }}
        </div>
    </div>
</div>
@endsection
