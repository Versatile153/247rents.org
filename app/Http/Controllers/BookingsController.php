<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MultiBooking;
class BookingsController extends Controller
{
   public function store(Request $request)
    {
        try {
            // Validate the incoming request
            $validated = $request->validate([
                'item_id' => 'required|exists:items,id',
                'user_id' => 'required|exists:users,id',
                'name' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'delivery_location' => 'required|string|max:255',
                'price_per_day' => 'required|numeric|min:0',
                'type' => 'required|string|max:255',
                'category' => 'nullable|string|max:255',
                'amenities_description' => 'nullable|string',
                'rules' => 'nullable|string',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after:start_date',
                'guest_count' => 'required|integer|min:1',
                'special_requests' => 'nullable|string|max:255',
                'total_price' => 'nullable|numeric|min:0',
                'status' => 'nullable|string|in:pending,confirmed,cancelled',
                'item_delivery_date' => 'nullable|date|after_or_equal:today',
                'event_start_time' => 'nullable|date_format:H:i',
                'event_end_time' => 'nullable|date_format:H:i|after:event_start_time',
                'event_purpose' => 'nullable|string|max:255',
                'phone_no' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
            ]);


            // Log validated data for debugging
            Log::info('Validated booking data:', $validated);

            // Ensure the authenticated user matches the provided user_id
            if (Auth::id() !== (int) $validated['user_id']) {
                Log::warning('Unauthorized booking attempt', ['user_id' => Auth::id(), 'submitted_user_id' => $validated['user_id']]);
                return redirect()->back()->with('error', 'Unauthorized action.')->with('openBookingModal', true);
            }

            // Fetch the item
            $item = Item::findOrFail($validated['item_id']);
            Log::info('Item found:', ['item_id' => $item->id]);

            // Calculate the total price
            $startDate = new \DateTime($validated['start_date']);
            $endDate = new \DateTime($validated['end_date']);
            $days = $startDate->diff($endDate)->days;
            $basePrice = $validated['price_per_day'] * $days;
            $discount = $item->discount ?? 0;
            $totalPrice = $basePrice * (1 - $discount / 100);

            // Prepare booking data
            $bookingData = [
                'item_id' => $validated['item_id'],
                'user_id' => $validated['user_id'],
                'name' => $validated['name'],
                'location' => $validated['location'],
                'delivery_location' => $validated['delivery_location'],
                'price_per_day' => $validated['price_per_day'],
                'type' => $validated['type'],
                'category' => $validated['category'],
                'amenities_description' => $validated['amenities_description'],
                'rules' => $validated['rules'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'guest_count' => $validated['guest_count'],
                'special_requests' => $validated['special_requests'],
                'total_price' => $totalPrice,
                'status' => $validated['status'] ?? 'pending',
                'item_delivery_date' => $validated['item_delivery_date'],
                'event_start_time' => $validated['event_start_time'],
                'event_end_time' => $validated['event_end_time'],
                'event_purpose' => $validated['event_purpose'],
                'phone_no' => $validated['phone_no'],
                'address' => $validated['address'],
                'email' => $validated['email'] ?? Auth::user()->email,
            ];

            // Create the booking
            $booking = Booking::create($bookingData);
            Log::info('Booking created successfully:', ['item_id' => $item->id, 'user_id' => $validated['user_id']]);

            // Send booking confirmation email
            try {
                Mail::to(Auth::user()->email)->queue(new BookingConfirmation($booking, $item));
                Log::info('Booking confirmation email queued:', ['user_id' => Auth::id(), 'email' => Auth::user()->email]);
            } catch (\Exception $e) {
                Log::error('Failed to queue booking confirmation email:', ['message' => $e->getMessage(), 'user_id' => Auth::id()]);
            }

            return redirect()->route('items.show', $item->slug)->with('success', 'Rents Requests sent successfully!, checking availability now !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->errors())->with('openBookingModal', true);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Item not found:', ['item_id' => $request->item_id]);
            return redirect()->back()->with('error', 'Item not found.')->with('openBookingModal', true);
        } catch (\Exception $e) {
            Log::error('Booking creation failed:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Failed to create booking. Please try again.')->with('openBookingModal', true);
        }
    }
public function show($slug)
    {
        $item = Item::where('slug', $slug)->firstOrFail();
        $bookings = Auth::check() ? $item->bookings()->where('user_id', Auth::id())->get() : collect();
        return view('item.show', compact('item', 'bookings'));
    }
    
    public function myBookings()
{
    try {
        // Fetch approved single bookings
        $approvedBookings = Booking::where('status', 'confirmed')
            ->with('item')
            ->latest()
            ->paginate(3);

        // Fetch user's single bookings
        $bookings = Auth::user()->bookings()
            ->with('item')
            ->latest()
            ->paginate(3);

        // Fetch user's multi-bookings
        $multiBookings = Auth::user()->multiBookings()
            ->with('items') // Load items relationship only
            ->latest()
            ->paginate(3);

        Log::info('User bookings accessed:', [
            'user_id' => Auth::id(),
            'booking_count' => $bookings->total(),
            'multi_booking_count' => $multiBookings->total(),
            'approved_booking_count' => $approvedBookings->total()
        ]);

        return view('booking.mybookings', compact('bookings', 'multiBookings', 'approvedBookings'));
    } catch (\Exception $e) {
        Log::error('Failed to fetch user bookings:', [
            'message' => $e->getMessage(),
            'user_id' => Auth::id()
        ]);
        return redirect()->back()->with('error', 'Failed to load your bookings. Please try again.');
    }
}
    
   public function payment(Booking $booking)
    {
    
        return view('booking.payment-form', compact('booking'));
    }
    public function processPayment(Request $request, Booking $booking)
    {
        if (!Auth::check()) {
            Log::warning('Unauthenticated access to process payment');
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        if ($booking->user_id !== Auth::id() || $booking->status !== 'pending') {
            Log::warning('Invalid booking for payment processing', [
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'status' => $booking->status,
            ]);
            return redirect()->route('bookings.my-bookings')->with('error', 'Invalid booking or payment not required.');
        }

        $request->validate([
            'card_number' => 'required|string|size:16',
            'expiry' => 'required|string|regex:/^[0-1][0-9]\/[0-9]{2}$/',
            'cvv' => 'required|string|size:3',
            'card_holder' => 'required|string|max:255',
        ]);

        try {
            Log::info('Payment processed for booking', [
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'amount' => $booking->total_price,
            ]);
            $booking->update(['status' => 'confirmed']);

            // Generate invoice
            $venue = Venue::findOrFail($booking->venue_id);
            $invoiceData = [
                'booking' => $booking,
                'venue' => $venue,
                'user' => Auth::user(),
                'invoice_number' => 'INV-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
                'issue_date' => now()->format('F j, Y'),
            ];

            $pdf = Pdf::loadView('invoices.booking', $invoiceData);
            $filename = 'invoices/booking_' . $booking->id . '_' . time() . '.pdf';
            Storage::put('public/' . $filename, $pdf->output());

            // Update booking with invoice path
            $booking->update(['invoice_path' => $filename]);

            return redirect()->route('bookings.my-bookings')->with('success', 'Payment processed successfully! Invoice generated.');
        } catch (\Exception $e) {
            Log::error('Payment failed', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

  
 
public function showmy(Booking $booking)
    {
      

        return view('booking.show', compact('booking'));
    }
    
    
    public function reviews()
    {
        $items = Item::where('approved', true)->with('user')->latest()->paginate(9);

        return view('booking.review', compact('items'));
    }
    
    
public function notify()
    {
        $latestItems = Item::latest()->take(5)->get();
        $approvedBookings = Booking::where('user_id', Auth::id())
                                  ->where('status', 'confirmed')
                                  ->with('item')
                                  ->latest()
                                  ->take(5)
                                  ->get();
        $unreadNotifications = Booking::where('user_id', Auth::id())
                                     ->where('status', 'confirmed')
                                     ->where('updated_at', '>=', now()->subDays(7))
                                     ->count();
        return view('booking.notify', compact('latestItems', 'approvedBookings', 'unreadNotifications'));
    }
    
    
    
    
    public function adminContact()
    {
      
        return view('admin.contact');
    }
    
    
    
    
    
    
    
    
    public function generateInvoice(Request $request, $id)
{
    try {
        $booking = Booking::with(['user', 'item'])->findOrFail($id);

        \Log::info('Booking before update:', $booking->toArray());

        if ($booking->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Invoice can only be generated for confirmed bookings.');
        }

        if ($booking->invoice_path) {
            return redirect()->back()->with('error', 'Invoice already exists for this booking.');
        }

        // Generate PDF
        $pdf = Pdf::loadView('invoice', compact('booking'));
        $pdfPath = 'invoices/invoice_booking_' . $booking->id . '.pdf';
        Storage::put('public/' . $pdfPath, $pdf->output());

        // Save PDF path
        $booking->invoice_path = $pdfPath;
        $booking->save();

        \Log::info('Booking after update:', $booking->toArray());

        return redirect()->back()->with('success', 'Invoice generated successfully!');
    } catch (\Exception $e) {
        \Log::error('Invoice generation failed: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to generate invoice: ' . $e->getMessage());
    }
}
    public function downloadInvoice($id)
    {
        try {
            $booking = Booking::findOrFail($id);

            if (!$booking->invoice_path) {
                return redirect()->back()->with('error', 'No invoice available for this booking.');
            }

          

            $filePath = storage_path('app/public/' . $booking->invoice_path);
            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'Invoice file not found.');
            }

            return response()->download($filePath, 'invoice_booking_' . $booking->id . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Invoice download failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to download invoice: ' . $e->getMessage());
        }
    }
    
}