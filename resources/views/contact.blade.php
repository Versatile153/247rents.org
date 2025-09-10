@extends("layouts.app")

@section("content")

    <style>
        body{
            color:#0185EA ! important;
        }
    </style>
    <!-- Hero Section -->
    <section class="bg-white py-16 px-6 sm:px-8 lg:px-12" style="padding-top:3rem;">
        <div class="container mx-auto" style="margin-top:6rem;">
            <div class="text-center mb-10">
                <h1 class="text-3xl sm:text-4xl font-bold text-[#000034] mb-4" style="margin-top:2rem; color:#0185EA ;">Contact 247Rents</h1>
                <p class="text-lg text-gray-700 max-w-2xl mx-auto" style="color:#0163AE;">Have questions or need assistance? Reach out via the form, phone, email, or WhatsApp, and let’s make your event planning seamless.</p>
            </div>
        </div>
    </section>

    <!-- Contact Form & Details Section -->
    <section class="bg-white py-12 px-6 sm:px-8 lg:px-12">
        <div class="container mx-auto max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Contact Form -->
                <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200">
                    <h2 class="text-xl font-semibold text-[#000034] mb-4" style="color:#0163AE;">Send Us a Message</h2>
                    <form  method="POST" id="contactForm" class="space-y-4" style="color:#0163AE;">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700" style="color:#0163AE;">Full Name</label>
                            <input type="text" id="name" name="name" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-[#0185EA] focus:border-[#0185EA] transition-all duration-200" placeholder="Enter your name" />
                            <span class="text-red-600 text-sm hidden" id="nameError" style="color:#0163AE;">Name is required</span>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700" style="color:#0163AE;">Email Address</label>
                            <input type="email" id="email" name="email" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-[#0185EA] focus:border-[#0185EA] transition-all duration-200" placeholder="you@example.com" />
                            <span class="text-red-600 text-sm hidden" id="emailError" style="color:#0163AE;">Valid email is required</span>
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="mt-1 w-full p-3 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-[#0185EA] focus:border-[#0185EA] transition-all duration-200" placeholder="+234 123 456 7890" />
                            <span class="text-red-600 text-sm hidden" id="phoneError" style="color:#0163AE;">Valid phone number is required</span>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                            <input type="text" id="subject" name="subject" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-[#0185EA] focus:border-[#0185EA] transition-all duration-200" placeholder="Your inquiry" />
                            <span class="text-red-600 text-sm hidden" id="subjectError" style="color:#0163AE;">Subject is required</span>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700" style="color:#0163AE;">Message</label>
                            <textarea id="message" name="message" required rows="4" class="mt-1 w-full p-3 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-[#0185EA] focus:border-[#0185EA] transition-all duration-200" placeholder="How can we help you?"></textarea>
                            <span class="text-red-600 text-sm hidden" id="messageError" style="color:#0163AE;">Message is required</span>
                        </div>
                        <div>
                            <button type="submit" class="w-full bg-[#0185EA] text-white py-3 px-6 rounded-full font-medium hover:bg-[#0167C0] transition-all duration-300 ease-in-out" style="background:#0185EA ; color:white;">Send Message</button>
                        </div>
                    </form>
                </div>

                <!-- Contact Details & Map -->
                <div class="space-y-6">
                    <!-- Contact Details -->
                    <div>
                        <h2 class="text-xl font-semibold text-[#000034] mb-4" style="color:#0163AE;">Contact Information</h2>
                        <ul class="space-y-3 text-lg text-gray-600" style="color:#0163AE ! important;">
                            <li class="flex items-center">
                                <i class="fas fa-envelope text-[#0185EA] mr-2"></i>
                                <a href="mailto:247Rentsbooking@gmail.com" class="hover:text-[#0185EA] transition-all duration-200">247Rentsbooking@gmail.com </a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-phone-alt text-[#0185EA] mr-2"></i>
                                <a href="tel:+2347069921621" class="hover:text-[#0185EA] transition-all duration-200">+2347069921621</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fab fa-whatsapp text-[#0185EA] mr-2"></i>
                                <a href="https://wa.me/2347069921621" target="_blank" class="hover:text-[#0185EA] transition-all duration-200">WhatsApp Us</a>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-map-marker-alt text-[#0185EA] mr-2 mt-1"></i>
                                <span>247Rents Limited, 123 Victoria Island, Lagos, Nigeria</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Social Media -->
                    <div>
                        <h2 class="text-xl font-semibold text-[#000034] mb-4">Follow Us</h2>
                        <div class="flex space-x-4">
                            <a href="https://x.com/247rents" target="_blank" class="text-[#0185EA] hover:text-[#0167C0] transition-all duration-200">
                                <i class="fab fa-x-twitter text-2xl"></i>
                            </a>
                            <a href="https://www.instagram.com/247_rents?igsh=aXpoMXljeHVsNXdy" target="_blank" class="text-[#0185EA] hover:text-[#0167C0] transition-all duration-200">
                                <i class="fab fa-instagram text-2xl"></i>
                            </a>
                            <a href="https://www.facebook.com/profile.php?id=61576231247481&mibextid=ZbWKwL" target="_blank" class="text-[#0185EA] hover:text-[#0167C0] transition-all duration-200">
                                <i class="fab fa-facebook-f text-2xl"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Map -->
                    <div>
                        <h2 class="text-xl font-semibold text-[#000034] mb-4">Our Office</h2>
                        <div class="rounded-2xl overflow-hidden shadow-md">
                            <img src="https://www.venueri.com/assets/images/Lagos.webp" alt="Map of 247Rents Office" class="w-full h-60 object-cover" />
                            <!-- Optional: Google Maps iframe -->
                            <!-- <iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="240" style="border:0;" allowfullscreen="" loading="lazy"></iframe> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-white py-12 px-6 sm:px-8 lg:px-12" style="color:#0163AE!important;">
        <div class="container mx-auto bg-[#0185EA] text-white py-10 px-6 rounded-2xl">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-2xl sm:text-3xl font-bold mb-4" style="color:#0163AE!important;">Plan Your Next Event with 247Rents</h2>
                <p class="text-lg mb-6" style="color:#0163AE!important;" >Get in touch or start browsing items to make your event unforgettable. We’re here to help every step of the way.</p>
                <a href="/login" class="bg-white text-[#000034] px-6 py-3 rounded-full font-medium hover:bg-gray-100 transition-all duration-300 ease-in-out" style="background:#0185EA ;!important; color:white;">Start Exploring</a>
            </div>
        </div>
    </section>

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
 <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent reload

        let isValid = true;

        // Reset error messages
        document.querySelectorAll('.text-red-600').forEach(el => el.classList.add('hidden'));

        // Validate Name
        const name = document.getElementById('name').value.trim();
        if (!name) {
            document.getElementById('nameError').classList.remove('hidden');
            isValid = false;
        }

        // Validate Email
        const email = document.getElementById('email').value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            document.getElementById('emailError').classList.remove('hidden');
            isValid = false;
        }

        // Validate Phone (optional)
        const phone = document.getElementById('phone').value.trim();
        const phoneRegex = /^\+?\d{10,14}$/;
        if (phone && !phoneRegex.test(phone.replace(/\s/g, ''))) {
            document.getElementById('phoneError').classList.remove('hidden');
            isValid = false;
        }

        // Validate Subject
        const subject = document.getElementById('subject').value.trim();
        if (!subject) {
            document.getElementById('subjectError').classList.remove('hidden');
            isValid = false;
        }

        // Validate Message
        const message = document.getElementById('message').value.trim();
        if (!message) {
            document.getElementById('messageError').classList.remove('hidden');
            isValid = false;
        }

        // If all fields pass validation, submit using Axios
        if (isValid) {
            const form = e.target;
            const formData = new FormData(form);

            axios.post('/contact', formData)
                .then(function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Message Sent!',
                        text: response.data.success,
                    });

                    form.reset();
                })
                .catch(function (error) {
                    if (error.response && error.response.status === 422) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please fill all required fields correctly.',
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong. Please try again later.',
                        });
                    }
                });
        }
    });
</script>


@endsection