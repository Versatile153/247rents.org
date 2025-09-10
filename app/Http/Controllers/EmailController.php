<?php

namespace App\Http\Controllers;

use App\Mail\BroadcastEmail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    

    public function create()
    {
        try {
            // Fetch all registered users
            $registeredUsers = User::select('id', 'first_name', 'email')->get();

            // Fetch users with bookings (distinct)
            $usersWithBookings = User::whereHas('bookings')->select('id', 'first_name', 'email')->get();

            Log::info('Email composition page accessed', ['user_id' => Auth::id()]);

            return view('send-emails', [
                'registeredUsers' => $registeredUsers,
                'usersWithBookings' => $usersWithBookings,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load email composition page', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to load email page. Please try again.');
        }
    }

    public function send(Request $request)
    {
        try {
            $validated = $request->validate([
                'recipient_type' => 'required|in:all,bookings',
                'subject' => 'required|string|max:255',
                'body' => 'required|string',
                'recipient_ids' => 'nullable|array',
                'recipient_ids.*' => 'exists:users,id',
            ]);

            // Determine recipients
            if ($validated['recipient_type'] === 'all') {
                $recipients = User::select('id', 'email', 'first_name')->get();
            } else {
                $recipients = User::whereHas('bookings')
                    ->when($validated['recipient_ids'], function ($query) use ($validated) {
                        return $query->whereIn('id', $validated['recipient_ids']);
                    })
                    ->select('id', 'email', 'first_name')
                    ->get();
            }

            if ($recipients->isEmpty()) {
                return redirect()->back()->with('error', 'No recipients found.');
            }

            // Queue emails
            foreach ($recipients as $recipient) {
                Mail::to($recipient->email)->queue(new BroadcastEmail(
                    $recipient->first_name ?? 'Customer',
                    $validated['subject'],
                    $validated['body']
                ));
            }

            Log::info('Emails queued successfully', [
                'user_id' => Auth::id(),
                'recipient_count' => $recipients->count(),
                'subject' => $validated['subject'],
            ]);

            return redirect()->route('admin.emails.create')->with('success', 'Emails queued successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to send emails', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to send emails. Please try again.');
        }
    }
}