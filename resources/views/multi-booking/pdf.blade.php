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
                <p><strong>Invoice No:</strong> INV-{{ str_pad($multiBooking->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::today()->format('M j, Y') }}</p>
            </div>
        </div>

        <div class="billed-to">
            <p><strong>Billed To:</strong></p>
            <p>{{ $multiBooking->user->name ?? 'Customer' }}</p>
            <p>{{ $multiBooking->email ?? $multiBooking->user->email ?? 'N/A' }}</p>
            <p>{{ $multiBooking->phone_no ?? 'No number provided' }}</p>
            <p MSO>Address: {{ $multiBooking->address ?? 'N/A' }}</p>
            <p><strong>Delivery Location:</strong> {{ $multiBooking->delivery_location ?? 'No location provided' }}</p>
        </div>

        <table aria-describedby="invoiceTableDesc">
            <div id="invoiceTableDesc" class="sr-only">This table lists the booking details and associated fees for the multi-booking invoice.</div>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Amount (N)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalBookingPrice = 0;
                @endphp
                @foreach ($multiBooking->items as $item)
                    @php
                        $days = max(1, \Carbon\Carbon::parse($multiBooking->start_date)->diffInDays(\Carbon\Carbon::parse($multiBooking->end_date)));
                        $itemPrice = $item->price_per_day * $item->pivot->quantity * $days;
                        $totalBookingPrice += $itemPrice;
                    @endphp
                    <tr>
                        <td>
                            <strong>Item: {{ $item->name }}</strong><br>
                            Dates: {{ \Carbon\Carbon::parse($multiBooking->start_date)->format('M j, Y') }} - {{ \Carbon\Carbon::parse($multiBooking->end_date)->format('M j, Y') }}<br>
                            Item Delivery Date: {{ $multiBooking->item_delivery_date ? \Carbon\Carbon::parse($multiBooking->item_delivery_date)->format('M j, Y') : 'N/A' }}<br>
                            Event Time: {{ $multiBooking->event_start_time ? \Carbon\Carbon::parse($multiBooking->event_start_time)->format('H:i') : 'N/A' }} - {{ $multiBooking->event_end_time ? \Carbon\Carbon::parse($multiBooking->event_end_time)->format('H:i') : 'N/A' }}<br>
                            Event Purpose: {{ $multiBooking->event_purpose ?? 'N/A' }}<br>
                            Quantity: {{ $item->pivot->quantity }}<br>
                            Total Days: {{ $days }}<br>
                            Price per Day: N{{ number_format($item->price_per_day, 2) }}<br>
                            @if ($item->pivot->type)
                                Type: {{ $item->pivot->type }}<br>
                            @endif
                            @if ($item->pivot->category)
                                Category: {{ $item->pivot->category }}<br>
                            @endif
                            @if ($item->pivot->amenities_description)
                                Amenities: {{ $item->pivot->amenities_description }}<br>
                            @endif
                            @if ($item->pivot->rules)
                                Rules: {{ $item->pivot->rules }}<br>
                            @endif
                            Total Item Price: N{{ number_format($itemPrice, 2) }}
                        </td>
                        <td>{{ number_format($itemPrice, 2) }}</td>
                    </tr>
                @endforeach
                @if ($multiBooking->logistics_fee)
                    <tr>
                        <td>Logistics Fee</td>
                        <td>{{ number_format($multiBooking->logistics_fee, 2) }}</td>
                    </tr>
                @endif
                @if ($multiBooking->handling_fee)
                    <tr>
                        <td>Handling Fee</td>
                        <td>{{ number_format($multiBooking->handling_fee, 2) }}</td>
                    </tr>
                @endif
                @if ($multiBooking->caution_fee)
                    <tr>
                        <td>Caution Fee</td>
                        <td>{{ number_format($multiBooking->caution_fee, 2) }}</td>
                    </tr>
                @endif
                <tr class="total">
                    <td>Total</td>
                    <td>₦{{ number_format($totalBookingPrice + ($multiBooking->logistics_fee ?? 0) + ($multiBooking->handling_fee ?? 0) + ($multiBooking->caution_fee ?? 0), 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="currency-notice">
            <p><strong>Currency:</strong> All payments are in Naira (N).</p>
        </div>

        <div class="additional-details">
            <p><strong>Additional Details:</strong></p>
            <p>Special Requests: {{ $multiBooking->special_requests ?? 'None' }}</p>
            <p>Event Purpose: {{ $multiBooking->event_purpose ?? 'N/A' }}</p>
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