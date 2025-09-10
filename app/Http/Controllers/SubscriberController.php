<?php

// app/Http/Controllers/SubscriberController.php

namespace App\Http\Controllers;
use App\Mail\SubscriberWelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:subscribers,email',
    ]);

    $subscriber = Subscriber::create(['email' => $request->email]);

    // Send email
    Mail::to($subscriber->email)->send(new SubscriberWelcomeMail($subscriber->email));

    return response()->json(['message' => 'Subscribed successfully!']);
}
}
