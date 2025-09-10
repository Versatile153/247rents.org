@forelse ($items as $item)
    <div class="item-card" data-slug="{{ $item->slug }}">
        <div class="item-image-container">
            <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/400x300' }}" alt="{{ $item->name }}" class="item-image">
        </div>
        <div class="item-details">
            <h3 class="text-xl font-semibold text-gray-800">{{ $item->name }}</h3>
            <p class="text-sm text-gray-600">Type: {{ $item->item_type }}</p>
            <p class="text-sm text-gray-600">Price per day: ₦{{ number_format($item->price_per_day, 2) }}</p>
            <p class="text-sm text-gray-600">Location: {{ $item->location }}</p>
            <p class="text-sm text-gray-600">Rating: {{ $item->rating ? number_format($item->rating, 1) . '/5' : 'Unrated' }}</p>
            <p class="text-sm text-gray-600">Amenities: {{ $item->amenities_description ?: 'None' }}</p>
            <div class="checkbox-container">
                <input type="checkbox" name="item_ids[]" value="{{ $item->id }}" id="item-{{ $item->id }}" data-name="{{ $item->name }}">
                <label for="item-{{ $item->id }}">Select Item</label>
            </div>
        </div>
    </div>
@empty
    <p class="text-center text-gray-600 text-lg col-span-full">No items found.</p>
@endforelse