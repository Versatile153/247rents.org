@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #1e40af; /* Indigo */
        --secondary: #06b6d4; /* Cyan */
        --accent: #db2777; /* Pink */
    }
    .card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(229, 231, 235, 0.5);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .star-rating .fa-star, .star-rating .fa-star-half-alt {
        color: #facc15; /* Yellow for stars */
    }
    .star-rating .fa-star-o {
        color: #e5e7eb; /* Gray for empty stars */
    }
    .pagination a {
        @apply mx-1 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200;
    }
    .pagination .current {
        @apply bg-primary text-white;
    }
    .pagination a:not(.current):hover {
        @apply bg-primary/10 text-primary;
    }
</style>

<div class="relative min-h-screen bg-gradient-to-br from-blue-50 to-green-50 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- SVG Decorations -->
    <svg class="absolute top-0 left-0 transform -translate-x-1/4 -translate-y-1/4 opacity-10 w-64 h-64 text-blue-200" fill="none" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
        <circle cx="100" cy="100" r="100" fill="currentColor" />
    </svg>
    <svg class="absolute bottom-0 right-0 transform translate-x-1/4 translate-y-1/4 opacity-10 w-64 h-64 text-green-200" fill="none" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
        <rect width="200" height="200" fill="currentColor" />
    </svg>

    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-primary fade-in">Prop Item Reviews</h1>
            <p class="text-gray-600 mt-2 fade-in" style="animation-delay: 0.2s;">Discover what our customers say about renting our prop items!</p>
        </div>

        @if ($items->isEmpty())
            <div class="card p-6 sm:p-8 rounded-xl text-center fade-in">
                <p class="text-gray-600">No reviews available for prop items at this time.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($items as $item)
                    @php
                        // Generate testimonial based on rating
                        $rating = $item->rating ?? 0;
                        $fullStars = floor($rating);
                        $halfStar = $rating - $fullStars >= 0.5 ? 1 : 0;
                        $emptyStars = 5 - $fullStars - $halfStar;

                        // Customer names (randomly selected for demo)
                        $customerNames = ['Chinwe Okoye', 'Tunde Adebayo', 'Amaka Eze', 'Ifeanyi Obi', 'Ngozi Uche', 'Segun Olatunji', 'Aisha Bello', 'Emeka Nwosu', 'Funmi Adeyemi'];
                        $customerName = $customerNames[array_rand($customerNames)];

                        // Testimonial tailored to prop items
                        $testimonial = match (true) {
                            $rating >= 4.0 => "Renting the {$item->name} from {$item->location} was a game-changer for our event! The item was in pristine condition, easy to set up, and made our setup look professional. Highly recommend!",
                            $rating >= 3.0 => "The {$item->name} we rented in {$item->location} worked well for our needs. It was functional and arrived on time, though a bit more guidance on usage would have helped.",
                            default => "We rented the {$item->name} in {$item->location}, but the experience fell short. The item was as described, but there were some issues with delivery and condition."
                        };
                    @endphp

                    <div class="card p-6 rounded-xl fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                <i class="fas fa-quote-left text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $item->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $item->location }}</p>
                            </div>
                        </div>
                        <div class="star-rating mb-4">
                            @for ($i = 0; $i < $fullStars; $i++)
                                <i class="fas fa-star"></i>
                            @endfor
                            @if ($halfStar)
                                <i class="fas fa-star-half-alt"></i>
                            @endif
                            @for ($i = 0; $i < $emptyStars; $i++)
                                <i class="far fa-star"></i>
                            @endfor
                            <span class="ml-2 text-sm text-gray-600">({{ number_format($rating, 1) }}/5)</span>
                        </div>
                        <p class="text-gray-700 text-sm italic mb-4">"{{ $testimonial }}"</p>
                        <p class="text-sm font-medium text-primary">— {{ $customerName }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-8 flex justify-center pagination">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
@endsection