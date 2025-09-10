@extends("layouts.app")

@section("content")
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-[#000034] to-[#0185EA] py-5 px-4 lg:px-8 overflow-hidden" style="background:#0163AE;">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80')] bg-cover bg-center"></div>
        </div>
        <div class="container mx-auto relative z-10" style="margin-top:4rem;">
            <div class="text-center mb-12">
                <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6 leading-tight">Terms & Conditions</h1>
                <p class="text-xl text-white/90 max-w-3xl mx-auto" style="color:white;">Please read these terms carefully before using our platform. By accessing or using 247Rents, you agree to be bound by these terms.</p>
                <div class="mt-8 flex justify-center gap-4">
                    <a href="#terms-content" class="bg-white text-[#000034] px-8 py-3 rounded-full font-medium hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Read Terms
                    </a>
                    <a href="/contact" class="border-2 border-white text-white px-8 py-3 rounded-full font-medium hover:bg-white/10 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Get Help
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-16 bg-white/10 backdrop-blur-sm"></div>
    </section>

    <!-- Terms Content -->
    <section id="terms-content" class="bg-white py-16 px-4 lg:px-8">
        <div class="container mx-auto max-w-4xl" style="color:#0163AE;">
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

            <!-- Welcome -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">Welcome to 247Rents</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed">These Terms and Conditions (“Terms”) govern your access to and use of our platform, services, and rental products. By using our website or services, you agree to be bound by these Terms.</p>
            </div>

            <!-- Eligibility -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">1. Eligibility</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed">To use our platform, you must be at least 16 years old and capable of entering into legally binding agreements.</p>
            </div>

            <!-- Rental Agreement -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2-12H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">2. Rental Agreement</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed mb-4">By placing a rental order, you agree to:</p>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Use rented items for the specified event purpose only.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Return all items in the same condition in which they were delivered.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Be financially responsible for any damage, loss, or theft of items during the rental period.</p>
                    </li>
                </ul>
            </div>

            <!-- Booking & Payment -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">3. Booking & Payment</h2>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">All rentals must be paid in full before delivery.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Any rental that exceeds the agreed date on booking will incur additional charge for the additional day(s).</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Prices include rental fees and also include additional charges for delivery and setup.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Service or Handling charges are also applied.</p>
                    </li>
                </ul>
            </div>

            <!-- Cancellations & Modifications -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">4. Cancellation & Modification Policy</h2>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">
    <span style="font-weight:600;">Full Refund:</span> Cancellations made within one hour of booking confirmation are eligible for a full refund.
    <br><br>
    <span style="font-weight:600;">No Refund After One Hour:</span> After the one-hour window, cancellations are non-refundable.
    <br><br>
    <span style="font-weight:600;">Quick Orders:</span> Please note that there will be no refunds for impromptu or last-minute orders.
    <br><br>
    <span style="font-weight:600;">Rebooking Option:</span> If you cancel after one hour, you may use the booking amount as credit toward rescheduling your event for another available date, subject to approval and availability.
    <br><br>
    <span style="font-weight:600;">Modifications:</span> Changes to your booking (such as time or date) are allowed but must be requested in advance and are subject to availability and approval by our team. Modifications are allowed subject to availability and approval by our team.
</p>

                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Modifications are allowed subject to availability and approval by our team.</p>
                    </li>
                </ul>
            </div>

            <!-- Delivery & Pickup -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">5. Delivery & Pickup</h2>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Delivery and pickup are scheduled based on the times you provide.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">You (or a designated person) must be present to accept delivery and verify item condition.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Additional charges may apply for inaccurate event date, or after-hours service.</p>
                    </li>
                </ul>
            </div>

            <!-- Damage, Loss, or Theft -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">6. Damage, Loss, or Theft</h2>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">You are responsible for all rented items from delivery until pickup.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Any lost, stolen, or irreparably damaged items will be charged at full replacement cost.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Partial damaged items would incur partial charges.</p>
                    </li>
                </ul>
            </div>

            <!-- Client Responsibilities -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">7. Client Responsibilities</h2>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Ensure appropriate venue access for delivery and pickup.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Use all items in accordance with intended purposes and safety guidelines.</p>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="h-2 w-2 bg-[#0185EA] rounded-full"></div>
                        </div>
                        <p class="ml-3 text-lg text-gray-600">Notify us immediately in case of issues with the rented items.</p>
                    </li>
                </ul>
            </div>

            <!-- Caution Fee -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">8. Caution Fee</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed">A Caution fee is charged on any of the rented item, to ensure safety of the items. The Caution fee is sent back immediately the items are retrieved and it’s in good condition.</p>
            </div>

            <!-- Intellectual Property -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">9. Intellectual Property</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed">All content, branding, and materials available on the 247Rents platform are the exclusive intellectual property of 247Rents. All services and listings provided through our platform are carefully curated to meet our quality standards and ensure customer satisfaction.Service execution and fulfillment may be carried out by our trusted partners under our strict supervision and standards.</p>
            </div>

            <!-- Termination of Service -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">10. Termination of Service</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed">We reserve the right to cancel or deny services to anyone who violates these Terms or engages in fraudulent or unsafe practices.</p>
            </div>

            <!-- Changes to Terms -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">11. Changes to Terms</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed">We reserve the right to update these Terms at any time. Continued use of our services constitutes acceptance of any revised Terms.</p>
            </div>

            <!-- Contact Us -->
            <div class="mb-16 p-8 bg-gray-50 rounded-xl">
                <div class="flex items-center mb-6">
                    <div class="bg-[#0185EA] text-white p-3 rounded-lg mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-[#000034]">Contact Us</h2>
                </div>
                <p class="text-lg text-gray-600 leading-relaxed mb-6">For questions or concerns regarding these Terms, please contact us at:</p>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 bg-[#0185EA]/10 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#0185EA]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600">Email</p>
                            <a href="mailto:247Rentsbooking@gmail.com" class="text-[#0185EA] hover:underline font-medium">247Rentsbooking@gmail.com</a>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 bg-[#0185EA]/10 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#0185EA]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600">Phone</p>
                            <p class="text-[#000034] font-medium">+2347069921621</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-white py-16 px-4">
        <div class="container mx-auto bg-gradient-to-r from-[#000034] to-[#0185EA] text-white py-12 px-8 rounded-2xl shadow-xl">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4" style="color:#0185EA;">Ready to Get Started?</h2>
                <p class="text-xl text-white/90 mb-8" style="color:#0185EA;">Join our growing community of event planners and bookers today.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="/register" class="bg-white text-[#000034] px-8 py-4 rounded-full font-medium hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1" style="background:#0185EA;">
                        Create Account
                    </a>
                    <a href="/247rents/search" class="border-2 border-white text-white px-8 py-4 rounded-full font-medium hover:bg-white/10 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1" style="background:#0185EA;">
                        Browse Items
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection