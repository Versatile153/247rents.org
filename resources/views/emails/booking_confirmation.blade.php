
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>Booking Confirmation</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        .email-wrapper {
            padding: 20px;
        }
        .content-wrapper {
            max-width: 600px;
            margin: 0 auto;
        }
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #ffffff;
            text-align: center;
            padding: 24px 16px;
        }
        .header img {
            max-height: 50px;
            margin-bottom: 12px;
        }
        .header h1 {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }
        .header p {
            font-size: 14px;
            margin: 4px 0 0;
            opacity: 0.9;
        }
        .item-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .content {
            padding: 24px;
        }
        .content p {
            font-size: 14px;
            color: #374151;
            line-height: 1.5;
            margin: 0 0 16px;
        }
        .content h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 12px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f9fafb;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .details-table td {
            padding: 12px;
            font-size: 14px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }
        .details-table .label {
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
            text-transform: uppercase;
            width: 30%;
            vertical-align: top;
        }
        .details-table .value {
            font-size: 14px;
            color: #374151;
        }
        .details-table i {
            color: #3b82f6;
            font-size: 16px;
            margin-right: 8px;
            vertical-align: middle;
        }
        .special-requests-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f9fafb;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .special-requests-table td {
            padding: 12px;
            font-size: 14px;
            color: #374151;
        }
        .cta-button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3b82f6;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 6px;
            text-align: center;
            transition: background-color 0.3s ease;
        }
        .cta-button:hover {
            background-color: #2563eb;
        }
        .contact-info {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            margin: 16px 0;
        }
        .contact-info a {
            color: #3b82f6;
            text-decoration: none;
        }
        .contact-info a:hover {
            text-decoration: underline;
        }
        .footer {
            background-color: #f3f4f6;
            border-top: 1px solid #e5e7eb;
            padding: 16px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
        .footer a {
            color: #3b82f6;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        @media (max-width: 640px) {
            .email-wrapper {
                padding: 16px;
            }
            .header {
                padding: 16px;
            }
            .header img {
                max-height: 40px;
            }
            .header h1 {
                font-size: 20px;
            }
            .item-image {
                height: 150px;
            }
            .content {
                padding: 16px;
            }
            .details-table td {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }
            .details-table .label {
                width: 100%;
                margin-bottom: 4px;
            }
            .details-table .value {
                margin-bottom: 12px;
            }
            .special-requests-table td {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body class="email-wrapper">
    @php
        use Carbon\Carbon;
        $numberOfDays = max(1, Carbon::parse($booking->start_date)->diffInDays(Carbon::parse($booking->end_date)));
        $total_price = ($booking->price_per_day * $numberOfDays * $booking->guest_count) +
                       ($booking->logistics_fee ?? 0) +
                       ($booking->handling_fee ?? 0) +
                       ($booking->caution_fee ?? 0);
    @endphp

    <div class="content-wrapper">
        <div class="card">
            <!-- Header -->
            <div class="header">
                <img src="https://i.imgur.com/KkdoMUs.png" alt="247Rents Logo">
                <h1>Renting Confirmation</h1>
                <p>Thank you for choosing 247Rents!</p>
            </div>

            <!-- Item Image -->
            @if ($item->image_path)
                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $booking->name }}" class="item-image">
            @else
                <img src="https://images.unsplash.com/photo-1519167758481-83f1f27d2b8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=200&q=80" alt="Item Placeholder" class="item-image">
            @endif

            <!-- Main Content -->
            <div class="content">
                <p>Dear {{ auth()->user()->name ?? 'Customer' }},</p>
                <p>We’re delighted to confirm your Rents for <strong>{{ $booking->name }}</strong>. Below are the details of your reservation.</p>

                <!-- Booking Details -->
                <h2>Booking Details</h2>
                <table class="details-table">
                    <tr>
                        <td class="label"><i class="fas fa-map-marker-alt"></i>Item</td>
                        <td class="value">{{ $booking->name }}</td>
                    </tr>
                    <tr>
                        <td class="label"><i class="fas fa-location-dot"></i>Location</td>
                        <td class="value">{{ $booking->location }}</td>
                    </tr>
                    <tr>
                        <td class="label"><i class="fas fa-calendar-alt"></i>Start Date</td>
                        <td class="value">{{ Carbon::parse($booking->start_date)->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label"><i class="fas fa-calendar-alt"></i>End Date</td>
                        <td class="value">{{ Carbon::parse($booking->end_date)->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label"><i class="fas fa-clock"></i>Duration</td>
                        <td class="value">{{ $numberOfDays }} {{ $numberOfDays === 1 ? 'day' : 'days' }}</td>
                    </tr>
                    <tr>
                        <td class="label"><i class="fas fa-users"></i>Quantity</td>
                        <td class="value">{{ $booking->guest_count }}</td>
                    </tr>
                    <tr>
                        <td class="label"><i class="fas fa-money-bill-wave"></i>Price per Day</td>
                        <td class="value">N{{ number_format($booking->price_per_day, 2) }}</td>
                    </tr>
                    @if ($booking->delivery_location)
                    <tr>
                        <td class="label"><i class="fas fa-truck"></i>Delivery Location</td>
                        <td class="value">{{ $booking->delivery_location }}</td>
                    </tr>
                    @endif
                    @if ($booking->logistics_fee)
                    <tr>
                        <td class="label"><i class="fas fa-dolly"></i>Logistics Fee</td>
                        <td class="value">N{{ number_format($booking->logistics_fee, 2) }}</td>
                    </tr>
                    @endif
                    @if ($booking->handling_fee)
                    <tr>
                        <td class="label"><i class="fas fa-hand-holding-usd"></i>Handling Fee</td>
                        <td class="value">N{{ number_format($booking->handling_fee, 2) }}</td>
                    </tr>
                    @endif
                    @if ($booking->caution_fee)
                    <tr>
                        <td class="label"><i class="fas fa-shield-alt"></i>Caution Fee</td>
                        <td class="value">N{{ number_format($booking->caution_fee, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="label"><i class="fas fa-wallet"></i>Total Booking Price</td>
                        <td class="value">N{{ number_format($total_price, 2) }}</td>
                    </tr>
                </table>

                <!-- Special Requests -->
                @if ($booking->special_requests)
                <h2>Special Requests</h2>
                <table class="special-requests-table">
                    <tr>
                        <td>{{ $booking->special_requests }}</td>
                    </tr>
                </table>
                @endif

                <!-- CTA -->
                <div style="text-align: center; margin: 24px 0;">
                    <a href="{{ route('items.show', $item->slug) }}" class="cta-button">View Item Details</a>
                </div>

                <!-- Contact Info -->
                <div class="contact-info">
                    <p>Need assistance? Contact us via 
                        <a href="https://wa.me/2347069921621" target="_blank" style="color: #3b82f6; text-decoration: none;">
                            WhatsApp
                        </a>, 
                        email <a href="mailto:247Rentsbooking@gmail.com">247Rentsbooking@gmail.com</a>, 
                        or call <a href="tel:+2347069921621">+2347069921621</a>.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p style="margin: 0 0 4px;">© {{ date('Y') }} 247Rents. All rights reserved.</p>
                <p style="margin: 0 0 4px;">123 Victoria Island, Lagos, Nigeria</p>
                <p style="margin: 0;">
                    <a href="{{ url('/privacy') }}">Privacy Policy</a> | <a href="{{ url('/terms') }}">Terms of Service</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
