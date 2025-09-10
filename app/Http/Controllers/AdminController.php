<?php

namespace App\Http\Controllers;

use App\Mail\IndividualEmail;
use App\Mail\BulkEmail;
use App\Models\Contact;
use App\Models\Subscriber;
use App\Models\Support;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingStatusUpdated;
use Carbon\Carbon;
use App\Models\MultiBooking;

class AdminController extends Controller
{
    public function adminContact()
    {
        try {
            $subscribers = Subscriber::latest()->paginate(10);
            $supports = Support::latest()->paginate(10);
            $contacts = Contact::latest()->paginate(10);

            Log::info('Admin contact page accessed:', [
                'subscriber_count' => $subscribers->total(),
                'support_count' => $supports->total(),
                'contact_count' => $contacts->total(),
            ]);

            return view('admin.contact', compact('subscribers', 'supports', 'contacts'));
        } catch (\Exception $e) {
            Log::error('Failed to load admin contact page:', [
                'message' => $e->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Failed to load data. Please try again.');
        }
    }
    
    
public function deleteContact($id)
{
    try {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        Log::info('Contact deleted:', [
            'contact_id' => $id,
            'email' => $contact->email,
        ]);

        return redirect()->back()->with('success', 'Contact deleted successfully.');
    } catch (\Exception $e) {
        Log::error('Failed to delete contact:', [
            'contact_id' => $id,
            'message' => $e->getMessage(),
        ]);
        return redirect()->back()->with('error', 'Failed to delete contact.');
    }
}

public function clearAllContacts()
{
    try {
        $count = Contact::count();
        Contact::truncate();

        Log::info('All contacts cleared:', [
            'deleted_count' => $count,
        ]);

        return redirect()->back()->with('success', 'All contacts cleared successfully.');
    } catch (\Exception $e) {
        Log::error('Failed to clear all contacts:', [
            'message' => $e->getMessage(),
        ]);
        return redirect()->back()->with('error', 'Failed to clear all contacts.');
    }
}
    public function sendIndividualEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            Mail::to($request->email)->send(new IndividualEmail($request->email, $request->subject, $request->message));

            Log::info('Individual email sent:', [
                'email' => $request->email,
                'subject' => $request->subject,
            ]);

            return response()->json(['success' => 'Email sent successfully!']);
        } catch (\Exception $e) {
            Log::error('Failed to send individual email:', [
                'email' => $request->email,
                'message' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Failed to send email. Please try again.'], 500);
        }
    }

    public function sendBulkEmail(Request $request)
    {
        $request->validate([
            'type' => 'required|in:subscribers,contacts',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            $emails = $request->type === 'subscribers'
                ? Subscriber::pluck('email')
                : Contact::pluck('email');

            foreach ($emails as $email) {
                Mail::to($email)->queue(new BulkEmail($request->subject, $request->message));
            }

            Log::info('Bulk email queued:', [
                'type' => $request->type,
                'subject' => $request->subject,
                'email_count' => $emails->count(),
            ]);

            return response()->json(['success' => 'Bulk emails queued successfully!']);
        } catch (\Exception $e) {
            Log::error('Failed to queue bulk email:', [
                'type' => $request->type,
                'message' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Failed to queue emails. Please try again.'], 500);
        }
    }
    
    
    public function bookings(Request $request)
    {
        $filter = $request->query('filter', 'single'); // Default to single bookings

        if ($filter === 'multi') {
            $query = MultiBooking::with(['user', 'items'])->latest(); // Corrected 'items.item' to 'items'
        } else {
            $query = Booking::with(['user', 'item'])->latest();
        }

        // Filter by specific date
        if ($request->filled('specific_date')) {
            $date = Carbon::parse($request->specific_date);
            $query->whereDate('start_date', $date)->orWhereDate('end_date', $date);
        }

        // Filter by date range
        if ($request->filled(['start_date', 'end_date'])) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            $query->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate]);
        }

        // Filter by month
        if ($request->filled(['month', 'year'])) {
            $query->whereMonth('start_date', $request->month)
                  ->whereYear('start_date', $request->year);
        }

        // Filter by year
        if ($request->filled('year') && !$request->filled('month')) {
            $query->whereYear('start_date', $request->year);
        }

        $bookings = $query->paginate(12)->appends($request->query());

        return view('admin.bookings', [
            'bookings' => $bookings,
            'filter' => $filter
        ]);
    }
    // Update booking status
    
  public function updateBookingStatus(Request $request, Booking $booking)
{
    try {
        \Log::info('Starting booking status update', [
            'booking_id' => $booking->id,
            'input' => $request->all(),
            'headers' => $request->headers->all(),
        ]);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
            'delivery_location' => 'nullable|string|max:255',
            'logistics_fee' => 'nullable|numeric|min:0',
            'handling_fee' => 'nullable|numeric|min:0',
            'caution_fee' => 'nullable|numeric|min:0',
        ]);

        $oldStatus = $booking->status;

        // Define the fields that can be updated from the form
        $fillableFields = ['status', 'delivery_location', 'logistics_fee', 'handling_fee', 'caution_fee'];

        // Filter request data to include only fillable fields that are present
        $updateData = array_filter(
            $request->only($fillableFields),
            fn($value) => !is_null($value) && $value !== ''
        );

        try {
            // Update only the provided fields
            $booking->update($updateData);
            \Log::info('Booking updated successfully', [
                'booking_id' => $booking->id,
                'attributes' => $booking->getAttributes(),
                'updated_fields' => array_keys($updateData),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to update booking', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->all(),
            ]);
            throw $e; // Rethrow to debug; replace with custom response later
        }

        if ($oldStatus !== $request->status) {
            try {
                if (!$booking->user || !$booking->user->email) {
                    \Log::warning('No valid email for notification', [
                        'booking_id' => $booking->id,
                        'user' => $booking->user ? $booking->user->toArray() : null,
                    ]);
                } else {
                    Mail::to($booking->user->email)->queue(new BookingStatusUpdated($booking, $request->status));
                    \Log::info('Email notification queued', [
                        'booking_id' => $booking->id,
                        'email' => $booking->user->email,
                    ]);
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to queue email notification', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                // Continue despite email failure
            }
        }

        return response()->json(['success' => 'Booking details updated successfully.'], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::warning('Validation failed forK for booking status update', [
            'booking_id' => $booking->id,
            'errors' => $e->errors(),
            'input' => $request->all(),
        ]);
        return response()->json([
            'error' => 'Validation failed',
            'errors' => $e->errors(),
        ], 422);
    } catch (\Exception $e) {
        \Log::error('Failed to update booking status', [
            'booking_id' => $booking->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'input' => $request->all(),
        ]);
        return response()->json([
            'error' => 'Failed to update booking status and fees. Please try again.',
        ], 500);
    }
}
}