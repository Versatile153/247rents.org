<?php

namespace App\Http\Controllers;

use App\Models\MultiBooking;
use App\Models\MultiBookingItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use App\Notifications\MultiBookingStatusUpdated;
use Carbon\Carbon;
class MultiBookingsController extends Controller
{ public function create(Request $request)
    {
        if (!Auth::check()) {
            Log::warning('Unauthenticated access to create multi-booking form');
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        $query = Item::query();

        // Only fetch approved items
        $query->where('approved', 'yes');

        // Apply search filters
        if ($name = $request->query('name')) {
            $query->where('name', 'like', '%' . $name . '%'); // Broad search for similar items
        }
        if ($item_type = $request->query('item_type')) {
            $query->where('item_type', $item_type); // Filter by item_type
        }
        if ($request->query('latest')) {
            $query->where('created_at', '>=', Carbon::now()->subHours(48));
        }
        if ($price = $request->query('price')) {
            $query->orderBy('price_per_day', $price === 'low-to-high' ? 'asc' : 'desc');
        }
        if ($rating = $request->query('rating')) {
            $query->where('rating', '>=', $rating);
        }

        // Default descending order (by created_at)
        $query->orderBy('created_at', 'desc');

        $items = $query->paginate(6);

        // Fetch unique item types for the filter
        $item_types = Item::where('approved', 'yes')->distinct()->pluck('item_type')->filter()->sort()->values();

        // If AJAX request, return HTML for items
        if ($request->ajax()) {
            Log::info('AJAX request received for multi-bookings.create', $request->query());
            $itemsHtml = view('multi-booking.partials.items', compact('items'))->render();
            return response()->json(['itemsHtml' => $itemsHtml]);
        }

        return view('multi-booking.create', compact('items', 'item_types'));
    }
    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            Log::warning('Unauthenticated access to multi-booking checkout');
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        $itemIds = $request->query('item_ids', Session::get('checkout_item_ids', []));
        Log::info('Checkout accessed', ['user_id' => Auth::id(), 'item_ids' => $itemIds]);

        // Handle single item_id as a string or array
        if (is_string($itemIds)) {
            $itemIds = [$itemIds];
        }

        if (empty($itemIds)) {
            Log::info('No items selected for checkout', ['user_id' => Auth::id()]);
            return redirect()->route('multi-bookings.create')->with('error', 'No items selected for checkout.');
        }

        // Store item_ids in session
        Session::put('checkout_item_ids', $itemIds);
        Log::info('Item IDs stored in session', ['item_ids' => $itemIds]);

        $items = Item::whereIn('id', $itemIds)->where('approved', 'yes')->get();
        if ($items->isEmpty()) {
            Log::warning('Invalid or no approved items selected for checkout', ['item_ids' => $itemIds]);
            Session::forget('checkout_item_ids');
            return redirect()->route('multi-bookings.create')->with('error', 'Invalid or no approved items selected.');
        }

        // Prepare items for JavaScript
        $itemsForJs = $items->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price_per_day,
                'discount' => $item->discount ?? 0,
            ];
        })->toArray();

        return view('multi-booking.checkout', compact('items', 'itemsForJs'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            Log::warning('Unauthenticated access to store multi-booking');
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        try {
            $validated = $request->validate([
                'item_ids' => 'required|array|min:1',
                'item_ids.*' => 'exists:items,id',
                'quantities' => 'required|array|min:1',
                'quantities.*' => 'integer|min:1',
                'user_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone_no' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after:start_date',
                'item_delivery_date' => 'nullable|date|after_or_equal:today',
                'event_start_time' => 'nullable|date_format:H:i',
                'event_end_time' => 'nullable|date_format:H:i',
                'event_purpose' => 'nullable|string|max:1000',
                'special_requests' => 'nullable|string|max:1000',
                'delivery_location' => 'nullable|string|max:255',
            ]);

            Log::info('Validation passed', ['input' => $request->all()]);

            // Retrieve item_ids and quantities
            $itemIds = $request->input('item_ids', Session::get('checkout_item_ids', []));
            $quantities = $request->input('quantities', []);
            if (empty($itemIds)) {
                Log::warning('No item IDs found in request or session', ['user_id' => Auth::id()]);
                return redirect()->route('multi-bookings.checkout')
                    ->with('error', 'No items selected for booking.')
                    ->withInput();
            }

            // Ensure quantities match item_ids
            foreach ($itemIds as $itemId) {
                if (!isset($quantities[$itemId]) || $quantities[$itemId] < 1) {
                    Log::warning('Invalid or missing quantity for item', ['item_id' => $itemId, 'user_id' => Auth::id()]);
                    return redirect()->route('multi-bookings.checkout')
                        ->with('error', 'Invalid quantity for item ID ' . $itemId)
                        ->withInput();
                }
            }

            $items = Item::whereIn('id', $itemIds)->where('approved', 'yes')->get();
            if ($items->isEmpty()) {
                Log::warning('Invalid or no approved items selected for booking', ['item_ids' => $itemIds]);
                Session::forget('checkout_item_ids');
                return redirect()->route('multi-bookings.checkout')
                    ->with('error', 'Invalid or no items selected.')
                    ->withInput();
            }

            // Verify user data matches authenticated user
            $user = Auth::user();
            if ($validated['email'] !== $user->email) {
                Log::warning('Email mismatch', [
                    'submitted' => ['email' => $validated['email']],
                    'user' => ['email' => $user->email]
                ]);
                return redirect()->route('multi-bookings.checkout')
                    ->with('error', 'Email does not match authenticated user.')
                    ->withInput();
            }

            // Use submitted user_name if Auth::user()->name is null
            $userName = $user->name ?? $validated['user_name'];
            Log::info('User name resolved', ['user_name' => $userName, 'auth_name' => $user->name]);

            // Calculate total price
            $totalPrice = $items->sum(function ($item) use ($validated, $quantities) {
                $days = (strtotime($validated['end_date']) - strtotime($validated['start_date'])) / (60 * 60 * 24);
                $days = max(1, ceil($days)); // Ensure at least 1 day
                $quantity = $quantities[$item->id] ?? 1; // Use quantity from form
                return $item->price_per_day * $quantity * $days;
            });

            // Admin-managed fees
            $logisticsFee = 0;
            $handlingFee = 0;
            $cautionFee = 0;
            $totalPrice += $logisticsFee + $handlingFee + $cautionFee;

            // Start database transaction
            \DB::beginTransaction();

            // Create multi-booking
            $multiBooking = MultiBooking::create([
                'user_id' => Auth::id(),
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'item_delivery_date' => $validated['item_delivery_date'],
                'event_start_time' => $validated['event_start_time'],
                'event_end_time' => $validated['event_end_time'],
                'event_purpose' => $validated['event_purpose'],
                'special_requests' => $validated['special_requests'],
                'delivery_location' => $validated['delivery_location'],
                'phone_no' => $validated['phone_no'],
                'address' => $validated['address'],
                'email' => $validated['email'],
                'total_price' => $totalPrice,
                'status' => 'pending',
                'logistics_fee' => $logisticsFee,
                'handling_fee' => $handlingFee,
                'caution_fee' => $cautionFee,
                'invoice_path' => null,
            ]);

            Log::info('MultiBooking created', ['booking_id' => $multiBooking->id, 'attributes' => $multiBooking->getAttributes()]);

            // Attach items to the booking with quantities
            foreach ($items as $item) {
                MultiBookingItem::create([
                    'multi_booking_id' => $multiBooking->id,
                    'item_id' => $item->id,
                    'name' => $item->name ?? 'Unknown Item',
                    'location' => $item->location ?? null,
                    'type' => $item->item_type ?? null,
                    'category' => $item->category ?? null,
                    'amenities_description' => $item->amenities_description ?? null,
                    'rules' => $item->rules ?? null,
                    'price_per_day' => $item->price_per_day,
                    'quantity' => $quantities[$item->id] ?? 1, // Use form quantity
                ]);
            }

            Log::info('MultiBookingItems created', ['booking_id' => $multiBooking->id, 'item_ids' => $items->pluck('id'), 'quantities' => $quantities]);

            // Commit transaction
            \DB::commit();

            // Clear session
            Session::forget('checkout_item_ids');

            return redirect()->route('bookings.my-bookings')->with('success', 'Booking created successfully!, checking availablity');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed', [
                'user_id' => Auth::id(),
                'errors' => $e->errors(),
                'input' => $request->all(),
            ]);
            return redirect()->route('multi-bookings.checkout')
                ->withErrors($e->errors())
                ->withInput();
        } catch (Exception $e) {
            \DB::rollBack();
            Log::error('Failed to create multi-booking', [
                'user_id' => Auth::id(),
                'item_ids' => $request->input('item_ids', Session::get('checkout_item_ids', [])),
                'quantities' => $request->input('quantities', []),
                'input' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('multi-bookings.checkout')
                ->with('error', 'Failed to create booking: ' . $e->getMessage())
                ->withInput();
        }
    }


    public function show(MultiBooking $multiBooking)
{
    try {
        // Log attempt to access multi-booking (no auth check)
        Log::info('Accessing MultiBooking without authentication check', [
            'multi_booking_id' => $multiBooking->id,
            'multi_booking_user_id' => $multiBooking->user_id,
        ]);

        // Load related items with their Item model
        $items = $multiBooking->items()->with('item')->get();

        // Check if items are empty
        if ($items->isEmpty()) {
            Log::warning('No items found for multi-booking', [
                'multi_booking_id' => $multiBooking->id,
            ]);
            return redirect()->route('bookings.my-bookings')->with('error', 'No items found for this booking.');
        }

        // Log successful access
        Log::info('MultiBooking accessed successfully', [
            'multi_booking_id' => $multiBooking->id,
            'item_count' => $items->count(),
            'item_ids' => $items->pluck('item_id')->toArray(),
        ]);

        return view('multi-booking.show', compact('multiBooking', 'items'));

    } catch (Exception $e) {
        Log::error('Failed to display multi-booking', [
            'multi_booking_id' => $multiBooking->id ?? null,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return redirect()->route('bookings.my-bookings')->with('error', 'Failed to load booking details: ' . $e->getMessage());
    }
}

  public function downloadInvoice(MultiBooking $multiBooking)
{
    if ($multiBooking->status !== 'approved') {
        Log::warning('Attempt to download invoice for non-approved multi-booking', [
            'multi_booking_id' => $multiBooking->id,
            'status' => $multiBooking->status,
        ]);
        return redirect()->route('bookings.my-bookings')->with('error', 'Invoice can only be downloaded for approved bookings.');
    }

    if (!$multiBooking->invoice_path || !Storage::exists($multiBooking->invoice_path)) {
        Log::warning('Invoice not found for multi-booking', [
            'multi_booking_id' => $multiBooking->id,
            'invoice_path' => $multiBooking->invoice_path,
        ]);
        return redirect()->route('bookings.my-bookings')->with('error', 'Invoice not found.');
    }

    Log::info('MultiBooking invoice downloaded', [
        'multi_booking_id' => $multiBooking->id,
        'invoice_path' => $multiBooking->invoice_path,
    ]);

    return Storage::download($multiBooking->invoice_path, 'booking_' . $multiBooking->id . '_invoice.pdf');
}

  public function generateInvoice(MultiBooking $multiBooking)
    {
        if ($multiBooking->status !== 'approved') {
            Log::warning('Attempt to generate invoice for non-approved multi-booking', [
                'multi_booking_id' => $multiBooking->id,
                'status' => $multiBooking->status,
            ]);
            return redirect()->route('bookings.my-bookings')->with('error', 'Invoice can only be generated for approved bookings.');
        }

        try {
            // Load items with pivot data (quantity)
            $items = $multiBooking->items()->get();

            // Generate PDF
            $pdf = Pdf::loadView('multi-booking.pdf', compact('multiBooking', 'items'));
            $pdfPath = 'multi-bookings/booking_' . $multiBooking->id . '.pdf';
            Storage::put($pdfPath, $pdf->output());
            $multiBooking->update(['invoice_path' => $pdfPath]);

            Log::info('MultiBooking invoice generated', [
                'multi_booking_id' => $multiBooking->id,
                'invoice_path' => $pdfPath,
            ]);

            return redirect()->route('bookings.my-bookings')->with('success', 'Invoice generated successfully!');
        } catch (Exception $e) {
            Log::error('Failed to generate multi-booking invoice', [
                'multi_booking_id' => $multiBooking->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('bookings.my-bookings')->with('error', 'Failed to generate invoice: ' . $e->getMessage());
        }
    }

    public function update(Request $request, MultiBooking $multiBooking)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,approved,canceled',
            'logistics_fee' => 'nullable|numeric|min:0',
            'handling_fee' => 'nullable|numeric|min:0',
            'caution_fee' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first()
            ], 422);
        }

        try {
            $multiBooking->update([
                'status' => $request->status,
                'logistics_fee' => $request->logistics_fee ?? 0,
                'handling_fee' => $request->handling_fee ?? 0,
                'caution_fee' => $request->caution_fee ?? 0,
            ]);

            // No item-specific updates, as the form does not provide item data
            // If item-specific updates are needed, the form must be modified

            return response()->json([
                'success' => 'Multi-booking status and fees updated successfully'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('MultiBooking Update Error:', [
                'booking_id' => $multiBooking->id,
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);
            return response()->json([
                'error' => 'Failed to update multi-booking: ' . $e->getMessage()
            ], 500);
        }
    }


public function editMultiBooking(MultiBooking $booking)
{
    return view('multi_booking_edit', compact('booking'));
}
public function updateMultiBooking(Request $request, MultiBooking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,canceled',
            'logistics_fee' => 'nullable|numeric|min:0',
            'handling_fee' => 'nullable|numeric|min:0',
            'caution_fee' => 'nullable|numeric|min:0',
        ]);

        $booking->update([
            'status' => $request->status,
            'logistics_fee' => $request->logistics_fee ?? 0,
            'handling_fee' => $request->handling_fee ?? 0,
            'caution_fee' => $request->caution_fee ?? 0,
        ]);

        // Notify the user associated with the booking
        if ($booking->user) {
            $booking->user->notify(new MultiBookingStatusUpdated($booking));
        }

        return redirect()->back()->with('success', 'Multi-booking updated successfully.');
    }
}