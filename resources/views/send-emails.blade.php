@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: #ffffff !important;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }
    .container {
        max-width: 800px;
        width: 100%;
        padding: 20px;
        margin: 0 auto;
    }
    .card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 32px;
    }
    h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 24px;
        text-align: center;
    }
    .form-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100%;
        width: 100%;
    }
    .form-content {
        width: 100%;
        max-width: 600px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 24px;
        background-color: #ffffff;
        border: none;
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        font-size: 15px;
        font-weight: 600;
        color: #1f2937;
        display: block;
        margin-bottom: 8px;
    }
    select, input[type="text"], textarea {
        width: 100%;
        padding: 12px;
        font-size: 15px;
        border: none;
        border-radius: 8px;
        background-color: #f9fafb;
        color: #1f2937;
        transition: box-shadow 0.2s ease;
    }
    select:focus, input[type="text"]:focus, textarea:focus {
        box-shadow: 0 0 0 2px #3b82f6;
        outline: none;
    }
    textarea {
        min-height: 200px;
        resize: vertical;
    }
    .recipient-list {
        max-height: 200px;
        overflow-y: auto;
        border: none;
        border-radius: 8px;
        padding: 12px;
        margin-top: 8px;
        background-color: #f9fafb;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    .recipient-list label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        color: #374151;
        margin-bottom: 10px;
    }
    .button {
        display: inline-block;
        padding: 12px 32px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #ffffff;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        background-color: #ffffff;
        border: none;
        box-shadow: 0 0 0 1px;
    }
    .alert.success {
        box-shadow: 0 0 0 1px #15803d;
        color: #15803d;
    }
    .alert.error {
        box-shadow: 0 0 0 1px #b91c1c;
        color: #b91c1c;
    }
    @media (max-width: 640px) {
        .container {
            padding: 16px;
        }
        .card {
            padding: 24px;
        }
        h1 {
            font-size: 24px;
        }
        select, input[type="text"], textarea {
            font-size: 14px;
        }
    }
</style>

<script>
    function toggleRecipientList() {
        const recipientType = document.getElementById('recipient_type').value;
        const recipientList = document.getElementById('recipient_list');
        recipientList.style.display = recipientType === 'bookings' ? 'block' : 'none';
    }
</script>

<div class="container" style="margin-top: 6rem;">
    <div class="card" style="margin-top: 2rem;">
        <h1>Send Emails to Users</h1>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="form-wrapper">
            <div class="form-content">
                <form action="{{ route('admin.emails.send') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="recipient_type">Recipient Type</label>
                        <select name="recipient_type" id="recipient_type" onchange="toggleRecipientList()">
                            <option value="all">All Registered Users</option>
                            <option value="bookings">Users with Bookings</option>
                        </select>
                    </div>

                    <div class="form-group" id="recipient_list" style="display: none;">
                        <label>Select Recipients (Users with Bookings)</label>
                        <div class="recipient-list">
                            @foreach ($usersWithBookings as $user)
                                <label>
                                    <input type="checkbox" name="recipient_ids[]" value="{{ $user->id }}">
                                    {{ $user->first_name }} ({{ $user->email }})
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" name="subject" id="subject" required>
                    </div>

                    <div class="form-group">
                        <label for="body">Message Body</label>
                        <textarea name="body" id="body" required></textarea>
                    </div>

                    <div class="form-group" style="text-align: center;">
                        <button type="submit" class="button" style="background:#0185EA;">Send Emails</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection