```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $title ?? '247Rents Notification' }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f3f6ff;
            color: #1e293b;
            padding: 16px;
            line-height: 1.6;
        }
        .container {
            max-width: 640px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 12px 40px rgba(0, 20, 60, 0.1);
        }
        h1 {
            color: #0185EA;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 24px;
            text-align: center;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        p {
            font-size: 16px;
            color: #1e293b;
            margin-bottom: 16px;
            font-weight: 400;
            text-align: left;
        }
        .status {
            font-weight: 600;
            color: #0185EA;
            text-transform: uppercase;
            font-size: 16px;
        }
        .details {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            padding: 20px;
            margin: 24px 0;
        }
        .details p {
            font-size: 14px;
            margin: 6px 0;
            color: #1e293b;
        }
        .details p strong {
            color: #1e293b;
            font-weight: 500;
        }
        .action-section {
            text-align: center;
            margin: 32px 0;
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(90deg, #60a5fa, #3b82f6);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            transition: background-color 0.2s ease;
            margin: 8px;
        }
        .btn:hover {
            background: #2563eb;
        }
        .whatsapp-btn {
            background: linear-gradient(90deg, #25D366, #1eb95f);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .whatsapp-btn:hover {
            background: #1eb95f;
        }
        .whatsapp-icon {
            width: 18px;
            height: 18px;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            margin-top: 32px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        .footer a {
            color: #0185EA;
            text-decoration: none;
            font-weight: 500;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            body {
                padding: 12px;
            }
            .container {
                padding: 24px;
                border-radius: 16px;
            }
            h1 {
                font-size: 24px;
                margin-bottom: 20px;
            }
            p {
                font-size: 14px;
            }
            .details {
                padding: 16px;
            }
            .details p {
                font-size: 13px;
            }
            .btn, .whatsapp-btn {
                padding: 12px 24px;
                font-size: 14px;
                width: 100%;
                text-align: center;
                margin: 6px 0;
            }
            .action-section {
                margin: 24px 0;
            }
            .footer {
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    @if(isset($booking))
        @php
            use Carbon\Carbon;
            $numberOfDays = max(1, Carbon::parse($booking->start_date)->diffInDays(Carbon::parse($booking->end_date)));
            $total_price = ($booking->price_per_day * $numberOfDays * $booking->guest_count) + 
                           ($booking->logistics_fee ?? 0) + 
                           ($booking->handling_fee ?? 0) + 
                           ($booking->caution_fee ?? 0);
        @endphp
    @endif

    <div class="container">
        <h1>{{ $title ?? '247Rents Notification' }}</h1>
        <p>{{ $greeting ?? 'Dear Customer,' }}</p>
        <p>{!! $body ?? 'Thank you for choosing 247Rents! We will get back to you soon.' !!}</p>

        @if(isset($booking) && isset($status))
            <div class="details">
                <p><strong>Booking ID:</strong> {{ $booking->id }}</p>
                <p><strong>Item:</strong> {{ $booking->item->name ?? 'N/A' }}</p>
                <p><strong>Start Date:</strong> {{ Carbon::parse($booking->start_date)->format('M j, Y') }}</p>
                <p><strong>End Date:</strong> {{ Carbon::parse($booking->end_date)->format('M j, Y') }}</p>
                <p><strong>Duration:</strong> {{ $numberOfDays }} {{ $numberOfDays === 1 ? 'day' : 'days' }}</p>
                <p><strong>Quantity:</strong> {{ $booking->guest_count }}</p>
                <p><strong>Price per Day:</strong> N{{ number_format($booking->price_per_day, 2) }}</p>
                @if($booking->delivery_location)
                    <p><strong>Delivery Location:</strong> {{ $booking->delivery_location }}</p>
                @endif
                @if($booking->logistics_fee)
                    <p><strong>Logistics Fee:</strong> N{{ number_format($booking->logistics_fee, 2) }}</p>
                @endif
                @if($booking->handling_fee)
                    <p><strong>Handling Fee:</strong> N{{ number_format($booking->handling_fee, 2) }}</p>
                @endif
                @if($booking->caution_fee)
                    <p><strong>Caution Fee:</strong> N{{ number_format($booking->caution_fee, 2) }}</p>
                @endif
                <p><strong>Total Price:</strong> N{{ number_format($total_price, 2) }}</p>
                @if($status === 'confirmed')
                    <p>Your booking is available! Please proceed with payment to secure your reservation.</p>
                @elseif($status === 'cancelled')
                    <p>Your booking has been cancelled. Please contact us if you have any questions.</p>
                @else
                    <p>Your booking is pending confirmation. We’ll notify you soon.</p>
                @endif
            </div>
        @endif

        @if(isset($cta) && !empty($cta))
            <div class="action-section">
                @foreach($cta as $button)
                    @if(isset($button['whatsapp']) && $button['whatsapp'])
                        <a href="{{ $button['url'] }}" class="btn whatsapp-btn" target="_blank" rel="noopener noreferrer">
                            <svg class="whatsapp-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12C2 14.03 2.61 15.92 3.68 17.49L2.21 21.79C2.08 22.12 2.29 22.5 2.64 22.5C2.75 22.5 2.86 22.47 2.96 22.41L7.32 20.83C8.88 21.74 10.63 22.25 12.45 22.25C17.97 22.25 22.45 17.77 22.45 12.25C22.45 6.73 17.97 2.25 12.45 2.25V2ZM12 20.25C10.35 20.25 8.79 19.73 7.47 18.81L7.25 18.66L4.23 19.77L5.37 16.82L5.21 16.59C4.22 15.22 3.7 13.63 3.7 12C3.7 7.58 7.58 3.7 12 3.7C16.42 3.7 20.3 7.58 20.3 12C20.3 16.42 16.42 20.3 12 20.3V20.25ZM16.14 14.29C15.95 14.19 15.02 13.73 14.85 13.67C14.68 13.6 14.54 13.57 14.39 13.76C14.24 13.95 13.84 14.38 13.71 14.51C13.58 14.64 13.45 14.66 13.26 14.56C13.07 14.46 12.47 14.23 11.76 13.58C11.18 13.04 10.8 12.42 10.67 12.23C10.54 12.04 10.64 11.92 10.74 11.83C10.83 11.74 10.92 11.59 10.92 11.46C10.92 11.33 10.85 11.2 10.78 11.1C10.71 11 10.28 10.57 10.12 10.41C9.97 10.26 9.81 10.23 9.66 10.23C9.51 10.23 9.36 10.23 9.21 10.28C9.06 10.33 8.66 10.49 8.29 10.88C7.92 11.27 7.73 11.89 7.73 12.52C7.73 13.15 7.94 13.75 8.33 14.25C8.72 14.75 9.44 15.64 10.34 16.34C10.79 16.69 11.21 16.99 11.59 17.24C11.97 17.49 12.34 17.67 12.69 17.81C13.04 17.95 13.37 17.98 13.66 17.88C13.95 17.78 14.53 17.47 14.88 17.08C15.23 16.69 15.23 16.39 15.33 16.29C15.43 16.19 15.33 16.39 15.33 16.29Z" fill="white"/>
                            </svg>
                            {{ $button['label'] }}
                        </a>
                    @else
                        <a href="{{ $button['url'] }}" class="btn">{{ $button['label'] }}</a>
                    @endif
                @endforeach
            </div>
        @endif

        <p style="text-align: center;">Have questions? Reply to this email or contact our <a href="{{ url('/contact') }}">support team</a>.</p>

        <div class="footer">
            <p>© {{ date('Y') }} 247Rents. All rights reserved.</p>
            <p>123 Victoria Island, Lagos, Nigeria</p>
            <p>
                <a href="{{ url('/contact') }}">Contact Us</a> | 
                <a href="{{ url('/privacy') }}">Privacy Policy</a> | 
                <a href="{{ url('/terms') }}">Terms of Service</a>
            </p>
        </div>
    </div>
</body>
</html>
```