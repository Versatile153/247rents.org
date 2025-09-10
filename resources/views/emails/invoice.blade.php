<p>Dear {{ $booking->user->name }},</p>
<p>Thank you for your booking with Capital Crests. Please find your invoice attached.</p>
<p>Booking ID: {{ $booking->id }}</p>
<p>Venue: {{ $booking->venue->name }}</p>
<p>Total: ₦{{ number_format($booking->total_price, 2) }}</p>
<p>Best regards,<br>Capital Crests Team</p>