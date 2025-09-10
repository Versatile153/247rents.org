<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - 247Rents</title>
    <style>
        body {
            font-family: 'Arial', 'Helvetica', 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
            background: #fff;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #0185EA;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 1.5rem;
            color: #0185EA;
            margin: 0;
        }
        .header .invoice-details {
            text-align: right;
            font-size: 0.9rem;
        }
        .billed-to {
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .billed-to strong {
            color: #0185EA;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table th {
            background: #f4f4f4;
            color: #0185EA;
        }
        table .total {
            font-weight: bold;
            background: #f9f9f9;
        }
        .currency-notice, .additional-details, .payment-instructions {
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .currency-notice strong, .additional-details strong, .payment-instructions strong {
            color: #0185EA;
        }
        .footer {
            text-align: center;
            font-size: 0.8rem;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>247Rents</h1>
                <p>Your Event, Our Solution</p>
                <p>Lagos, Nigeria</p>
                <p>Phone: +2347069921621</p>
                <p>Email: 247Rentsbooking@gmail.com</p>
            </div>
            <div class="invoice-details">
                <p><strong>Invoice No:</strong> INV-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::today()->format('M j, Y') }}</p>
            </div>
        </div>

        <div class="billed-to">
            <p><strong>Billed To:</strong></p>
            <p>{{ $booking->user->name ?? 'Customer' }}</p>
            <p>{{ $booking->email ?? $booking->user->email ?? 'N/A' }}</p>
            <p>{{ $booking->phone_no ?? 'N/A' }}</p>
            <p>{{ $booking->address ?? 'N/A' }}</p>
            <p>{{ $booking->location }}</p>
            <p><strong>Delivery Location:</strong> {{ $booking->delivery_location ?? 'N/A' }}</p>
        </div>

        <table aria-describedby="invoiceTableDesc">
            <div id="invoiceTableDesc" class="sr-only">This table lists the booking details and associated fees for the invoice.</div>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Amount (N)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Booking: {{ $booking->name }}</strong><br>
                        Item: {{ $booking->item->name ?? 'N/A' }}<br>
                        Dates: {{ \Carbon\Carbon::parse($booking->start_date)->format('M j, Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('M j, Y') }}<br>
                        Item Delivery Date: {{ $booking->item_delivery_date ? \Carbon\Carbon::parse($booking->item_delivery_date)->format('M j, Y') : 'N/A' }}<br>
                        Event Time: {{ $booking->event_start_time ? \Carbon\Carbon::parse($booking->event_start_time)->format('H:i') : 'N/A' }} - {{ $booking->event_end_time ? \Carbon\Carbon::parse($booking->event_end_time)->format('H:i') : 'N/A' }}<br>
                        Event Purpose: {{ $booking->event_purpose ?? 'N/A' }}<br>
                        Quantity: {{ $booking->guest_count }}<br>
                        Total Days: {{ max(1, \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date))) }}<br>
                        Price per Day: N{{ number_format($booking->price_per_day, 2) }}<br>
                        Total Booking Price: N{{ number_format($booking->price_per_day * $booking->guest_count * max(1, \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date))), 2) }}
                    </td>
                    <td>{{ number_format($booking->price_per_day * $booking->guest_count * max(1, \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date))), 2) }}</td>
                </tr>
                <tr>
                    <td>Logistics Fee</td>
                    <td>{{ number_format($booking->logistics_fee ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Handling Fee</td>
                    <td>{{ number_format($booking->handling_fee ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Caution Fee</td>
                    <td>{{ number_format($booking->caution_fee ?? 0, 2) }}</td>
                </tr>
                <tr class="total">
                    <td>Total</td>
                    <td>N{{ number_format(($booking->price_per_day * $booking->guest_count * max(1, \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)))) + ($booking->logistics_fee ?? 0) + ($booking->handling_fee ?? 0) + ($booking->caution_fee ?? 0), 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="currency-notice">
            <p><strong>Currency:</strong> All payments are in Naira (N).</p>
        </div>

        <div class="additional-details">
            <p><strong>Additional Details:</strong></p>
            <p>Category: {{ $booking->category ?? 'N/A' }}</p>
            <p>Special Requests: {{ $booking->special_requests ?? 'None' }}</p>
            <p>Event Purpose: {{ $booking->event_purpose ?? 'N/A' }}</p>
        </div>

        <div class="payment-instructions">
            <p><strong>Payment Instructions:</strong></p>
            <p>Please make payment to:</p>
            <p>Bank Name: Union Bank</p>
            <p>Account Name: 247Rents</p>
            <p>Account Number: 0234001627</p>
        </div>

        <div class="footer">
            <p>Thank you for choosing 247Rents! Contact us at 247Rentsbooking@gmail.com or +2347069921621.</p>
        </div>
    </div>
</body>
</html>