@extends('layouts.app')

@section('content')
    <!-- Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Inter Font CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #000034;
            --accent: #0185EA;
            --secondary: #f97316;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            position: relative;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%230185EA' fill-opacity='0.1' d='M0,160L48,144C96,128,192,96,288,96C384,96,480,128,576,144C672,160,768,160,864,144C960,128,1056,96,1152,96C1248,96,1344,128,1392,144L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
            opacity: 0.2;
        }

        body::after {
            content: '247Rents Privacy';
            position: fixed;
            bottom: 30px;
            right: 30px;
            font-size: 5rem;
            font-weight: 800;
            color: rgba(1, 133, 234, 0.05);
            z-index: -1;
            transform: rotate(-45deg);
            pointer-events: none;
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: var(--accent);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(1, 133, 234, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 52, 0.4);
        }

        .btn-secondary {
            border: 2px solid white;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .slide-in {
            animation: slideIn 0.6s ease-out forwards;
        }

        @media (max-width: 640px) {
            .btn-primary, .btn-secondary {
                padding: 0.65rem 1.5rem;
                font-size: 0.95rem;
                width: 100%;
                max-width: 300px;
            }
            body::after {
                font-size: 3rem;
                bottom: 15px;
                right: 15px;
            }
            .hero-section h1 {
                font-size: 2.5rem;
            }
            .hero-section p {
                font-size: 1rem;
            }
        }

        @media (min-width: 641px) and (max-width: 1024px) {
            .btn-primary, .btn-secondary {
                padding: 0.7rem 1.75rem;
                font-size: 1rem;
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-[var(--primary)] to-[var(--accent)] py-20 px-4 sm:px-8 lg:px-16 overflow-hidden hero-section">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://images.unsplash.com/photo-1517502884422-41eaead166d4')] bg-cover bg-center"></div>
        </div>
        <div class="container mx-auto relative z-10 mt-16">
            <div class="text-center mb-12 fade-in-up">
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" style="color:black;">Your Privacy Matters</h1>
                <p class="text-lg sm:text-xl text-white/90 max-w-3xl mx-auto">At 247Rents, we prioritize the protection of your personal information. This policy outlines our commitment to your privacy while renting items through our platform.</p>
                <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4 sm:gap-6">
                    <a href="#policy-content" class="btn-primary">Read Policy</a>
                    <a  style=" border:2px solid #0185EA;" href="/contact" class="border-2 border-white text-dark px-8 py-3 rounded-full font-medium hover:bg-white/10 transition-all duration-300 shadow-lg hover:shadow-xl" style="color:black;">Contact Us</a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-12 bg-white/10 backdrop-blur-sm"></div>
    </section>

    <!-- Privacy Policy Content -->
    <section id="policy-content" class="bg-white py-16 px-4 sm:px-8 lg:px-16">
        <div class="container mx-auto max-w-4xl">
            <!-- Introduction -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-info-circle fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">1. Introduction</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">247Rents Limited ("we," "us," or "our") operates the 247Rents platform, an item rental service in Nigeria. This Privacy Policy outlines our practices regarding the collection, use, and protection of your personal information when you visit our website, mobile app, or rent items through our services. By using our platform, you agree to the terms of this policy.</p>
            </div>

            <!-- Data We Collect -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-database fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">2. Data We Collect</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-4">We collect the following types of information:</p>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-base sm:text-lg text-gray-600"><strong class="text-[var(--primary)]">Personal Information:</strong> Name, email address, phone number, billing details, and account credentials when you register or rent an item.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-base sm:text-lg text-gray-600"><strong class="text-[var(--primary)]">Item Information:</strong> Details provided by item owners, such as item name, description, photos, and pricing.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-base sm:text-lg text-gray-600"><strong class="text-[var(--primary)]">Usage Data:</strong> Information about how you interact with our platform, including IP address, browser type, pages visited, and search queries.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-base sm:text-lg text-gray-600"><strong class="text-[var(--primary)]">Cookies:</strong> We use cookies and similar technologies to enhance your experience and analyze site performance. You can manage cookie preferences in your browser settings.</p>
                    </li>
                </ul>
            </div>

            <!-- How We Use Your Data -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-cogs fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">3. How We Use Your Data</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-4">We use your information to:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="font-medium text-[var(--primary)] mb-2">Service Provision</h3>
                        <p class="text-gray-600 text-sm sm:text-base">Provide and improve our services, including processing rentals and managing item listings.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="font-medium text-[var(--primary)] mb-2">Communication</h3>
                        <p class="text-gray-600 text-sm sm:text-base">Contact you about your account, rentals, or inquiries.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="font-medium text-[var(--primary)] mb-2">Personalization</h3>
                        <p class="text-gray-600 text-sm sm:text-base">Tailor your experience with item recommendations.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="font-medium text-[var(--primary)] mb-2">Legal Compliance</h3>
                        <p class="text-gray-600 text-sm sm:text-base">Meet obligations under Nigerian law, including the NDPR.</p>
                    </div>
                </div>
            </div>

            <!-- Data Sharing -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">4. Data Sharing</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-4">We may share your information with:</p>
                <div class="space-y-4">
                    <div class="flex items-start p-4 bg-white rounded-lg shadow-sm">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-5 w-5 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                            </div>
                        </div>
                        <div class="ml-3">
                            <h3 class="font-medium text-[var(--primary)]">Item Owners</h3>
                            <p class="text-gray-600 text-sm sm:text-base">To facilitate rentals, we share relevant rental details with item owners.</p>
                        </div>
                    </div>
                    <div class="flex items-start p-4 bg-white rounded-lg shadow-sm">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-5 w-5 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                            </div>
                        </div>
                        <div class="ml-3">
                            <h3 class="font-medium text-[var(--primary)]">Service Providers</h3>
                            <p class="text-gray-600 text-sm sm:text-base">Third-party vendors (e.g., payment processors) who assist in operating our platform.</p>
                        </div>
                    </div>
                    <div class="flex items-start p-4 bg-white rounded-lg shadow-sm">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-5 w-5 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <div class="h-2 w-2 bg-[var(--accent)] rounded-full"></div>
                            </div>
                        </div>
                        <div class="ml-3">
                            <h3 class="font-medium text-[var(--primary)]">Legal Authorities</h3>
                            <p class="text-gray-600 text-sm sm:text-base">When required by law or to protect our rights and safety.</p>
                        </div>
                    </div>
                </div>
                <p class="mt-4 text-base sm:text-lg text-gray-600 leading-relaxed">We do not sell your personal information to third parties.</p>
            </div>

            <!-- Data Security -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-lock fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">5. Data Security</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">We implement industry-standard security measures, including encryption and secure servers, to protect your data. However, no online platform is completely secure, and we encourage you to use strong passwords and safeguard your account details.</p>
            </div>

            <!-- Your Rights -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-user-shield fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">6. Your Rights</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-4">Under the NDPR, you have the right to:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center p-3 bg-white rounded-lg">
                        <div class="flex-shrink-0 mr-3">
                            <div class="h-8 w-8 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm sm:text-base">Access your personal data we hold</p>
                    </div>
                    <div class="flex items-center p-3 bg-white rounded-lg">
                        <div class="flex-shrink-0 mr-3">
                            <div class="h-8 w-8 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm sm:text-base">Request corrections to inaccurate data</p>
                    </div>
                    <div class="flex items-center p-3 bg-white rounded-lg">
                        <div class="flex-shrink-0 mr-3">
                            <div class="h-8 w-8 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm sm:text-base">Request deletion of your data</p>
                    </div>
                    <div class="flex items-center p-3 bg-white rounded-lg">
                        <div class="flex-shrink-0 mr-3">
                            <div class="h-8 w-8 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm sm:text-base">Withdraw consent for data processing</p>
                    </div>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">To exercise these rights, contact us at <a href="mailto:247Rentsbooking@gmail.com" class="text-[var(--accent)] hover:underline font-medium">247Rentsbooking@gmail.com</a>.</p>
            </div>

            <!-- Cookies -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-cookie-bite fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">7. Cookies</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">We use cookies to improve your browsing experience, analyze traffic, and deliver personalized content. You can disable cookies in your browser, but this may limit some platform features.</p>
            </div>

            <!-- Third-Party Links -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-link fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">8. Third-Party Links</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">Our platform may contain links to third-party websites (e.g., payment gateways). We are not responsible for their privacy practices and encourage you to review their policies.</p>
            </div>

            <!-- Changes to This Policy -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">9. Changes to This Policy</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">We may update this Privacy Policy to reflect changes in our practices or legal requirements. Updates will be posted on this page, and significant changes will be communicated via email or platform notifications.</p>
            </div>

            <!-- Contact Us -->
            <div class="mb-12 p-6 sm:p-8 card slide-in">
                <div class="flex items-center mb-6">
                    <div class="bg-[var(--accent)] text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-envelope fa-lg"></i>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-semibold text-[var(--primary)]">10. Contact Us</h2>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-6">For questions or concerns about this Privacy Policy, please contact us at: </p>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-envelope text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm sm:text-base">Email</p>
                            <a href="mailto:247Rentsbooking@gmail.com" class="text-[var(--accent)] hover:underline font-medium">247Rentsbooking@gmail.com</a>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-phone-alt text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm sm:text-base">Phone</p>
                            <a href="tel:+2347069921621" class="text-[var(--accent)] hover:underline font-medium">+2347069921621</a>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 bg-[var(--accent)]/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-[var(--accent)]"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm sm:text-base">Address</p>
                            <p class="text-[var(--primary)] font-medium">247Rents Limited, Lagos, Nigeria</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-white py-16 px-4 sm:px-8 lg:px-16">
        <div class="container mx-auto bg-gradient-to-r from-[var(--primary)] to-[var(--accent)] text-white py-12 px-6 sm:px-8 rounded-2xl shadow-xl">
            <div class="max-w-4xl mx-auto text-center fade-in-up">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-4" style="color:black;">Ready to Rent Your Perfect Item?</h2>
                <p style="color:black;" class="text-base sm:text-lg text-white/90 mb-8">Join thousands of satisfied users who trust 247Rents with their rental needs.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4 sm:gap-6">
                    <a href="/register" class="btn-primary">Sign Up Now</a>
                    <a href="/contact" class="border-2 border-white text-white px-8 py-3 rounded-full font-medium hover:bg-white/10 transition-all duration-300 shadow-lg hover:shadow-xl" style="color:black;border:2px solid #0185EA;">Ask Questions</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <a href="#" id="backToTopBtn" class="hidden flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 bg-[var(--accent)] hover:bg-[var(--primary)] text-white rounded-full shadow-xl transition-all duration-300 transform hover:scale-110">
            <i class="fas fa-arrow-up fa-lg"></i>
        </a>
    </div>

    <!-- JavaScript -->
    <script>
        // Scroll-to-top button visibility
        const backToTopBtn = document.getElementById('backToTopBtn');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.remove('hidden');
            } else {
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

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
@endsection