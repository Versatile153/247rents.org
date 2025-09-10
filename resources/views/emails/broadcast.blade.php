<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject }}</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background-color: #1e3a8a;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 24px;
            color: #ffffff;
            margin: 0;
            font-weight: 700;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            font-size: 20px;
            color: #1f2937;
            margin: 0 0 15px;
            font-weight: 600;
        }
        .content p {
            font-size: 16px;
            color: #374151;
            margin: 0 0 20px;
        }
        .cta {
            text-align: center;
            margin: 20px 0;
        }
        .cta a {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s ease;
        }
        .cta a:hover {
            transform: translateY(-2px);
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }
        .footer a {
            color: #3b82f6;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
            }
            .header h1 {
                font-size: 20px;
            }
            .content {
                padding: 20px;
            }
            .content h2 {
                font-size: 18px;
            }
            .content p {
                font-size: 14px;
            }
            .cta a {
                font-size: 14px;
                padding: 10px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>247Rents</h1>
        </div>
        <div class="content">
            <h2>{{ $subject }}</h2>
            <p>{!! nl2br(e($body)) !!}</p>
            <div class="cta">
                <a href="{{ route('bookings.my-bookings') }}">View Your Bookings</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} 247Rents. All rights reserved.</p>
            <p>
                <a href="">Unsubscribe</a> | 
                <a href="mailto:noreply@247rents.com">Contact Us</a>
            </p>
            <p>123 Venue Lane, City, Country</p>
        </div>
    </div>
</body>
</html>