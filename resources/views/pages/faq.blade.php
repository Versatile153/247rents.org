@extends("layouts.app")

@section("content")
    <!-- Hero Section -->
    <style>
        body {
            color: #0185EA !important;
        }
    </style>
    <section class="bg-white py-16 px-6 sm:px-8 lg:px-12" style="padding-top:4rem;">
        <div class="container mx-auto" style="margin-top:6rem;">
            <div class="text-center mb-10">
                <h1 class="text-3xl sm:text-4xl font-bold text-[#0185EA] mb-4" style="color:#0185EA;">Frequently Asked Questions</h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Find answers to common questions about 247Rents and the booking process. Need more help? Reach out to our team!</p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="bg-white py-12 px-6 sm:px-8 lg:px-12">
        <div class="container mx-auto max-w-4xl">
            <!-- SweetAlert2 for Session Messages -->
            @if (session('status') || session('success') || session('error'))
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        @if (session('status'))
                            Swal.fire({
                                icon: 'info',
                                title: 'Action Required',
                                text: '{{ session('status') }}',
                                confirmButtonColor: '#0185EA',
                                confirmButtonText: 'OK'
                            });
                        @elseif (session('success'))
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: '{{ session('success') }}',
                                confirmButtonColor: '#0185EA',
                                confirmButtonText: 'OK'
                            });
                        @elseif (session('error'))
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: '{{ session('error') }}',
                                confirmButtonColor: '#0185EA',
                                confirmButtonText: 'OK'
                            });
                        @endif
                    });
                </script>
            @endif

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-1">
                        <h3 class="text-lg font-semibold text-[#000034]">What is 247Rents?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-1" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>247Rents is a technology-driven event rental platform that connects event planners with a wide range of high-quality rental items—everything from furniture and décor to lighting, tableware, and more—all in one convenient place.</p>
                    </div>
                </div>
                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-2">
                        <h3 class="text-lg font-semibold text-[#000034]">Who can use your platform?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-2" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>Our platform is designed for event planners, corporate clients, and individuals organizing events of any size or type. Whether you're planning a wedding, conference, or private celebration, you’re welcome to use our services.</p>
                    </div>
                </div>
                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-3">
                        <h3 class="text-lg font-semibold text-[#000034]">What kind of items can I rent?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-3" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>Offer a diverse selection of rental items, including but not limited to:</p>
                        <ul class="list-disc pl-5 mt-2">
                            <li>Furniture (tables, chairs, lounges)</li>
                            <li>Tableware (plates, glasses, cutlery)</li>
                            <li>Linens & fabrics</li>
                            <li>Lighting & audio-visual equipment</li>
                            <li>Décor & floral accessories</li>
                            <li>Tents, staging, and more.</li>
                        </ul>
                    </div>
                </div>
                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-4">
                        <h3 class="text-lg font-semibold text-[#000034]">How does the rental process work?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-4" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>
                            1. Browse: Search or filter items based on your event needs.<br>
                            2. Select: Add desired items to your cart or wishlist.<br>
                            3. Book: Choose dates, review availability, and confirm your rental.<br>
                            4. Delivery & Pickup: Items are delivered to your event location and picked up afterward, hassle-free.
                        </p>
                    </div>
                </div>
                <!-- FAQ Item 5 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-5">
                        <h3 class="text-lg font-semibold text-[#000034]">Do you provide delivery and setup services?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-5" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>Yes. We offer delivery, setup, and pickup services. Fees may vary depending on location, item type, and timing. Details are provided at checkout.</p>
                    </div>
                </div>
                <!-- FAQ Item 6 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-6">
                        <h3 class="text-lg font-semibold text-[#000034]">How far in advance should I place my order?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-6" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>We recommend booking at least 2–4 days in advance to ensure item availability, and 1–4 weeks during peak event seasons. However, last-minute rentals may be accommodated depending on stock and logistics.</p>
                    </div>
                </div>
                <!-- FAQ Item 7 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-7">
                        <h3 class="text-lg font-semibold text-[#000034]">What happens if an item is damaged during my event?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-7" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>We understand that accidents happen. Our rental agreement includes terms for damages. We encourage all clients to review these terms before confirming their order.</p>
                    </div>
                </div>
                <!-- FAQ Item 8 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-8">
                        <h3 class="text-lg font-semibold text-[#000034]">Can I cancel or modify my rental order?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-8" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>Orders can be modified or canceled within the time frame outlined in our cancellation policy. Fees may apply depending on how close the change is to the event date.</p>
                    </div>
                </div>
                <!-- FAQ Item 9 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 faq-toggle" aria-expanded="false" aria-controls="faq-9">
                        <h3 class="text-lg font-semibold text-[#000034]">Is there a minimum rental amount?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-9" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>Minimum rental requirements may apply based on your location and type of event. These details will be clearly stated during the booking process.</p>
                    </div>
                </div>
                <!-- FAQ Item 10 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-10">
                        <h3 class="text-lg font-semibold text-[#000034]">How do I contact support?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-10" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>You can reach our support team by emailing <a href="mailto:247Rentsbooking@gmail.com" class="text-[#0185EA] hover:underline">247Rentsbooking@gmail.com</a>. Phone support is <a href="tel:+2347069921621" style="
  display: inline-block;
  padding: 10px 20px;
  background-color: #007BFF;
  color: #fff;
  font-size: 16px;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
">
  📞 Call Support: +2347069921621
</a>
</p>
                    </div>
                </div>
                <!-- FAQ Item 11 -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200">
                    <button class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-all duration-200 faq-toggle" aria-expanded="false" aria-controls="faq-11">
                        <h3 class="text-lg font-semibold text-[#000034]">How do I get started?</h3>
                        <i class="fas fa-chevron-down text-[#0185EA] transition-transform duration-200"></i>
                    </button>
                    <div id="faq-11" class="hidden p-6 pt-0 text-gray-600 text-base" aria-hidden="true">
                        <p>Simply sign up for a free account on our website, browse our catalog, and start building your rental list. Our team is also available to assist with custom requests or recommendations.</p>
                    </div>
                </div>
            </div>

            <!-- Still Have Questions -->
            <div class="mt-10 text-center">
                <h3 class="text-xl font-semibold text-[#000034] mb-4">Still Have Questions?</h3>
                <p class="text-lg text-gray-600 mb-6">Our team is here to help. Reach out for personalized assistance.</p>
                <a href="/contact" class="bg-[#0185EA] text-white px-6 py-3 rounded-full font-medium hover:bg-[#0167C0] transition-all duration-300 ease-in-out" style="background:#0185EA !important;">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-white py-12 px-6 sm:px-8 lg:px-12">
        <div class="container mx-auto bg-[#0185EA] text-white py-10 px-6 rounded-2xl">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-2xl sm:text-3xl font-bold mb-4" style="color:#0185EA;">Ready to Plan Your Event?</h2>
                <p class="text-lg mb-6" style="color:#0185EA;">With your questions answered, start renting from us and make your event unforgettable with 247Rents.</p>
                <a href="/247rents/search" class="bg-white text-[#000034] px-6 py-3 rounded-full font-medium hover:bg-gray-100 transition-all duration-300 ease-in-out" style="background:#0185EA;">Get Started</a>
            </div>
        </div>
    </section>

    <!-- Go Up Button -->
    <section class="fixed bottom-0 left-0 w-full py-2 z-50">
        <div class="relative w-full">
            <div class="flex flex-row justify-end items-end pr-0 mr-0">
                <a href="#" id="backToTopBtn" class="hidden flex items-center justify-center w-12 h-12 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-gray bg-opacity-80 hover:bg-opacity-90 transition-all duration-300 ease-in-out transform hover:scale-110 hover:shadow-lg animate-wave rounded-full ripple" 
                   aria-label="Scroll to top">
                    <i class="fas fa-arrow-up text-2xl animate-glow sm:text-lg lg:text-2xl" style="color: #FFFFFF;"></i>
                </a>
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

        // FAQ Accordion Toggle
        document.querySelectorAll('.faq-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const content = document.getElementById(button.getAttribute('aria-controls'));
                const icon = button.querySelector('i');
                const isExpanded = button.getAttribute('aria-expanded') === 'true';

                // Toggle content visibility
                content.classList.toggle('hidden');
                content.setAttribute('aria-hidden', isExpanded ? 'true' : 'false');
                
                // Toggle button state
                button.setAttribute('aria-expanded', !isExpanded);
                
                // Rotate icon
                icon.classList.toggle('rotate-180');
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