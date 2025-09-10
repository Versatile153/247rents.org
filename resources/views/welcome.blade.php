@extends("layouts.app")
@section("title", "This is Homepage")
@section("content")
<style>
    .section-transition {
        opacity: 0;
        transform: translateY(20px); /* Base slide-up animation */
        /* Optional animations: Uncomment to enable */
        /* transform: translateY(20px) scale(0.95); */ /* Scale-in animation */
        /* transform: translateX(var(--slide-direction, -20px)) translateY(20px); */ /* Slide-in from left/right */
        /* transform: translateY(20px) rotate(2deg); */ /* Rotate-in animation */
        /* filter: blur(3px); */ /* Blur-in animation */
        animation: revealSection 0.8s ease-out forwards;
    }

    /* Define the animation keyframes */
    @keyframes revealSection {
        to {
            opacity: 1;
            transform: translateY(0); /* Base slide-up end state */
            /* Include end states for optional animations */
            /* transform: translateY(0) scale(1); */ /* Scale-in end state */
            /* transform: translateX(0) translateY(0); */ /* Slide-in end state */
            /* transform: translateY(0) rotate(0); */ /* Rotate-in end state */
            /* filter: blur(0); */ /* Blur-in end state */
        }
    }

    /* Staggered delays for each section */
    .section-transition:nth-child(1) { animation-delay: 0.2s; }
    .section-transition:nth-child(2) { animation-delay: 0.4s; }
    .section-transition:nth-child(3) { animation-delay: 0.6s; }
    .section-transition:nth-child(4) { animation-delay: 0.8s; }
    .section-transition:nth-child(5) { animation-delay: 1.0s; }
    .section-transition:nth-child(6) { animation-delay: 1.2s; }
    .section-transition:nth-child(7) { animation-delay: 1.4s; }
    .section-transition:nth-child(8) { animation-delay: 1.6s; }

    /* Optional: Alternate slide direction for left/right slide-in */
    .section-transition:nth-child(odd) {
        --slide-direction: -20px; /* Slide from left for odd sections */
    }
    .section-transition:nth-child(even) {
        --slide-direction: 20px; /* Slide from right for even sections */
    }

    /* Optional: Staggered animations for elements within sections */
    .section-transition h1,
    .section-transition h2,
    .section-transition h3,
    .section-transition p,
    .section-transition a,
    .section-transition button,
    .section-transition img {
        opacity: 0;
        transform: translateY(10px);
        animation: revealElement 0.6s ease-out forwards;
        /* Uncomment to enable staggered element animations */
        /* animation-delay: calc(0.1s * var(--element-order, 1)); */
    }

    /* Define element animation keyframes */
    @keyframes revealElement {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Assign delays to elements for staggering (uncomment to enable) */
    /*
    .section-transition h1 { --element-order: 1; }
    .section-transition h2 { --element-order: 1; }
    .section-transition h3 { --element-order: 2; }
    .section-transition p { --element-order: 3; }
    .section-transition a { --element-order: 4; }
    .section-transition button { --element-order: 4; }
    .section-transition img { --element-order: 5; }
    */
</style>

<div class="section-transition">
 <section class="relative h-[750px] bg-[#0185EA]">
    <div class="absolute inset-0">
        <img src="https://i.imgur.com/xHr80lb.jpeg" alt="Landing page image"
             class="w-full h-full object-cover bg-center" />

        <!-- Brightened dark overlay -->
        <div class="absolute inset-0 bg-black opacity-40"></div>

        <!-- Softer dark gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-black/30"></div>
    </div>

    <!-- Text and Button Content -->
    <div class="absolute inset-0 flex items-start justify-center pt-10 px-4 sm:px-6 lg:px-8 md:justify-center">
        <div class="text-left md:text-center max-w-3xl">
            <h1 class="text-3xl sm:text-4xl lg:text-6xl font-bold text-white mb-6 leading-tight" style="margin-top:3rem;">
                247RENTS<br />
                <span class="text-lg sm:text-xl lg:text-3xl font-extrabold">Get Anything You Need for an Event</span>
            </h1>
            <div class="flex flex-col sm:flex-row gap-4 justify-start md:justify-center">
                <a href="/247rents/search" 
                   class="inline-block bg-green-600 text-white font-semibold text-base sm:text-lg px-6 py-3 hover:bg-green-700 transition duration-300 ease-in-out transform hover:scale-105 w-5/6 sm:w-auto" style="background:#0185EA;text-align:center;">
                    Check Our Store
                </a>
                <a href="/register" 
                   class="inline-block bg-white text-[#0185EA] font-semibold text-base sm:text-lg px-6 py-3 hover:bg-gray-200 transition duration-300 ease-in-out transform hover:scale-105 w-2/3 sm:w-auto" style="text-align:center;">
                    Sign Up
                </a>
            </div>
        </div>
    </div>
</section>


</div>

<div class="section-transition">
    <!-- Section 2: Benefits -->
    <section class="py-14" style="background: #0185EA !important;">
        <div class="container mx-auto px-6 text-left lg:text-center">
            <h3 class="text-white uppercase leading-loose mb-2">Our Features</h3>
            <h2 class="text-white font-bold leading-relaxed text-3xl sm:text-4xl md:text-5xl lg:text-[40px]" >
                Discover 247Rents' Powerful Features.
            </h2>

            <p class="text-lg text-white leading-loose max-w-4xl mx-auto mb-12">
                Explore a suite of tools designed to make finding, renting, and managing party items easy, efficient, and enjoyable for everyone involved. 
            </p>

            <!-- Benefit Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-7">
                <!-- Card 1 -->
                <div class="space-y-6">
                    <img src="https://i.imgur.com/CMZLyih.jpeg" alt="Effortless Venue Discovery" class="rounded w-[525px] h-[350px]" style="border-radius: 3px;">
                    <div class="text-left py-3">
                        <h4 class="text-[24px] leading-8 font-bold mb-2 text-white">Discover Wide range of rental items</h4>
                        <p class="text-white text-[16px] leading-6 tracking-wider">Find the perfect item for your event using search filters.</p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="space-y-6">
                    <img src="https://i.imgur.com/eFwIlkI.jpeg" alt="Seamless Booking Process" class="rounded w-[525px] h-[350px]" style="border-radius: 3px;">
                    <div class="text-left py-3">
                        <h4 class="text-[24px] leading-8 font-bold mb-2 text-white">Seamless Booking Process</h4>
                        <p class="text-white text-[16px] leading-6 tracking-wider">Easily book an item or a service and get instant confirmations, all in one place.</p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="space-y-6">
                    <img src="https://www.josephandjoseph.net/wp-content/uploads/2024/10/ORIGIN-PARK-EVENT-SPACE-2.pdf-scaled.jpg" alt="Easy Venue Management" class="rounded w-[525px] h-[350px]" style="border-radius: 3px;">
                    <div class="text-left py-3">
                        <h4 class="text-[24px] leading-8 font-bold mb-2 text-white">Planning Event has never been easier</h4>
                        <p class="text-white text-[16px] leading-6 tracking-wider">Join the community that's transforming events planning across Nigeria. Browse, rent and get it delivered.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="section-transition">
    <!-- Popular Venue Categories -->
    <section id="venues" class="py-16 sm:py-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="text-center mb-12 sm:mb-16 reveal-up transition-all duration-700">
                <h2 class="text-4xl sm:text-6xl font-extrabold mb-4 sm:mb-6 text-[#004D40] tracking-tight transform transition-all duration-700 hover:scale-105">
                    Popular Event Categories
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto transform transition-all duration-500">
                    Discover the perfect solutions tailored for your next event.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                <!-- Category Card 1 -->
                <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/Yy2R3d1.jpeg" alt="Outdoor Spaces" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-tree"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Prop Items</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Create memorable scenes with nature-inspired props</p>
                    </div>
                </div>

                <!-- Category Card 2 -->
                <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/M5rIKLd.jpeg" alt="Shortlets for House Parties" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Cocktail Drinks</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Sip and socialize with stylish signature cocktails</p>
                    </div>
                </div>

 <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/scdI153.jpeg" alt="Shortlets for House Parties" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Venues</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Sip and socialize with stylish signature venues</p>
                    </div>
                </div>
                <!-- Category Card 3 -->
                <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/7FxktwL.jpeg" alt="Rooftops" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Catering</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Delight your guests with a wide range of delicious cuisines</p>
                    </div>
                </div>

                <!-- Category Card 4 -->
                <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/AbctQ8p.jpeg" alt="Event Halls" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-glass-cheers"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Decorations</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Transform any space with beautiful and creative décor</p>
                    </div>
                </div>

                <!-- Category Card 5 -->
                <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/B1sDivC.jpeg" alt="Sets" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-film"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Sets</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Customized backdrops for unforgettable photo moments</p>
                    </div>
                </div>

                <!-- Category Card 6 -->
                <div class="category-card relative rounded-xl overflow-hidden h-72 sm:h-96 shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <img src="https://i.imgur.com/D5InjGe.jpeg" alt="Lights" class="w-full h-full object-cover transition-all duration-700 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-80"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8 z-10">
                        <div class="text-3xl sm:text-4xl text-[#004D40] mb-3">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Lights</h3>
                        <p class="text-white text-sm sm:text-base opacity-90">Set the perfect mood with dynamic event lighting</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<div class="section-transition">
    <section class="how-it-works-section">
        <div class="max-w-7xl mx-auto px-4 py-16 lg:px-16 lg:py-24">
            <div class="text-center mb-12 animate-fade-in-up">
                <h2 class="text-lg font-semibold tracking-wide uppercase mb-4" style="color: #0185EA;">HOW IT WORKS</h2>
                <p class="text-4xl lg:text-5xl font-bold mb-6 leading-tight" style="color: #0185EA;">Booking Made Easy</p>
                <p class="text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    From browsing to renting, our simple process helps you find the perfect party items in just a few clicks. Explore a wide variety of event equipment, venues, and services tailored to your event.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8 mt-12">
                <div class="how-it-works-card animate-card-in" style="--card-delay: 0.2s;">
                    <div class="icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-full h-full" fill="none" viewBox="0 0 24 24">
                            <path stroke="#0185EA" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-3" style="color: #0185EA;">Search Items</h3>
                    <p class="text-base text-gray-600 leading-relaxed">
                        Search through our variety of party items with filters to match your event type.
                    </p>
                </div>

                <div class="how-it-works-card animate-card-in" style="--card-delay: 0.4s;">
                    <div class="icon-wrapper">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path stroke="#0185EA" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-3" style="color: #0185EA;">Book Instantly</h3>
                    <p class="text-base text-gray-600 leading-relaxed">
                        Secure your preferred party items in minutes with transparent pricing and no hidden fees right from your device.
                    </p>
                </div>
            </div>

            <div class="particle-container">
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>
        </div>
    </section>
</div>

<style>
    /* How It Works Section Styles */
    .how-it-works-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e5f0ff 100%);
        padding: 4rem 1rem;
        position: relative;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
    }

    .animate-fade-in-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.6s ease-out forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .how-it-works-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(234, 235, 240, 0.5);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        opacity: 0;
        transform: translateY(30px);
        animation: cardIn 0.6s ease-out forwards;
        animation-delay: var(--card-delay);
    }

    .how-it-works-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        background: linear-gradient(90deg, rgba(255, 255, 255, 0.9) 0%, rgba(1, 133, 234, 0.1) 100%);
    }

    .icon-wrapper {
        width: 80px;
        height: 80px;
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease;
    }

    .icon-wrapper:hover {
        transform: scale(1.1) rotate(5deg);
    }

    .icon-wrapper svg {
        stroke: #0185EA;
        filter: drop-shadow(0 2px 4px rgba(1, 133, 234, 0.3));
    }

    @keyframes cardIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Particle Effect */
    .particle-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        width: 10px;
        height: 10px;
        background: rgba(1, 133, 234, 0.3);
        border-radius: 50%;
        animation: particleFloat 12s infinite ease-in-out;
        opacity: 0;
    }

    .particle:nth-child(1) { top: 15%; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { top: 35%; left: 85%; animation-delay: 2s; }
    .particle:nth-child(3) { top: 55%; left: 25%; animation-delay: 4s; }
    .particle:nth-child(4) { top: 75%; left: 65%; animation-delay: 6s; }
    .particle:nth-child(5) { top: 25%; left: 45%; animation-delay: 8s; }

    @keyframes particleFloat {
        0% { opacity: 0; transform: translateY(0) scale(1); }
        50% { opacity: 0.4; transform: translateY(-30px) scale(1.4); }
        100% { opacity: 0; transform: translateY(0) scale(1); }
    }

    /* Responsive Adjustments */
    @media (max-width: 1024px) {
        .how-it-works-section {
            padding: 3rem 1rem;
        }

        .text-4xl {
            font-size: 2rem;
        }

        .text-lg {
            font-size: 1rem;
        }

        .how-it-works-card {
            padding: 1.5rem;
        }

        .icon-wrapper {
            width: 60px;
            height: 60px;
        }
    }
</style>

<script>
    // Intersection Observer for triggering animations when section is in view
    document.addEventListener('DOMContentLoaded', () => {
        const section = document.querySelector('.how-it-works-section');
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.querySelectorAll('.animate-fade-in-up, .animate-card-in').forEach(el => {
                            el.style.animationPlayState = 'running';
                        });
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2 }
        );
        observer.observe(section);
    });
</script>
<div class="section-transition">
    <section class="bg-white py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-[#000034] leading-tight" style="color:#0185EA;">
                    Discover New Inventories
                </h1>
                <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto" style="color:#0185EA;">
                    Check our product catalog to see new inventories.
                </p>
            </div>
        </div>
    </section>
</div>
<div class="section-transition">
    <section class="event-planners-section">
        <div class="max-w-7xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-12">
            <!-- Image Column -->
            <div class="image-wrapper animate-zoom-in">
                <img 
                    src="https://continuingeducation.jwcc.edu/common/images/2/20778/GES2061-Wedding-Event-Planner-935x572.jpg" 
                    alt="Venue Owner" 
                    class="w-full h-auto rounded-xl shadow-2xl object-cover"
                />
                <div class="image-overlay"></div>
            </div>
            
            <!-- Content Column -->
            <div class="content-wrapper animate-fade-in-right">
                <p class="text-lg font-semibold tracking-wide uppercase mb-4" style="color: white; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);">Event Planners</p>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight" style="color: white; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);">Simplify Your Event</h2>
                <p class="text-lg text-white/90 max-w-lg leading-relaxed mb-8">
                    Join thousands of event planners nationwide and get access to a large variety of items, taking the stress off your plate. Our platform makes event planning easier, faster, and more convenient.
                </p>
              <a href="/247rents/search">
    <button class="get-started-button bg-gradient-to-r from-orange-400 to-yellow-500 text-white px-8 py-4 rounded-full hover:scale-105 hover:shadow-lg transition-all duration-300 ease-in-out relative overflow-hidden">
        Get Started
    </button>
</a>



            </div>

            <div class="particle-container">
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>
        </div>
    </section>
</div>

<style>
    /* Event Planners Section Styles */
    .event-planners-section {
        background: radial-gradient(circle at center, #0185EA 0%, #0163AE 100%);
        padding: 4rem 1rem;
        position: relative;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
    }

    .image-wrapper {
        position: relative;
        opacity: 0;
        transform: scale(0.95);
        animation: zoomIn 0.8s ease-out forwards;
    }

    .image-wrapper img {
        transition: transform 0.3s ease;
    }

    .image-wrapper:hover img {
        transform: scale(1.05);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(1, 133, 234, 0.2) 0%, rgba(0, 0, 0, 0.3) 100%);
        opacity: 0;
        border-radius: 12px;
        transition: opacity 0.3s ease;
    }

    .image-wrapper:hover .image-overlay {
        opacity: 1;
    }

    .content-wrapper {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        opacity: 0;
        transform: translateX(30px);
        animation: fadeInRight 0.8s ease-out forwards 0.2s;
    }

    .get-started-button {
        font-size: 1.1rem;
        font-weight: 500;
         background: linear-gradient(90deg, #0185EA 0%, #4FD1C5 100%);
        transition: all 0.3s ease;
    }

    .get-started-button:hover {
        background: linear-gradient(90deg, #0185EA 0%, #4FD1C5 100%);
        box-shadow: 0 4px 16px rgba(1, 133, 234, 0.4);
    }

    .get-started-button::after {
        content: '';
        position: absolute;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: ripple 0.6s ease-out;
        pointer-events: none;
        top: var(--ripple-y);
        left: var(--ripple-x);
    }

    @keyframes zoomIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes fadeInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes ripple {
        0% { width: 0; height: 0; opacity: 0.5; }
        100% { width: 200px; height: 200px; opacity: 0; }
    }

    /* Particle Effect */
    .particle-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        width: 10px;
        height: 10px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        animation: particleFloat 12s infinite ease-in-out;
        opacity: 0;
    }

    .particle:nth-child(1) { top: 10%; left: 15%; animation-delay: 0s; }
    .particle:nth-child(2) { top: 30%; left: 80%; animation-delay: 2s; }
    .particle:nth-child(3) { top: 50%; left: 20%; animation-delay: 4s; }
    .particle:nth-child(4) { top: 70%; left: 60%; animation-delay: 6s; }
    .particle:nth-child(5) { top: 20%; left: 40%; animation-delay: 8s; }

    @keyframes particleFloat {
        0% { opacity: 0; transform: translateY(0) scale(1); }
        50% { opacity: 0.4; transform: translateY(-30px) scale(1.4); }
        100% { opacity: 0; transform: translateY(0) scale(1); }
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .event-planners-section {
            padding: 3rem 1rem;
        }

        .content-wrapper {
            padding: 1.5rem;
        }

        .text-4xl {
            font-size: 2rem;
        }

        .text-lg {
            font-size: 1rem;
        }

        .get-started-button {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
    }
</style>

<script>
    // Intersection Observer for triggering animations when section is in view
    document.addEventListener('DOMContentLoaded', () => {
        const section = document.querySelector('.event-planners-section');
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.querySelectorAll('.animate-zoom-in, .animate-fade-in-right').forEach(el => {
                            el.style.animationPlayState = 'running';
                        });
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2 }
        );
        observer.observe(section);

        // Ripple effect for button
        const button = document.querySelector('.get-started-button');
        button.addEventListener('click', (e) => {
            const rect = button.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            button.style.setProperty('--ripple-x', `${x}px`);
            button.style.setProperty('--ripple-y', `${y}px`);
        });
    });
</script>


<div class="section-transition">
    <section id="feedback" class="py-6 px-4 sm:px-6 lg:px-8 sm:py-12 bg-gradient-to-b from-white to-gray-50" style="margin-top:3rem;">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight mb-8 text-center text-blue-600" style="color:#0185EA;">
                We Value Your Feedback
            </h2>
            <div class="flex justify-center">
                <div class="bg-white border border-gray-200 rounded-xl p-6 sm:p-8 w-full max-w-sm sm:max-w-md lg:max-w-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <form id="feedbackForm" class="space-y-4">
                        <div>
                            <textarea 
                                name="message"
                                class="w-full h-40 p-4 text-base sm:text-lg text-blue-600 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none placeholder-gray-400 transition duration-300 hover:border-blue-400" 
                                placeholder="Share your thoughts and suggestions..."
                                required
                            ></textarea>
                        </div>
                        <div class="text-center">
                            <button 
                                type="submit" 
                                class="inline-block bg-blue-500 text-white font-semibold text-base sm:text-lg px-6 sm:px-8 py-3 rounded-lg hover:bg-blue-600 transition duration-300 ease-in-out transform hover:scale-105" style="background:#0185EA;">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="section-transition">
    <section class="bg-white container mx-auto py-16 px-3 rounded-[5px]">
        <div class="bg-[#03281F] text-white py-16 px-6 rounded-[5px]" style="background:#0185EA !important;">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-8">
                    <img class="w-16 h-20 mx-auto" src="https://i.imgur.com/F5sAnrA.png" alt="Logo" />
                </div>
                <h1 class="hidden lg:block lg:text-[40px] font-bold mb-4">Rent Your Prop Items Today!!</h1>
                <p class="mb-10 text-[16px] lg:text-[20px] lg:max-w-4xl">
                    Join the community that's transforming event planning across Nigeria. Browse, rent in just a few clicks.
                </p>
                <a href="/login">
                    <button class="bg-white text-[#03281F] px-8 py-3 rounded-full font-medium hover:bg-gray-100 transition-colors">
                        Get started
                    </button>
                </a>
            </div>
        </div>
    </section>
</div>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .testimonials-section {
        padding: 4rem 2rem;
        background: #f5f7fa;
        color: #2d3748;
        position: relative;
        overflow: hidden;
    }

    .testimonials-section h2 {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #0185EA;
        margin-bottom: 2rem;
        animation: fadeIn 1s ease-in;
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
        font-size: 3rem;
        font-weight: 700;
        color: #0185EA;
        opacity: 0.15;
        pointer-events: none;
        white-space: nowrap;
        z-index: 0;
        text-transform: uppercase;
        animation: fadeIn 2s ease-in;
    }

    .testimonial-link {
        text-align: center;
        margin-top: 2rem;
    }

    .testimonial-link a {
        color: #0185EA;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease, transform 0.3s ease;
        display: inline-block;
    }

    .testimonial-link a:hover {
        color: #0167B8;
        transform: scale(1.05);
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
        .testimonials-section {
            padding: 2rem 1rem;
        }

        .testimonials-section h2 {
            font-size: 1.5rem;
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
            font-size: 1.5rem;
        }
    }
</style>

<section class="testimonials-section">
    <svg class="svg-background" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path fill="#0185EA" fill-opacity="0.2" d="M0,160L48,138.7C96,117,192,75,288,90.7C384,107,480,181,576,192C672,203,768,149,864,117.3C960,85,1056,75,1152,96C1248,117,1344,171,1392,197.3L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
    </svg>
    <div class="watermark">Welcome to 247Rents</div>
    <h2>What Our Users Say</h2>
    <div class="testimonials-container">
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Ayodeji</h3>
                        <p>Lagos</p>
                    </div>
                </div>
                <div class="testimonial-text">""247Rents is reliable, professional, and always delivers beyond expectations. The best choice for event rentals!
I will recommend it to anyone I know"</div>
                <div class="stars">★★★★☆</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-info">
                        <h3>Chidera Ugwu</h3>
                        <p>Lagos</p>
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
        </div>
    </div>
</section>
<div class="flex justify-center my-6">
    <a href="/register"
     style=" font-size: 1.1rem;
        font-weight: 500;
         background: linear-gradient(90deg, #0185EA 0%, #4FD1C5 100%);
        transition: all 0.3s ease;"  class="inline-block text-white text-lg font-semibold bg-gradient-to-r from-orange-500 via-yellow-400 to-yellow-500 px-10 py-4 rounded-full shadow-md hover:shadow-xl hover:scale-105 transition-transform duration-300 ease-in-out focus:outline-none focus:ring-4 focus:ring-yellow-300">
        🚀 Get Started
    </a>
</div>

<script>
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
<script>
    const faqButtons = document.querySelectorAll('.toggle-btn');

    faqButtons.forEach(button => {
        button.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            answer.classList.toggle('hidden');

            const arrowIcon = this.querySelector('.arrow-icon');
            arrowIcon.classList.toggle('rotate-180');
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('venues-slider');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const dots = document.querySelectorAll('.pagination-dot');
        
        let currentPage = 0;
        const itemsPerPage = 4;
        const totalItems = 2;
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        
        updateSlider();
        
        prevBtn.addEventListener('click', () => {
            if (currentPage > 0) {
                currentPage--;
                updateSlider();
            }
        });
        
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages - 1) {
                currentPage++;
                updateSlider();
            }
        });
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentPage = index;
                updateSlider();
            });
        });
        
        function updateSlider() {
            const slideWidth = 197.33; 
            const offset = -currentPage * slideWidth * itemsPerPage;
            slider.style.transform = `translateX(${offset}px)`;
            
            dots.forEach((dot, index) => {
                if (index === currentPage) {
                    dot.className = 'pagination-dot w-[30px] h-[10px] bg-[#317333] rounded-[10px]';
                } else {
                    dot.className = 'pagination-dot w-[10px] h-[10px] bg-[#3173334D] rounded-full';
                }
            });
            
            prevBtn.disabled = currentPage === 0;
            nextBtn.disabled = currentPage === totalPages - 1;
            
            if (prevBtn.disabled) {
                prevBtn.classList.add('opacity-50');
            } else {
                prevBtn.classList.remove('opacity-50');
            }
            
            if (nextBtn.disabled) {
                nextBtn.classList.add('opacity-50');
            } else {
                nextBtn.classList.remove('opacity-50');
            }
        }
    });
</script>
<script>
    const backToTopBtn = document.getElementById('backToTopBtn');
    const navbar = document.getElementById('navbar');
  
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.remove('hidden');
            backToTopBtn.classList.add('visible');
            navbar.classList.add('sticky', 'bg-[#03281F]');
            navbar.classList.remove('absolute');
        } else {
            backToTopBtn.classList.remove('visible');
            backToTopBtn.classList.add('hidden');
            navbar.classList.remove('sticky', 'bg-[#03281F]');
            navbar.classList.add('absolute');
        }
    });
    
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.getElementById('feedbackForm').addEventListener('submit', function (e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    axios.post('{{ route('feedback.store') }}', formData)
        .then(function (response) {
            if (response.data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Thank you!',
                    text: response.data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                form.reset();
            }
        })
        .catch(function (error) {
            console.log(error.response); // See exact error here
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: error.response?.data?.message || 'Something went wrong. Please try again.',
            });
        });
});
</script>

@endsection