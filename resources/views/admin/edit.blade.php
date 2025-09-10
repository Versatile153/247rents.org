
@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9fafb;
    }
    .form-container {
        animation: fadeIn 0.8s ease-out;
        background: white;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-radius: 1rem;
    }
    .form-input, .form-select, .form-textarea {
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: #0167B8;
        box-shadow: 0 0 0 3px rgba(1, 103, 184, 0.1);
        outline: none;
    }
    .form-button {
        background-color: #013660;
        transition: all 0.3s ease;
        border-radius: 0.5rem;
        padding: 0.75rem 2rem;
        font-weight: 500;
    }
    .form-button:hover {
        background-color: #012a4b;
        transform: translateY(-1px);
    }
    .form-label {
        color: #0167B8;
        font-weight: 500;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
    .error-message {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://photos.duproprio.com/photos/public/for_rent/202505/1103069/4-1-2-baie-st-paul-600-14973925.jpg') no-repeat center center / cover;
    }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .checkbox-group input {
        accent-color: #0167B8;
        width: 1.25rem;
        height: 1.25rem;
    }
    .image-upload-container {
        border: 2px dashed #e5e7eb;
        padding: 1.5rem;
        text-align: center;
        border-radius: 0.5rem;
        background-color: #f9fafb;
        transition: border-color 0.3s ease;
    }
    .image-upload-container:hover {
        border-color: #0167B8;
    }
    .image-preview img {
        max-width: 120px;
        max-height: 120px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
    }
    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 640px) {
        .hero-section h1 {
            font-size: 1.875rem;
        }
        .hero-section p {
            font-size: 0.875rem;
        }
        .form-container {
            padding: 1.5rem;
        }
    }
</style>

<!-- Form Section -->
<section class="py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-3xl mx-auto">
        <div class="form-container p-6 sm:p-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6 text-center" style="color:#013660;">
                Edit Item
            </h2>
            <form id="itemForm" action="{{ route('admin-items.update', $item->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <!-- Name -->
                <div>
                    <label for="name" class="form-label block">Item Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}"
                           class="form-input block w-full @error('name') border-red-500 @enderror"
                           required aria-describedby="name-error">
                    @error('name')
                        <p id="name-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Slug -->
                <div>
                    <label for="slug" class="form-label block">Slug (URL-friendly name, leave blank to keep current)</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $item->slug) }}"
                           class="form-input block w-full @error('slug') border-red-500 @enderror"
                           placeholder="e.g., luxury-tent-rental"
                           aria-describedby="slug-error">
                    @error('slug')
                        <p id="slug-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Short Description -->
                <div>
                    <label for="short_description" class="form-label block">Short Description</label>
                    <textarea name="short_description" id="short_description"
                              class="form-textarea block w-full @error('short_description') border-red-500 @enderror"
                              rows="3" required aria-describedby="short_description-error">{{ old('short_description', $item->short_description) }}</textarea>
                    @error('short_description')
                        <p id="short_description-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Long Description -->
                <div>
                    <label for="long_description" class="form-label block">Long Description</label>
                    <textarea name="long_description" id="long_description"
                              class="form-textarea block w-full @error('long_description') border-red-500 @enderror"
                              rows="5" required aria-describedby="long_description-error">{{ old('long_description', $item->long_description) }}</textarea>
                    @error('long_description')
                        <p id="long_description-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Primary Image -->
                <div>
                    <label for="image_path" class="form-label block">Primary Item Image</label>
                    <div class="image-upload-container">
                        <input type="file" name="image_path" id="image_path" accept="image/jpeg,image/png,image/jpg,image/gif"
                               class="form-input block w-full" aria-describedby="image-path-error">
                        @if ($item->image_path)
                            <div class="mt-2">
                                <p class="text-sm text-gray-600">Current Image:</p>
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt="Current Primary Image"
                                     class="image-preview mt-1">
                            </div>
                        @endif
                    </div>
                    <div id="primaryImagePreview" class="image-preview-container mt-2"></div>
                    @error('image_path')
                        <p id="image-path-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Gallery Images -->
                <div>
                    <label for="gallery_images" class="form-label block">Image Gallery (Max 3)</label>
                    <div class="image-upload-container">
                        <input type="file" name="gallery_images[]" id="gallery_images" accept="image/jpeg,image/png,image/jpg,image/gif"
                               multiple class="form-input block w-full" aria-describedby="images-error">
                        @if ($item->gallery_images)
                            <div class="mt-2">
                                <p class="text-sm text-gray-600">Current Gallery Images:</p>
                                <div class="image-preview-container">
                                    @foreach ($item->gallery_images as $image)
                                        <img src="{{ asset('storage/' . $image) }}" alt="Gallery Image"
                                             class="image-preview">
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div id="galleryImagePreview" class="image-preview-container mt-2"></div>
                    @error('gallery_images.*')
                        <p id="images-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Location -->
                <div>
                    <label for="location" class="form-label block">Location</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $item->location) }}"
                           class="form-input block w-full @error('location') border-red-500 @enderror"
                           required aria-describedby="location-error">
                    @error('location')
                        <p id="location-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Price Per Day -->
                <div>
                    <label for="price_per_day" class="form-label block">Price Per Day (₦)</label>
                    <input type="number" name="price_per_day" id="price_per_day" value="{{ old('price_per_day', $item->price_per_day) }}"
                           step="0.01" min="0.01" class="form-input block w-full @error('price_per_day') border-red-500 @enderror"
                           required aria-describedby="price-per-day-error">
                    @error('price_per_day')
                        <p id="price-per-day-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Item Type -->
                <div>
                    <label for="item_type" class="form-label block">Item Type</label>
                    <select name="item_type" id="item_type"
                            class="form-select block w-full @error('item_type') border-red-500 @enderror"
                            required aria-describedby="item_type-error">
                        <option value="" disabled>Select Item Type</option>
                        @foreach (['Event Space', 'Chairs and Tables', 'Tents and Canopies', 'Sound Equipment', 'Lighting Equipment', 'Projectors and Screens', 'Catering Equipment', 'Party Decorations', 'Vehicles', 'Portable Toilets', 'Generator Sets', 'Air Conditioning Units', 'Photography Equipment', 'Stage Platforms', 'Costumes and Props'] as $type)
                            <option value="{{ $type }}" {{ old('item_type', $item->item_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('item_type')
                        <p id="item_type-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Category -->
                <div>
                    <label for="category" class="form-label block">Category</label>
                    <select name="category" id="category"
                            class="form-select block w-full @error('category') border-red-500 @enderror"
                            required aria-describedby="category-error">
                        <option value="" disabled>Select Category</option>
                        @foreach (['Prop Items', 'Sets', 'Decorations', 'Services'] as $category)
                            <option value="{{ $category }}" {{ old('category', $item->category) == $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p id="category-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Discount -->
                <div>
                    <label for="discount" class="form-label block">Discount (%)</label>
                    <input type="number" name="discount" id="discount" value="{{ old('discount', $item->discount ?? 0) }}"
                           min="0" max="100" step="1" class="form-input block w-full @error('discount') border-red-500 @enderror"
                           aria-describedby="discount-error">
                    @error('discount')
                        <p id="discount-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Tags -->
                <div>
                    <label for="tags" class="form-label block">Tags (comma-separated, max 10)</label>
                    <input type="text" name="tags" id="tags" value="{{ old('tags', implode(', ', $item->tags ?? [])) }}"
                           class="form-input block w-full @error('tags') border-red-500 @enderror"
                           placeholder="e.g., outdoor, wedding, luxury"
                           aria-describedby="tags-error">
                    @error('tags')
                        <p id="tags-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Additional Amenities -->
                <div>
                    <label for="amenities_description" class="form-label block">Additional Features</label>
                    <textarea id="amenities_description" name="amenities_description"
                              placeholder="Enter additional features e.g., foldable chairs, waterproof tents, or 'nil'"
                              class="form-textarea block w-full @error('amenities_description') border-red-500 @enderror"
                              rows="4" aria-describedby="amenities_description-error">{{ old('amenities_description', $item->amenities_description ?? 'nil') }}</textarea>
                    @error('amenities_description')
                        <p id="amenities_description-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Availability -->
                <div>
                    <h4 class="form-label mb-3">Availability</h4>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <div class="checkbox-group">
                                <input type="checkbox" id="{{ strtolower($day) }}" name="availability_days[]"
                                       value="{{ $day }}" {{ in_array($day, old('availability_days', $item->availability_days ?? [])) ? 'checked' : '' }}>
                                <label for="{{ strtolower($day) }}">{{ $day }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('availability_days')
                        <p id="availability_days-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Policies and Rules -->
                <div>
                    <label for="rules" class="form-label block">Policies and Rules</label>
                    <textarea id="rules" name="rules"
                              placeholder="E.g., no smoking, equipment must be returned clean, no pets"
                              class="form-textarea block w-full @error('rules') border-red-500 @enderror"
                              rows="4" aria-describedby="rules-error">{{ old('rules', $item->rules) }}</textarea>
                    @error('rules')
                        <p id="rules-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Status -->
                <div>
                    <label for="status" class="form-label block">Status</label>
                    <select name="status" id="status"
                            class="form-select block w-full @error('status') border-red-500 @enderror"
                            required aria-describedby="status-error">
                        <option value="available" {{ old('status', $item->status) === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ old('status', $item->status) === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                    </select>
                    @error('status')
                        <p id="status-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Approved -->
                <div>
                    <label for="approved" class="form-label block">Approved</label>
                    <select name="approved" id="approved"
                            class="form-select block w-full @error('approved') border-red-500 @enderror"
                            required aria-describedby="approved-error">
                        <option value="yes" {{ old('approved', $item->approved) === 'yes' ? 'selected' : '' }}>Yes</option>
                        <option value="no" {{ old('approved', $item->approved) === 'no' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('approved')
                        <p id="approved-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Rating -->
                <div>
                    <label for="rating" class="form-label block">Rating (0-5)</label>
                    <input type="number" name="rating" id="rating" value="{{ old('rating', $item->rating ?? 0) }}"
                           step="0.1" min="0" max="5" class="form-input block w-full @error('rating') border-red-500 @enderror"
                           aria-describedby="rating-error">
                    @error('rating')
                        <p id="rating-error" class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" id="submitButton" class="form-button text-white">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</section>

@include('partials.fab')

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- SweetAlert2 for Session Messages and Errors -->
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#0167B8',
                customClass: {
                    popup: 'font-poppins',
                    title: 'text-2xl font-semibold',
                    content: 'text-lg',
                    confirmButton: 'font-poppins'
                }
            });
        </script>
    @elseif (session('error') || $errors->any())
        <script>
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') ?? 'Please fix the errors in the form.' }}',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#0167B8',
                customClass: {
                    popup: 'font-poppins',
                    title: 'text-2xl font-semibold',
                    content: 'text-lg',
                    confirmButton: 'font-poppins'
                }
            });
        </script>
    @endif
    <!-- Image Preview and Submission Debug -->
    <script>
        (function () {
            const form = document.getElementById('itemForm');
            const primaryImageInput = document.getElementById('image_path');
            const galleryImagesInput = document.getElementById('gallery_images');
            const primaryImagePreview = document.getElementById('primaryImagePreview');
            const galleryImagePreview = document.getElementById('galleryImagePreview');

            // Primary Image Preview
            primaryImageInput.addEventListener('change', (e) => {
                console.log('Primary image input changed:', e.target.files);
                const file = e.target.files[0];
                primaryImagePreview.innerHTML = '';
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Primary image exceeds 2MB.',
                            icon: 'error',
                            confirmButtonColor: '#0167B8'
                        });
                        e.target.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        console.log('Primary image preview loaded');
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('image-preview');
                        primaryImagePreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Gallery Images Preview
            galleryImagesInput.addEventListener('change', (e) => {
                console.log('Gallery images input changed:', e.target.files);
                const files = e.target.files;
                galleryImagePreview.innerHTML = '';
                if (files.length > 3) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'You can upload a maximum of 3 images.',
                        icon: 'error',
                        confirmButtonColor: '#0167B8'
                    });
                    e.target.value = '';
                    return;
                }
                for (let file of files) {
                    if (file.size > 1024 * 1024) {
                        Swal.fire({
                            title: 'Error!',
                            text: `Image ${file.name} exceeds 1MB.`,
                            icon: 'error',
                            confirmButtonColor: '#0167B8'
                        });
                        e.target.value = '';
                        galleryImagePreview.innerHTML = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        console.log('Gallery image preview loaded:', file.name);
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('image-preview');
                        galleryImagePreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Form Submission Debug
            form.addEventListener('submit', (e) => {
                console.log('Form submission triggered at', new Date().toISOString());
                const formData = new FormData(e.target);
                const data = {};
                formData.forEach((value, key) => {
                    if (key === 'gallery_images[]') {
                        data[key] = data[key] || [];
                        data[key].push(value.name);
                    } else {
                        data[key] = value;
                    }
                });
                console.log('Form data:', data);
                console.log('CSRF token:', formData.get('_token'));
            });
        })();
    </script>
@endpush
@endsection
