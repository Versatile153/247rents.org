@extends("layouts.app")
@section('title', 'About Us')
@section("content")
    <!-- Hero Section -->
<!-- About 247Rents Section -->
<section class="relative h-[400px] sm:h-[500px] lg:h-[600px] flex items-end pt-8 sm:pt-12 lg:pt-16 pb-6 sm:pb-8 lg:pb-10">
    <div class="absolute inset-0">
        <img src="https://img.freepik.com/premium-photo/about-us-information-info-company-presentation-internet-blue-computer-keyboard_770123-7082.jpg?semt=ais_hybrid&w=740" alt="About 247Rents - Event Equipment Rental" class="w-full h-full object-cover bg-center" style="filter: brightness(50%);">
        <!-- Fully opaque overlay -->
        <div class="absolute inset-0 bg-black/100"></div>
    </div>
    <div class="relative w-full">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center lg:text-left">
                <h1 class="text-3xl sm:text-4xl lg:text-6xl font-bold text-white mb-4 sm:mb-6 flex flex-col gap-2">
                    About 247Rents
                    <span class="text-lg sm:text-xl lg:text-2xl">Connecting Event Planners to a Large Variety of Event Equipment</span>
                </h1>
                <p class="text-base sm:text-lg text-white max-w-md sm:max-w-lg lg:max-w-2xl">We are transforming the event planning industry to be simpler, faster, and more convenient.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center sm:justify-start lg:justify-start mt-6 sm:mt-8">
                <a href="/247rents/search" style="color:black;"
                class="inline-block bg-white text-[#0185EA] font-semibold text-base sm:text-lg px-6 py-3 hover:bg-gray-200 transition duration-300 ease-in-out transform hover:scale-105 w-2/3 sm:w-auto" style="text-align:center;">
                    Check Our Store
                </a>
                <a href="/register" style="background:#0185EA;color:white;"
                   class="inline-block bg-white text-[#0185EA] font-semibold text-sm sm:text-base lg:text-lg px-4 sm:px-6 py-2 sm:py-3 hover:bg-gray-200 transition duration-300 ease-in-out transform hover:scale-105 w-full sm:w-auto text-center max-w-[75%] sm:max-w-none">
                    Sign Up
                </a>
            </div>
        </div>
    </div>
</section>

    <!-- Our Story Section -->
    <section class="bg-white py-16 px-4 lg:px-8">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-[16px] uppercase text-[#00704A] mb-4" style="color:#0185EA;">Our Story</h2>
                <h3 class="text-4xl font-bold text-[#000034] mb-6" style="color:#0185EA;">Who We Are</h3>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" style="color:#0185EA;">247Rents was born to transform the event planning experience by offering a comprehensive, technology-enabled platform that provides seamless access to a diverse range of high-quality rental items—ensuring efficiency, reliability, and excellence in every event.</p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="bg-[#0185EA] py-16 px-4 lg:px-8 text-white" style="background:#0185EA ! important;">
        <div class="container mx-auto">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Mission -->
                <div class="text-center lg:text-left">
                    <h3 class="text-3xl font-bold mb-4">Our Mission</h3>
                    <p class="text-lg leading-loose">247Rents is dedicated to transforming the event planning experience in Nigeria by connecting event planners to large variety of party items through a seamless, user-friendly platform. We make it easy to rent and book event items, manage reservations effortlessly, and planning simply.</p>
                </div>
                <!-- Vision -->
                <div class="text-center lg:text-left">
                    <h3 class="text-3xl font-bold mb-4">Our Vision</h3>
                    <p class="text-lg leading-loose">To become the leading technology-driven event rental platform, setting the standard for innovation, accessibility, and service excellence—enabling planners worldwide to bring their unique event visions to life with unmatched ease and sophistication.</p>
                </div>
            </div>
        </div>
    </section>

  <!-- Our Values Section -->
<section class="bg-white py-16 px-4 lg:px-8">
    <div class="container mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-[16px] uppercase text-[#00704A] mb-4" style="color:#0163AE;">Our Values</h2>
            <h3 class="text-4xl font-bold text-[#000034] mb-6" style="color:#0185EA;">What Drives Us</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Value 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 mb-4 text-navy-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-[#000034] mb-2" style="color:#0163AE;">Simplicity</h4>
                <p class="text-gray-600" style="color:#0163AE;">We make rentings intuitive and hassle-free for everyone.</p>
            </div>
            <!-- Value 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 mb-4 text-navy-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-[#000034] mb-2" style="color:#0163AE;">Community</h4>
                <p class="text-gray-600" style="color:#0163AE;">We connect people to create unforgettable events together.</p>
            </div>
            <!-- Value 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 mb-4 text-navy-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-[#000034] mb-2" style="color:#0163AE;">Innovation</h4>
                <p class="text-gray-600" style="color:#0163AE;">We leverage technology to redefine event planning.</p>
            </div>
        </div>
    </div>
</section>

<section class="w-full">
  <!-- Heading -->
  <div class="bg-white py-8 px-4 sm:px-6 lg:px-12 text-center">
      <h3 class="text-4xl font-bold text-[#000034] mb-6" style="color:#0185EA;">Meet Our Team</h3>
  </div>

  <!-- Full-width image -->
  <div class="w-full">
    <img src="https://i.imgur.com/1EReTuH.jpeg" alt="Team at 247Rents" class="w-full h-[300px] sm:h-[400px] md:h-[500px] object-cover">
  </div>

  <!-- Text below image -->
  <div class="px-4 sm:px-6 lg:px-12 py-10 bg-white text-center sm:text-left">
    <div class="max-w-5xl mx-auto">
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
        Simplifying Event Equipment Rentals
      </h2>
      <p class="text-base sm:text-lg text-gray-700 mb-6">
        At 247Rents, we bridge the gap between event planners and the tools they need to create unforgettable experiences. With a vast selection of event gear and a user-friendly platform, we bring convenience right to your fingertips.
      </p>
      <a href="/247rents/search" class="inline-block bg-[#0185EA] text-white font-semibold px-6 py-3 rounded-lg hover:bg-[#0167C0] transition duration-300">
        Explore Our Store
      </a>
    </div>
  </div>
</section>


<style>
    .text-navy-600 {
        color: #0185EA;
    }
</style>
    <!-- Team Section -->
<section class="bg-[#0185EA] py-16 px-4 sm:px-6 lg:px-8 text-white" style="color:black;">
    <div class="container mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-sm uppercase tracking-wider font-semibold mb-3" style="color:black;" >Our Team</h2>
            <h3 class="text-3xl sm:text-4xl font-bold mb-4" style="color:black;" >Meet the minds behind 247Rents</h3>
            <p class="text-lg text-gray-200 max-w-xl mx-auto" style="color:black;">Our passionate team is dedicated to making your events extraordinary.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Team Member 1 -->
            <div class="text-center bg-white/10 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
                <div class="relative aspect-square w-full max-w-xs mx-auto mb-4 overflow-hidden rounded-lg">
                    <img src="https://i.imgur.com/eew8nK6.jpeg" alt="George Asogwa, Founder & CEO of 247Rents" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105 rounded-lg">
                </div>
                <h4 class="text-xl sm:text-2xl font-semibold text-dark mb-1" style="color:black;">George Asogwa</h4>
                <p class="text-gray-300 text-base" style="color:black;">Founder & CEO</p>
            </div>

            <!-- Team Member 2 -->
            <div class="text-center bg-white/10 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
                <div class="relative aspect-square w-full max-w-xs mx-auto mb-4 overflow-hidden rounded-lg">
                    <img src="https://i.imgur.com/PIk07Tc.jpeg" alt="Cleophas Asogwa, Chief Technology Officer of 247Rents" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105 rounded-lg">
                </div>
                <h4 class="text-xl sm:text-2xl font-semibold text-dark mb-1" style="color:black;">Cleophas Asogwa</h4>
                <p class="text-gray-300 text-base" style="color:black;">Chief Technology Officer</p>
            </div>

            <!-- Team Member 3 -->
            <div class="text-center bg-white/10 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300">
                <div class="relative aspect-square w-full max-w-xs mx-auto mb-4 overflow-hidden rounded-lg">
                    <img src="https://i.imgur.com/1EReTuH.jpeg" alt="Thea Mendez, Event Manager at 247Rents" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105 rounded-lg">
                </div>
                <h4 class="text-xl sm:text-2xl font-semibold text-dark mb-1" style="color:black;">The team</h4>
                <p class="text-gray-300 text-base" style="color:black;">Event Coordination</p>
            </div>
        </div>
    </div>
</section>

 <!-- CTA Section - Redesigned -->
<section class="bg-white py-16 px-4">
    <div class="container mx-auto bg-gradient-to-r from-[#0163AE] to-[#0185EA] text-white py-14 px-8 rounded-2xl shadow-xl relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-0 left-0 w-full h-full opacity-10">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full -ml-24 -mb-24"></div>
        </div>
        
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h2 class="text-3xl lg:text-5xl font-bold mb-6 text-white" style="color:#0163AE;">Join the 247Rents Community</h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto" style="color:#0163AE;"> whether you are planning an event or renting an item, we are here to make it happen.  Start today!</p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a style="background:#0185EA;" href="/247rents/search" class="bg-white text-[#0163AE] px-10 py-4 rounded-full font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Get Started
                </a>space
                
                <a href="/contact" style="background:#0185EA;" class="bg-transparent border-2 border-white text-white px-10 py-4 rounded-full font-semibold hover:bg-white hover:text-[#0163AE] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Contact Us
                </a>
            </div>
            
            <p class="mt-8 text-white/80 text-sm">Trusted by 1,000+ items and event planners across Nigeria</p>
        </div>
    </div>
</section>
   

    <!-- JavaScript -->
    <script>
        // Scroll-to-top button visibility
        const backToTopBtn = document.getElementById('backToTopBtn');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.remove('hidden');
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
                backToTopBtn.classList.add('hidden');
            }
        });

        // Smooth scroll to top
        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

    <style>
        :root {
            --gray: #6B7280; /* Go Up button color */
        }
        .bg-gray { background-color: var(--gray); }
        @keyframes wave {
            0% { opacity: 0; transform: translateY(20px) rotate(-2deg); }
            50% { transform: translateY(-5px) rotate(2deg); }
            100% { opacity: 1; transform: translateY(0) rotate(0); }
        }
        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.3)); }
            50% { filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.4)); }
        }
        .animate-wave {
            animation: wave 0.6s ease-out forwards;
        }
        .animate-glow {
            animation: glow 2s ease-in-out infinite;
        }
        .ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.5s ease-in-out, height 0.5s ease-in-out, opacity 0.5s ease-in-out;
            opacity: 0;
        }
        .ripple:hover::after {
            width: 100%;
            height: 100%;
            opacity: 1;
        }
        /* Responsive adjustments for Go Up button */
        @media (max-width: 640px) {
            .bg-opacity-80 {
                background-opacity: 0.6;
            }
            .hover\:bg-opacity-90:hover {
                background-opacity: 0.75;
            }
            .text-2xl {
                font-size: 1rem;
            }
            .pr-0 {
                padding-right: 0;
            }
            .mr-0 {
                margin-right: 0;
            }
        }
        @media (min-width: 641px) and (max-width: 1024px) {
            .text-2xl {
                font-size: 1.125rem;
            }
            .py-2 {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
            .pr-0 {
                padding-right: 0;
            }
            .mr-0 {
                margin-right: 0;
            }
        }
        @media (min-width: 1025px) {
            .text-2xl {
                font-size: 1.5rem;
            }
            .pr-0 {
                padding-right: 0;
            }
            .mr-0 {
                margin-right: 0;
            }
        }
    </style>
    
@endsection