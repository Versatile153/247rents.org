
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Venue Has Been Listed!</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background-color: #0167B8;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 20px 30px;
        }
        .content p {
            font-size: 16px;
            line-height: 1.6;
            margin: 10px 0;
        }
        .venue-details {
            background-color: #f1f5f9;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .venue-details p {
            margin: 5px 0;
            font-size: 14px;
        }
        .venue-details strong {
            color: #014A87;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #013660;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 25px;
            font-size: 16px;
            margin: 20px 0;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #012a4b;
        }
        .footer {
            background-color: #f1f5f9;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .footer a {
            color: #0167B8;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 10px;
            }
            .header h1 {
                font-size: 20px;
            }
            .content p {
                font-size: 14px;
            }
            .button {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Venue Listed Successfully!</h1>
        </div>
        
        <!-- Content -->
        <div class="content">
            <p>Dear {{ $user->first_name ?? 'User' }},</p>
            <p>Congratulations! Your venue has been successfully listed on our platform. We're excited to have <strong>{{ $venue->name }}</strong> available for bookings.</p>
            
            <!-- Venue Details -->
            <div class="venue-details">
                <p><strong>Venue Name:</strong> {{ $venue->name ?? 'Not specified' }}</p>
                <p><strong>Location:</strong> {{ $venue->location ?? 'Not specified' }}</p>
                <p><strong>Price Per Day:</strong> ₦{{ number_format($venue->price_per_day ?? 0) }}</p>
                <p><strong>Venue Type:</strong> {{ $venue->venue_type ?? 'Not specified' }}</p>
                <p><strong>Guest Capacity:</strong> {{ $venue->guest_capacity ?? 'Not specified' }} Guests</p>
                @if ($venue->discount)
                    <p><strong>Discount:</strong> {{ $venue->discount }}%</p>
                @endif
                <p><strong>Amenities:</strong> {{ is_array($venue->amenities) && !empty($venue->amenities) ? implode(', ', $venue->amenities) : 'None' }}</p>
                <p><strong>Additional Amenities:</strong> {{ $venue->amenities_description !== 'nil' ? $venue->amenities_description : 'None' }}</p>
                <p><strong>Availability:</strong> 
                    @if (is_array($venue->availability) && !empty($venue->availability['days']))
                        {{ implode(', ', $venue->availability['days']) }}{{ !empty($venue->availability['start_hour']) ? ' from ' . $venue->availability['start_hour'] : '' }}
                    @else
                        None
                    @endif
                </p>
                <p><strong>Rules:</strong> {{ $venue->rules ?? 'None' }}</p>
                <p><strong>Gallery Images:</strong> {{ $venue->images->count() ?? 0 }} uploaded</p>
            </div>
            
            <p>You can view or manage your listing from your dashboard.</p>
            
            <!-- CTA Button -->
            <div style="text-align: center;">
                <a href="{{ route('venues.show', $venue->slug) }}" class="button">View Your Venue</a>
            </div>
            
            <p>If you have any questions, feel free to contact our support team.</p>
            <p>Best regards,<br>The Venue Booking Team</p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>© {{ date('Y') }} Venue Booking Platform. All rights reserved.</p>
            <p><a href="{{ url('/') }}">Visit our website</a> | <a href="mailto:support@venuebooking.com">Contact Support</a></p>
        </div>
    </div>
</body>
</html>