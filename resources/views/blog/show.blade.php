@extends('layouts.app')

@section('content')
<!-- Include SweetAlert2 and FontAwesome for share functionality and icons -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    :root {
        --primary: #BD5B1F; /* Brand color from student results */
        --secondary: #FFFFFF; /* Brand color from student results */
        --accent: #059669; /* Vibrant green for highlights */
        --background: #E2E8F0; /* Softer slate background */
        --text: #111827; /* Darker text for contrast */
        --gray: #4B5563; /* Muted gray for meta text */
        --shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }
    body {
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding: 0;
        background: var(--background) !important;
        color: var(--text);
        overflow-x: hidden;
    }
    .blog-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 4rem 2rem;
        display: flex;
        flex-direction: column;
        gap: 3rem;
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .blog-main {
        background: var(--secondary);
        border-radius: 20px;
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .blog-main:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }
    .blog-hero {
        position: relative;
        height: 500px;
        overflow: hidden;
        background: rgba(0, 0, 0, 0.6); /* Darkened background */
    }
    .blog-hero img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 20px 20px 0 0;
        transition: transform 0.6s ease;
        opacity: 0.7; /* Darken image for better text readability */
    }
    .blog-hero:hover img {
        transform: scale(1.12);
    }
    .blog-hero-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 4rem 3rem;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.9), transparent);
    }
    .blog-hero-overlay h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--secondary);
        margin: 0;
        line-height: 1.3;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
    }
    .blog-meta {
        display: flex;
        justify-content: center;
        gap: 2rem;
        font-size: 1rem;
        color: var(--gray);
        padding: 2rem 3rem;
        background: #F3F4F6;
        border-bottom: 1px solid #D1D5DB;
    }
    .blog-meta span {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .blog-meta i {
        font-size: 1.2rem;
        color: var(--primary);
    }
    .blog-content {
        padding: 3.5rem;
        font-size: 1.2rem;
        line-height: 1.9;
        color: var(--text);
    }
    .blog-content p {
        margin-bottom: 2rem;
    }
    .blog-content h3 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin: 2.5rem 0 1.5rem;
    }
    .blog-footer {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        padding: 2rem 3.5rem;
        background: #F3F4F6;
        border-top: 1px solid #D1D5DB;
    }
    .blog-sidebar {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        background: var(--secondary);
        border-radius: 20px;
        box-shadow: var(--shadow);
        padding: 2.5rem;
    }
    .sidebar-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .sidebar-section h3 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 1rem;
        border-bottom: 3px solid var(--primary);
        padding-bottom: 0.75rem;
    }
    .sidebar-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .related-post {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1rem;
        border-radius: 12px;
        transition: background-color 0.3s ease;
    }
    .related-post:hover {
        background-color: #F3F4F6;
    }
    .related-post img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
    }
    .related-post a {
        color: var(--primary);
        text-decoration: none;
        font-size: 1.1rem;
        font-weight: 600;
        flex: 1;
        transition: color 0.3s ease;
    }
    .related-post a:hover {
        color: #9B3D0F;
    }
    .tag {
        display: inline-block;
        background: #F3F4F6;
        color: var(--primary);
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        margin: 0.4rem;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .tag:hover {
        background: var(--primary);
        color: var(--secondary);
        transform: translateY(-3px);
    }
    .btn-primary {
        background-color: var(--primary);
        color: var(--secondary);
        padding: 0.8rem 2.5rem;
        border-radius: 9999px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #9B3D0F;
        transform: translateY(-4px);
    }
    .share-button {
        background: var(--accent);
        color: var(--secondary);
        padding: 0.8rem 2.5rem;
        border-radius: 9999px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.3s ease;
    }
    .share-button:hover {
        background: #047857;
        transform: translateY(-4px);
    }
    @media (max-width: 1200px) {
        .blog-container {
            padding: 3rem 1.5rem;
        }
        .blog-sidebar {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .blog-hero {
            height: 400px;
        }
        .blog-hero-overlay h1 {
            font-size: 2.5rem;
        }
        .blog-content {
            padding: 2.5rem;
            font-size: 1.1rem;
        }
        .blog-meta {
            gap: 1.5rem;
            padding: 1.5rem;
        }
        .blog-sidebar {
            padding: 2rem;
        }
    }
    @media (max-width: 480px) {
        .blog-container {
            padding: 2rem 1rem;
        }
        .blog-hero {
            height: 300px;
        }
        .blog-hero-overlay {
            padding: 2rem;
        }
        .blog-hero-overlay h1 {
            font-size: 2rem;
        }
        .blog-content {
            padding: 2rem;
            font-size: 1rem;
        }
        .blog-meta {
            font-size: 0.95rem;
            padding: 1.25rem;
        }
        .btn-primary, .share-button {
            padding: 0.7rem 2rem;
            font-size: 0.95rem;
        }
    }
</style>

@php
    $blog = $blog instanceof Illuminate\Database\Eloquent\Collection ? $blog->first() : $blog;
@endphp

<div class="blog-container">
    <div class="blog-main">
        <div class="blog-hero">
            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" onerror="this.src='https://placehold.co/1400x500'; console.warn('Failed to load image for blog {{ $blog->title }}: {{ $blog->image }}')">
            <div class="blog-hero-overlay">
                <h1>{{ $blog->title }}</h1>
            </div>
        </div>
        <div class="blog-meta">
            <span>
                <i class="fas fa-user"></i>
                {{ $blog->author }}
            </span>
            <span>
                <i class="fas fa-calendar-alt"></i>
                {{ $blog->published_at->format('F j, Y') }}
            </span>
        </div>
        <div class="blog-content">
            {!! $blog->content !!}
        </div>
        <div class="blog-footer">
            <a href="/blogs" class="btn-primary">
                <i class="fas fa-arrow-left"></i> Back to Blogs
            </a>
            <button class="share-button" onclick="shareBlog('{{ $blog->title }}', '{{ url()->current() }}')">
                <i class="fas fa-share-alt"></i> Share
            </button>
        </div>
    </div>
    <div class="blog-sidebar">
        <div class="sidebar-section">
            <h3>Related Posts</h3>
            <ul>
                @forelse ($relatedBlogs ?? [] as $relatedBlog)
                    <li class="related-post">
                        <img src="{{ asset($relatedBlog->image) }}" alt="{{ $relatedBlog->title }}" onerror="this.src='https://placehold.co/80x80'">
                        <a href="{{ route('blogs.show', $relatedBlog->slug) }}">{{ $relatedBlog->title }}</a>
                    </li>
                @empty
                    <li>No related posts available.</li>
                @endforelse
            </ul>
        </div>
        <div class="sidebar-section">
            <h3>Tags</h3>
            <div>
                @forelse ($blog->tags ?? [] as $tag)
                    <a href="{{ route('blogs.tag', $tag) }}" class="tag">{{ $tag }}</a>
                @empty
                    <p>No tags assigned.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function shareBlog(title, url) {
    Swal.fire({
        title: 'Share this Blog',
        html: `
            <div style="display: flex; gap: 2rem; justify-content: center;">
                <a href="https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}" target="_blank" class="share-icon">
                    <i class="fab fa-twitter" style="font-size: 2rem; color: #1DA1F2;"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}" target="_blank" class="share-icon">
                    <i class="fab fa-facebook-f" style="font-size: 2rem; color: #3B5998;"></i>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(url)}&title=${encodeURIComponent(title)}" target="_blank" class="share-icon">
                    <i class="fab fa-linkedin-in" style="font-size: 2rem; color: #0077B5;"></i>
                </a>
            </div>
        `,
        showConfirmButton: false,
        showCancelButton: true,
        cancelButtonText: 'Close',
        cancelButtonColor: '#D1D5DB',
        customClass: {
            popup: 'swal2-share-popup'
        }
    });
}

// Smooth scroll for sidebar links
document.querySelectorAll('.blog-sidebar a').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        if (this.hash) {
            e.preventDefault();
            const target = document.querySelector(this.hash);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });
});
</script>
@endsection