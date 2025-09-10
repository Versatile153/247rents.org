<!-- routes/web.php -->
<?php
Route::get('/blogs', function () {
    $blogs = App\Models\Blog::all(); // Fetch all blog posts
    return view('blog1', compact('blogs'));
});
?>

<!-- resources/views/blog1.blade.php -->
@extends("layouts.app")

@section("content")
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #fff !important;
        color: #2d3748;
        position: relative;
        overflow-x: hidden;
    }

    .blog-page {
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .blog-page h1 {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #0185EA;
        margin-bottom: 2rem;
        text-transform: uppercase;
        animation: fadeIn 1s ease-in;
    }

    .blog-container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        justify-items: center;
    }

    .blog-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: fadeInUp 1s ease-in;
        animation-fill-mode: both;
        max-width: 100%;
        width: 100%;
    }

    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .blog-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
    }

    .blog-content {
        padding: 1.5rem;
    }

    .blog-date {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .date-badge {
        background: #0185EA;
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
    }

    .blog-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }

    .blog-meta {
        font-size: 0.9rem;
        color: #718096;
        margin-bottom: 1rem;
    }

    .blog-excerpt {
        font-size: 1rem;
        color: #4a5568;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .read-more {
        display: inline-block;
        color: #0185EA;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease, transform 0.3s ease;
    }

    .read-more:hover {
        color: #0167B8; /* Darker shade of #0185EA */
        transform: translateX(5px);
    }

    .svg-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.1;
        z-index: 0;
        animation: slide 20s linear infinite;
    }

    .watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 4rem;
        font-weight: 700;
        color: #0185EA;
        opacity: 0.15;
        pointer-events: none;
        white-space: nowrap;
        z-index: 0;
        text-transform: uppercase;
        animation: fadeIn 2s ease-in;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slide {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .blog-page {
            padding: 2rem 1rem;
        }

        .blog-page h1 {
            font-size: 1.8rem;
        }

        .blog-image {
            height: 200px;
        }

        .blog-title {
            font-size: 1.2rem;
        }

        .blog-excerpt {
            font-size: 0.9rem;
        }

        .watermark {
            font-size: 2rem;
        }
    }

    @media (min-width: 769px) and (max-width: 1200px) {
        .blog-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1201px) {
        .blog-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
</style>

<section class="blog-page">
    <svg class="svg-background" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path fill="#0185EA" fill-opacity="0.2" d="M0,160L48,138.7C96,117,192,75,288,90.7C384,107,480,181,576,192C672,203,768,149,864,117.3C960,85,1056,75,1152,96C1248,117,1344,171,1392,197.3L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
    </svg>
    <div class="watermark">Welcome to 247Rents</div>
    <h1>Read News & Articles</h1>
    <div class="blog-container">
        <div class="blog-grid">
            @foreach ($blogs as $index => $blog)
                <div class="blog-card">
                    <div class="blog-content">
                        <div class="blog-date">
                            <div class="date-badge" id="date-badge-{{ $index }}" data-created-at="{{ $blog->created_at ? $blog->created_at->toDateString() : '' }}"></div>
                            <div class="blog-meta">By {{ $blog->author }} | {{ $blog->comments ?? '0' }} Comments</div>
                        </div>
                        <a href="{{ route('blog.show', $blog->id) }}">
                            <img src="{{ $blog->image ?: 'https://via.placeholder.com/400x300' }}" alt="{{ $blog->title }}" class="blog-image">
                        </a>
                        <h2 class="blog-title">{{ $blog->title }}</h2>
                        <p class="blog-excerpt">{{ $blog->short_description }}</p>
                        <a href="{{ route('blog.show', $blog->id) }}" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const now = new Date();
            const options = { day: '2-digit', month: 'short' };
            const currentDate = now.toLocaleDateString('en-US', options).replace(/ /g, ' '); // e.g., "06 Jun"

            document.querySelectorAll('.date-badge').forEach((badge, index) => {
                // Set "17 Jan" for the first post as per original design
                if (index === 0) {
                    badge.textContent = '17 Jan';
                } else {
                    const createdAt = badge.dataset.createdAt;
                    if (createdAt) {
                        const createdDate = new Date(createdAt).toLocaleDateString('en-US', options).replace(/ /g, ' ');
                        badge.textContent = createdDate;
                    } else {
                        badge.textContent = currentDate; // Fallback to current date (06 Jun 2025)
                    }
                }
            });
        });
    </script>
</section>
@endsection