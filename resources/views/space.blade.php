@extends("layouts.app")

@section("content")

    <!-- Main Section -->
    <section class="relative min-h-[60vh] sm:min-h-[80vh] flex items-center">
        <!-- Background Image -->
        <div class="absolute inset-0" style="margin-top:4rem;">
  <img src="https://i.imgur.com/zNI0dLp.jpeg" alt="Host"
     class="w-full h-full object-cover bg-center"
     style="filter: brightness(50%);">

        
            <!-- Black fade effect at the top (navbar area) and bottom -->
            <div class="absolute inset-0">
                <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black to-transparent"></div>
                <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
            </div>
        </div>
    
        <!-- Content (Left Aligned) -->
        <div class="relative text-white px-6 lg:px-12 max-w-lg" style="margin-top:7rem;">
            <h1 class="text-3xl lg:text-5xl font-extrabold mb-4">Earn money as a 247Rents space host</h1>
            <p class="text-lg lg:text-xl mb-12">
                Join thousands of hosts renting their space for meetings, events, and film and photo shoots.
            </p>
            <a href="/register" class="mt-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-full shadow-lg" style="background:#0163AE;color:white;">
                List Your Space
            </a>
        </div>
    </section>

    <!-- Section 1: Community -->
    <section class="bg-white py-12">
        <div class="container mx-auto max-w-6xl px-4 sm:px-6">
            <div class="text-center mb-10" >
                <h2 class="text-xs uppercase text-gray-500 font-semibold mb-2">Our Community</h2>
                <h3 class="text-3xl font-bold text-gray-800 mb-4">Partner with 247Rents and Maximize Your Space's Potential</h3>
                <p class="text-gray-600">Join a thriving network of venue owners leveraging 247Rents to connect with clients, boost bookings, and make the most of their unique spaces.</p>
            </div>
     
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="border rounded-lg p-6 bg-emerald-50 h-full" style="background:#0163AE;color:white; ! important">
                    <p class="text-gray-600 mb-2 pb-2 border-b border-gray-200" style="color:white ! important;">Spaces Listed</p>
                    <h4 class="text-2xl font-bold text-gray-800 mb-2" style="color:white ! important;">500+</h4>
                    <p class="text-gray-600 mt-2" style="color:white ! important;">Hundreds of spaces, from small studios to grand halls, are listed on 247Rents.</p>
                </div>
     
                <div class="border rounded-lg p-6 bg-emerald-50 h-full" style="background:#0163AE;color:white;">
                    <p class="text-gray-600 mb-2 pb-2 border-b border-gray-200" style="color:white ! important;">Revenue Growth</p>
                    <h4 class="text-2xl font-bold text-gray-800 mb-2" style="color:white ! important;">2x</h4>
                    <p class="text-gray-600 mt-2" style="color:white ! important;">Venue owners report significant growth in their revenue since joining our platform.</p>
                </div>
     
                <div class="border rounded-lg p-6 bg-emerald-50 h-full" style="background:#0163AE;color:white;">
                    <p class="text-gray-600 mb-2 pb-2 border-b border-gray-200" style="color:white ! important;">Positive Reviews</p>
                    <h4 class="text-2xl font-bold text-gray-800 mb-2" style="color:white ! important;">95% ratings</h4>
                    <p class="text-gray-600 mt-2" style="color:white ! important;">Our community loves the easy booking experience 247Rents offers.</p>
                </div>
     
                <div class="border rounded-lg p-6 bg-emerald-50 h-full" style="background:#0163AE;color:white;">
                    <p class="text-gray-600 mb-2 pb-2 border-b border-gray-200" style="color:white ! important;">Bookings per Month</p>
                    <h4 class="text-2xl font-bold text-gray-800 mb-2" style="color:white ! important;">11,000+</h4>
                    <p class="text-gray-600 mt-2" style="color:white ! important;">Hosts experience a steady increase in bookings, keeping their venues in demand.</p>
                </div>
     
                <div class="border rounded-lg p-6 bg-emerald-50 h-full" style="background:#0163AE;color:white;">
                    <p class="text-gray-600 mb-2 pb-2 border-b border-gray-200" style="color:white ! important;">Global Reach</p>
                    <h4 class="text-2xl font-bold text-gray-800 mb-2" style="color:white ! important;">50+ Countries</h4>
                    <p class="text-gray-600 mt-2" style="color:white ! important;">247Rents connects your space with clients from all over the world.</p>
                </div>
     
                <div class="border rounded-lg p-6 bg-emerald-50 h-full" style="background:#0163AE;color:white;">
                    <p class="text-gray-600 mb-2 pb-2 border-b border-gray-200" style="color:white ! important;">Customer Support</p>
                    <h4 class="text-2xl font-bold text-gray-800 mb-2" style="color:white ! important;">24/7</h4>
                    <p class="text-gray-600 mt-2" style="color:white ! important;">Dedicated support for all venue owners, ensuring smooth operations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-12 bg-emerald-900 text-white" style="background:#0185EA;">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-sm mb-2">HOW IT WORKS</h2>
                <p class="text-2xl font-semibold">Hosting Made Easy</p>
                <p class="text-emerald-100">Effortlessly List, Showcase, and Earn from Your Venue</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mt-10">
                <div class="bg-emerald-800/50 p-6 rounded-lg">
                    <div class="w-12 h-12 mb-4">
                        <svg class="w-full h-full text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Create Your Listing</h3>
                    <p class="text-emerald-100">Set up your profile, list out places and pricing, post photos, and unique amenities to attract the right clients.</p>
                </div>

                <div class="bg-emerald-800/50 p-6 rounded-lg">
                    <div class="w-12 h-12 mb-4">
                        <svg class="w-full h-full text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Publish and Go Live</h3>
                    <p class="text-emerald-100">Make your venue visible to thousands of users. Once published, your listing will appear in search results for clients seeking venues like yours.</p>
                </div>

                <div class="bg-emerald-800/50 p-6 rounded-lg">
                    <div class="w-12 h-12 mb-4">
                        <svg class="w-full h-full text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Manage Bookings</h3>
                    <p class="text-emerald-100">Accept bookings, handle inquiries, confirm reservations, communicate with customers, and track your earnings effortlessly.</p>
                </div>
            </div>
        </div>
    </section>
<section id="faq" class="py-16 px-6 bg-white">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-2xl font-bold mb-8 text-center">Frequently Asked Questions</h2>

        <div class="space-y-4">
            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">What is 247Rents?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>247Rents is an online venue booking platform that simplifies the process of finding and reserving event spaces. We connect venue owners with potential customers looking for event halls, conference rooms, outdoor spaces, and more.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">How does 247Rents benefit me as a host?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>As a 247Rents host, you can enjoy a range of benefits, including:
                        <ul class="list-disc pl-5">
                            <li>Increased visibility for your venue.</li>
                            <li>Hassle-free booking management.</li>
                            <li>Secure and guaranteed payments.</li>
                            <li>A streamlined way to attract more clients without additional marketing efforts.</li>
                        </ul>
                    </p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">How do I list my venue on 247Rents?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>
                        <ul class="list-disc pl-5">
                            <li>Sign up on 247Rents as a host.</li>
                            <li>Fill in your venue details, including location, capacity, pricing, and available amenities.</li>
                            <li>Upload high-quality photos of your venue.</li>
                            <li>Submit your listing for approval.</li>
                        </ul>
                    </p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">Is there a cost to list my venue on 247Rents?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>No, listing your venue on 247Rents is completely free. We only charge a 10% commission on successful bookings made through the platform.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">Can I list multiple venues?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>Yes! You can list as many venues as you own, provided each listing meets our requirements.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">How will I receive booking requests?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>Once a customer selects your venue and submits a booking request, you will receive a notification via email and your 247Rents dashboard.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">How do payments work?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>
                        <ul class="list-disc pl-5">
                            <li>Customers pay directly through 247Rents when booking your venue.</li>
                            <li>Payments are securely processed, and your earnings (minus our commission) will be transferred to your preferred bank account within 24 hours after booking is confirmed.</li>
                        </ul>
                    </p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">Can I accept or decline bookings?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>Yes, as a host, you have control over which bookings to accept or decline. However, we encourage timely responses to avoid missed opportunities.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">What happens if a customer cancels a booking?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>Our cancellation policy ensures fairness to both hosts and customers. The cancellation terms (refunds, penalties, etc.) will be displayed on your venue listing for transparency.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">Can I update my venue details after listing?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>Yes, you can modify pricing, availability, amenities, and other details anytime through your 247Rents dashboard.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">What if my venue is temporarily unavailable?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>You can mark your venue as “Unavailable” in your dashboard to prevent new bookings during that period.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">How do I improve my venue’s visibility and bookings?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>
                        <ul class="list-disc pl-5">
                            <li>Upload high-quality images of your venue.</li>
                            <li>Provide detailed and accurate descriptions.</li>
                            <li>Offer competitive pricing.</li>
                            <li>Maintain excellent customer service and positive reviews.</li>
                        </ul>
                    </p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">What if I face issues with a booking?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>Our support team is available to assist with any booking disputes, customer issues, or technical problems. Simply contact us through our support page or email.</p>
                </div>
            </div>

            <div class="border rounded-lg">
                <button class="flex justify-between items-center w-full p-4 text-left toggle-btn">
                    <span class="font-medium">How do I contact 247Rents for help?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="answer p-4 hidden">
                    <p>You can reach us at:
                        📧 Email: support@247rents.com
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // FAQ toggle functionality
        const faqButtons = document.querySelectorAll('.toggle-btn');
        faqButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Close all other answers
                faqButtons.forEach(btn => {
                    if (btn !== this) {
                        const otherAnswer = btn.nextElementSibling;
                        const otherArrow = btn.querySelector('.arrow-icon');
                        otherAnswer.classList.add('hidden');
                        otherArrow.classList.remove('rotate-180');
                    }
                });

                // Toggle the clicked answer
                const answer = this.nextElementSibling;
                const arrowIcon = this.querySelector('.arrow-icon');
                answer.classList.toggle('hidden');
                arrowIcon.classList.toggle('rotate-180');
            });
        });
    </script>
</section>
    <!-- CTA Section -->
    <section class="bg-white text-emerald-900 py-16 px-8 rounded-lg" >
        <div class="bg-emerald-900 text-white py-16 px-6 rounded-2xl" style="background:#0185EA;">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-6">
                    <img class="w-8 h-10 mx-auto" src="https://i.imgur.com/75KswUy.png" alt="247Rents Logo">
                </div>
                <h1 class="text-3xl font-bold mb-4">Become a 247Rents Host Today!</h1>
                <p class="mb-8 text-lg">Join our mission to connect venue owners across Nigeria. Refer, onboard, and earn exciting rewards as part of our growing community.</p>
                <a href="https://host.247rents.com/register">
                    <button class="bg-white text-emerald-900 px-8 py-3 rounded-full font-medium hover:bg-gray-100 transition-colors">
                        Get Started
                    </button>
                </a>
            </div>
        </div>
    </section>

@endsection