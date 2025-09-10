
@extends('layouts.app1')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #0167B8;
    }
    .container {
        max-width: 800px;
        margin: 40px auto;
        padding: 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    h1 {
        color: #014A87;
        text-align: center;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        color: #0167B8;
        font-weight: 500;
        display: block;
        margin-bottom: 5px;
    }
    input, select, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 16px;
    }
    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .checkbox-group label {
        color: #333;
        font-weight: normal;
    }
    .btn-submit {
        background-color: #013660;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .btn-submit:hover {
        background-color: #012a4b;
    }
    .error {
        color: #dc2626;
        font-size: 14px;
        margin-top: 5px;
    }
    .gallery-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }
    .gallery-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
    }
    .gallery-item {
        position: relative;
    }
    .delete-checkbox {
        position: absolute;
        top: 5px;
        right: 5px;
    }
    @media (max-width: 640px) {
        .container {
            margin: 20px;
            padding: 15px;
        }
        h1 {
            font-size: 24px;
        }
    }
</style>

<div class="container">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <h1>Edit Venue</h1>
   <form method="POST" action="{{ route('venues.update', $venue->slug) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

        <!-- Name -->
        <div class="form-group">
            <label for="name">Venue Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $venue->name) }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Primary Image -->
        <div class="form-group">
            <label for="image">Primary Image (Optional)</label>
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/gif">
            @if ($venue->image)
                <img src="{{ asset($venue->image) }}" alt="Current Image" class="gallery-image mt-2">
            @endif
            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Location -->
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" id="location" value="{{ old('location', $venue->location) }}" required>
            @error('location')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Price Per Day -->
        <div class="form-group">
            <label for="price_per_day">Price Per Day (₦)</label>
            <input type="number" name="price_per_day" id="price_per_day" value="{{ old('price_per_day', $venue->price_per_day) }}" min="0" required>
            @error('price_per_day')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Venue Type -->
        <div class="form-group">
            <label for="venue_type">Venue Type</label>
            <select name="venue_type" id="venue_type" required>
                <option value="">Select Venue Type</option>
                @foreach (['Auditorium', 'Apartment', 'Banquet hall', 'Bar', 'Beach', 'Cafe', 'Cinema', 'Club House', 'Conference Room', 'Coworking Space', 'Dining Area', 'Event Center', 'Film house', 'Gallery', 'Garden', 'Halal', 'Lounge', 'Meeting Room', 'Park', 'Recording Studio', 'Restaurant', 'Rooftop', 'Sport Center', 'Stadium', 'Studio', 'Theatre'] as $type)
                    <option value="{{ $type }}" {{ old('venue_type', $venue->venue_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('venue_type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Guest Capacity -->
        <div class="form-group">
            <label for="guest_capacity">Guest Capacity</label>
            <select name="guest_capacity" id="guest_capacity" required>
                <option value="">Select Capacity</option>
                @foreach (['1-50', '50-100', '100-200', '200-500', '500-1000', '1000+'] as $capacity)
                    <option value="{{ $capacity }}" {{ old('guest_capacity', $venue->guest_capacity) == $capacity ? 'selected' : '' }}>{{ $capacity }} Guests</option>
                @endforeach
            </select>
            @error('guest_capacity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Discount -->
        <div class="form-group">
            <label for="discount">Discount (%)</label>
            <input type="number" name="discount" id="discount" value="{{ old('discount', $venue->discount) }}" min="0" max="100">
            @error('discount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Amenities -->
        <div class="form-group">
            <label>Amenities</label>
            <div class="checkbox-group">
                @foreach (['Parking space', 'Restrooms', 'Sound System', 'Projectors/AV Equipment', 'Wi-Fi Availability'] as $amenity)
                    <label>
                        <input type="checkbox" name="amenities[]" value="{{ $amenity }}" {{ in_array($amenity, old('amenities', $venue->amenities ?? [])) ? 'checked' : '' }}>
                        {{ $amenity }}
                    </label>
                @endforeach
            </div>
            @error('amenities.*')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Amenities Description -->
        <div class="form-group">
            <label for="amenities_description">Additional Amenities Description</label>
            <textarea name="amenities_description" id="amenities_description" rows="4" required>{{ old('amenities_description', $venue->amenities_description) }}</textarea>
            @error('amenities_description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Availability -->
        <div class="form-group">
            <label>Availability Days</label>
            <div class="checkbox-group">
                @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                    <label>
                        <input type="checkbox" name="availability_days[]" value="{{ $day }}" {{ in_array($day, old('availability_days', $venue->availability['days'] ?? [])) ? 'checked' : '' }}>
                        {{ $day }}
                    </label>
                @endforeach
            </div>
            @error('availability_days.*')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Availability Start Hour -->
        <div class="form-group">
            <label for="availability_hours_start">Availability Start Hour</label>
            <input type="time" name="availability_hours_start" id="availability_hours_start" value="{{ old('availability_hours_start', $venue->availability['start_hour'] ?? '') }}">
            @error('availability_hours_start')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Rules -->
        <div class="form-group">
            <label for="rules">Rules</label>
            <textarea name="rules" id="rules" rows="4" required>{{ old('rules', $venue->rules) }}</textarea>
            @error('rules')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Gallery Images -->
        <div class="form-group">
            <label for="venue_images">Add Gallery Images (Optional, max 10 total)</label>
            <input type="file" name="venue_images[]" id="venue_images" accept="image/jpeg,image/png,image/jpg,image/gif" multiple>
            @error('venue_images.*')
                <div class="error">{{ $message }}</div>
            @enderror
            @if ($venue->images->isNotEmpty())
                <div class="gallery-preview">
                    @foreach ($venue->images as $image)
                        <div class="gallery-item">
                            <img src="{{ asset($image->image_path) }}" alt="Gallery Image" class="gallery-image">
                            <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="delete-checkbox">
                            <label>Delete</label>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Submit -->
        <div class="text-center">
            <button type="submit" class="btn-submit">Update Venue</button>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        @if (session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonColor: '#0167B8',
                customClass: { popup: 'font-poppins' }
            });
        @endif
        @if (session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#0167B8',
                customClass: { popup: 'font-poppins' }
            });
        @endif
    </script>
@endpush
@endsection
