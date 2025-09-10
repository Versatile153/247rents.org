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

    .testimonials-page {
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .testimonials-page h1 {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #0185EA;
        margin-bottom: 1rem;
        animation: fadeIn 1s ease-in;
    }

    .testimonials-page p {
        text-align: center;
        font-size: 1.2rem;
        color: #4a5568;
        margin-bottom: 2rem;
        animation: fadeIn 1s ease-in 0.2s;
        animation-fill-mode: both;
    }

    .testimonials-container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 4rem;
    }

    .testimonial-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        text-align: center;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        animation: fadeInUp 1s ease-in;
        animation-fill-mode: both;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .testimonial-card:nth-child(1) { animation-delay: 0.2s; }
    .testimonial-card:nth-child(2) { animation-delay: 0.4s; }
    .testimonial-card:nth-child(3) { animation-delay: 0.6s; }
    .testimonial-card:nth-child(4) { animation-delay: 0.8s; }
    .testimonial-card:nth-child(5) { animation-delay: 1.0s; }
    .testimonial-card:nth-child(6) { animation-delay: 1.2s; }

    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .testimonial-header {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .quote-icon {
        background: #0185EA;
        color: #fff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.5rem;
        font-size: 1.2rem;
        animation: pulse 2s infinite;
    }

    .testimonial-info h3 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #0185EA;
        margin: 0;
    }

    .testimonial-info p {
        font-size: 0.9rem;
        color: #718096;
        margin: 0;
    }

    .testimonial-text {
        font-size: 1rem;
        color: #4a5568;
        line-height: 1.6;
        flex-grow: 1;
        margin: 1rem 0;
    }

    .stars {
        color: #0185EA;
        font-size: 1.2rem;
        margin-top: 1rem;
        animation: bounce 1.5s infinite;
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

    .review-form-section {
        max-width: 700px;
        margin: 0 auto 4rem;
        padding: 2.5rem;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        border-radius: 16px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 1s ease-in 0.8s;
        animation-fill-mode: both;
        position: relative;
        overflow: hidden;
    }

    .review-form-section h2 {
        text-align: center;
        font-size: 2rem;
        color: #0185EA;
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .review-form-section p {
        text-align: center;
        font-size: 1.1rem;
        color: #4a5568;
        margin-bottom: 2rem;
    }

    .review-form {
        display: grid;
        gap: 1.5rem;
    }

    .review-form label {
        font-size: 1rem;
        color: #2d3748;
        font-weight: 600;
        display: block;
        margin-bottom: 0.5rem;
    }

    .review-form input,
    .review-form textarea {
        padding: 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        color: #2d3748;
        width: 100%;
        box-sizing: border-box;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .review-form input:focus,
    .review-form textarea:focus {
        border-color: #0185EA;
        box-shadow: 0 0 8px rgba(1, 133, 234, 0.2);
        outline: none;
    }

    .review-form textarea {
        resize: vertical;
        min-height: 120px;
    }

    .star-rating {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        font-size: 1.5rem;
        color: #e2e8f0;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .star-rating label:hover,
    .star-rating input:checked ~ label,
    .star-rating label.active {
        color: #0185EA;
    }

    .review-form button {
        background: #0185EA;
        color: #fff;
        padding: 1rem;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .review-form button::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.5s ease, height 0.5s ease;
    }

    .review-form button:hover {
        background: #0167B8;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(1, 103, 184, 0.3);
    }

    .review-form button:hover::after {
        width: 200px;
        height: 200px;
    }

    .review-form .error {
        color: #e53e3e;
        font-size: 0.9rem;
        margin-top: 0.3rem;
        display: none;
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

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-5px); }
        60% { transform: translateY(-2px); }
    }

    @keyframes slide {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .testimonials-page {
            padding: 2rem 1rem;
        }

        .testimonials-page h1 {
            font-size: 1.8rem;
        }

        .testimonials-page p {
            font-size: 1rem;
        }

        .testimonial-grid {
            grid-template-columns: 1fr;
        }

        .testimonial-card {
            width: calc(100% - 20px);
            min-height: 250px;
            margin: 0 auto;
        }

        .testimonial-text {
            font-size: 0.9rem;
        }

        .testimonial-info h3 {
            font-size: 1rem;
        }

        .testimonial-info p {
            font-size: 0.8rem;
        }

        .watermark {
            font-size: 2rem;
        }

        .review-form-section {
            padding: 1.5rem;
        }

        .review-form-section h2 {
            font-size: 1.5rem;
        }

        .review-form input,
        .review-form textarea {
            padding: 0.8rem;
        }

        .review-form button {
            padding: 0.8rem;
            font-size: 1rem;
        }
    }
</style>

<section class="testimonials-page">
    <svg class="svg-background" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path fill="#0185EA" fill-opacity="0.2" d="M0,160L48,138.7C96,117,192,75,288,90.7C384,107,480,181,576,192C672,203,768,149,864,117.3C960,85,1056,75,1152,96C1248,117,1344,171,1392,197.3L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
    </svg>
    <div class="watermark">Welcome to 247Rents</div>
    <h1>Our Customers' Stories</h1>
    <p>Hear from our happy customers about their experiences with 247Rents!</p>
    <div class="testimonials-container">
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Tolu & Dayo</h3>
                        <p>Lagos</p>
                    </div>
                </div>
                <div class="testimonial-text">"247Rents made our dream wedding come true. The space? Magical. Everything was perfect from booking to the big day."</div>
                <div class="stars">★★★★☆</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Chidera Ugwu</h3>
                        <p>Enugu</p>
                    </div>
                </div>
                <div class="testimonial-text">"There is this particular lounge chair I was searching for, I asked several vendors but no luck in getting it, when I asked my friend, she told me about 247Rents, I used their search filters, lo and behold, what I was looking for. My event was awesome because of it."</div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Kelvin John</h3>
                        <p>Abuja</p>
                    </div>
                </div>
                <div class="testimonial-text">"247Rents has taken our event planning company to a higher level of freedom, we no longer stress about rentals."</div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Adeyemi</h3>
                        <p>Ibadan</p>
                    </div>
                </div>
                <div class="testimonial-text">"All I can say is awesome, I believe it's the best way to describe 247Rents."</div>
                <div class="stars">★★★★☆</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Oluwaseun</h3>
                        <p>Lagos</p>
                    </div>
                </div>
                <div class="testimonial-text">"I wonder why they didn't establish this company before now, I no longer stress planning my events."</div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Emeka Nwosu</h3>
                        <p>Port Harcourt</p>
                    </div>
                </div>
                <div class="testimonial-text">"The variety of rentals on 247Rents is unmatched. My last party was a hit thanks to their equipment."</div>
                <div class="stars">★★★★★</div>
            </div>
        </div>
    </div>
    <div class="review-form-section">
        <h2>Share Your Experience</h2>
        <p>We'd love to hear about your 247Rents journey!</p>
        <form class="review-form" id="reviewForm">
            <div>
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
                <div class="error" id="nameError">Please enter your name.</div>
            </div>
            <div>
                <label for="location">Your Location</label>
                <input type="text" id="location" name="location" placeholder="Enter your location" required>
                <div class="error" id="locationError">Please enter your location.</div>
            </div>
            <div>
                <label for="rating">Your Rating</label>
                <div class="star-rating">
                    <input type="radio" id="star5" name="rating" value="5" required>
                    <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                </div>
                <div class="error" id="ratingError">Please select a rating.</div>
            </div>
            <div>
                <label for="review">Your Review</label>
                <textarea id="review" name="review" placeholder="Tell us about your experience..." required></textarea>
                <div class="error" id="reviewError">Please enter your review.</div>
            </div>
            <button type="submit">Submit Your Review</button>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('reviewForm');
        const inputs = form.querySelectorAll('input[type="text"], textarea');
        const ratingInputs = form.querySelectorAll('input[name="rating"]');
        const errors = form.querySelectorAll('.error');
        const starLabels = form.querySelectorAll('.star-rating label');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            let isValid = true;

            inputs.forEach(input => {
                const errorElement = document.getElementById(`${input.id}Error`);
                if (!input.value.trim()) {
                    errorElement.style.display = 'block';
                    isValid = false;
                } else {
                    errorElement.style.display = 'none';
                }
            });

            const ratingSelected = Array.from(ratingInputs).some(input => input.checked);
            const ratingError = document.getElementById('ratingError');
            if (!ratingSelected) {
                ratingError.style.display = 'block';
                isValid = false;
            } else {
                ratingError.style.display = 'none';
            }

            if (isValid) {
                alert('Thank you for your review! It has been submitted.');
                form.reset();
                starLabels.forEach(label => label.classList.remove('active'));
            }
        });

        inputs.forEach(input => {
            input.addEventListener('input', () => {
                const errorElement = document.getElementById(`${input.id}Error`);
                if (input.value.trim()) {
                    errorElement.style.display = 'none';
                }
            });
        });

        ratingInputs.forEach((input, index) => {
            input.addEventListener('change', () => {
                starLabels.forEach((label, i) => {
                    if (i >= index) {
                        label.classList.add('active');
                    } else {
                        label.classList.remove('active');
                    }
                });
                document.getElementById('ratingError').style.display = 'none';
            });
        });
    });
</script>
@endsection