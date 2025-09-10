<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; color: #2c3e50; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { max-width: 150px; }
        .invoice-details { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        .table th { background-color: #f3f4f6; }
        .footer { border-top: 2px solid #3498db; padding-top: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="text-2xl font-bold">Invoice #{{ $invoice_number }}</h1>
            <p class="text-sm">Issue Date: {{ $issue_date }}</p>
        </div>

        <div class="invoice-details">
            <div>
                <h3 class="text-lg font-semibold">Billed To:</h3>
                <p>{{ $user->name }}</p>
                <p>{{ $user->email }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold">From:</h3>
                <p>247Rents</p>
                <p>support@247rents.org</p>
            </div>
        </div>

        <h3 class="text-lg font-semibold mb-4">Booking Details</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Venue</td>
                    <td>{{ $venue->name }}</td>
                </tr>
                <tr>
                    <td>Location</td>
                    <td>{{ $venue->location }}</td>
                </tr>
                <tr>
                    <td>Start Date</td>
                    <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('F j, Y') }}</td>
                </tr>
                <tr>
                    <td>End Date</td>
                    <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('F j, Y') }}</td>
                </tr>
                <tr>
                    <td>Guest Count</td>
                    <td>{{ $booking->guest_count }}</td>
                </tr>
                <tr>
                    <td>Price per Day</td>
                    <td>₦{{ number_format($booking->price_per_day, 2) }}</td>
                </tr>
                <tr>
                    <td>Total Price</td>
                    <td>₦{{ number_format($booking->total_price, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p class="text-sm">Thank you for your business!</p>
            <p class="text-sm">Contact us at support@247rents.org for any inquiries.</p>
        </div>
    </div>
</body>
</html>