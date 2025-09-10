<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Mail\VenueListedNotification;
use Illuminate\Support\Facades\Mail;
use App\Models\VenueImage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
  use App\Models\Feedback;
use App\Models\Contact;

use App\Models\Subscriber;
use App\Notifications\GeneralWebNotification;



class VenueController extends Controller
{
    
    
public function index(Request $request)
{
    $query = Item::query();

    // Only fetch approved items
    $query->where('approved', 'yes'); // Changed to 'yes' per Item model ENUM

    // Apply search filters
    if ($item_type = $request->query('item_type')) {
        $query->where('item_type', $item_type);
    }
    if ($location = $request->query('location')) {
        $query->where('location', 'like', '%' . $location . '%');
    }
    if ($price = $request->query('price')) {
        $query->orderBy('price_per_day', $price === 'low-to-high' ? 'asc' : 'desc');
    }
    if ($discount = $request->query('discount')) {
        $query->where('discount', '>=', $discount);
    }
    if ($rating = $request->query('rating')) {
        $query->where('rating', '>=', $rating);
    }

    // Default descending order (by created_at)
    $query->orderBy('created_at', 'desc');

    $items = $query->paginate(6);

    return view('blog', compact('items')); // Corrected view name from 'blog' to 'venues.index'
}

  public function autocomplete(Request $request)
    {
        $term = $request->query('term', '');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $items = Item::query()
            ->where('approved', 'yes')
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', '%' . $term . '%')
                      ->orWhere('item_type', 'like', '%' . $term . '%')
                      ->orWhere('category', 'like', '%' . $term . '%');
            })
            ->select('id', 'name', 'slug', 'image_path', 'item_type', 'short_description', 'location', 'price_per_day', 'rating', 'discount')
            ->take(5)
            ->get();

        return response()->json(
            $items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'slug' => $item->slug,
                    'image_path' => $item->image_path ? asset('storage/' . $item->image_path) : 'https://placehold.co/50x50',
                    'item_type' => $item->item_type,
                    'short_description' => $item->short_description,
                    'location' => $item->location,
                    'price_per_day' => $item->price_per_day,
                    'rating' => $item->rating,
                    'discount' => $item->discount,
                ];
            })
        );
    }
 public function show($slug)
    {
        $item = Item::where('slug', $slug)
                    ->where('approved', 'yes')
                    ->with(['images', 'user'])
                    ->firstOrFail();

        // Fetch related items (same category or item_type, excluding the current item)
        $relatedItems = Item::where('approved', 'yes')
                           ->where('id', '!=', $item->id)
                           ->where(function ($query) use ($item) {
                               $query->where('category', $item->category)
                                     ->orWhere('item_type', $item->item_type);
                           })
                           ->with(['images'])
                           ->inRandomOrder()
                           ->take(4) // Limit to 4 related items
                           ->get();

        return view('show', compact('item', 'relatedItems'));
    }
public function create()
    {
        return view('create');
    }
    
  public function mylisting()
    {
        $venues = Items::where('user_id', Auth::id())->get();
        return view('mylisting', compact('venues'));
    }
    public function support()
    {
        return view('support');
    }

    public function store(Request $request)
    {
        // Log request data
        Log::debug('Venue store request started', [
            'user_id' => auth()->id(),
            'has_image' => $request->hasFile('image'),
            'has_venue_images' => $request->hasFile('venue_images'),
            'venue_images_count' => $request->hasFile('venue_images') ? count($request->file('venue_images')) : 0,
            'input' => $request->except(['image', 'venue_images']),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'location' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'venue_type' => 'required|string|in:Auditorium,Apartment,Banquet hall,Bar,Beach,Cafe,Cinema,Club House,Sitting items ,Conference Room,Coworking Space,Dining Area,Event Center,Film house,Gallery,Garden,Halal,Lounge,Meeting Room,Park,Recording Studio,Restaurant,Rooftop,Sport Center,Stadium,Studio,Theatre',
            'guest_capacity' => 'nullable|string|in:1-50,50-100,100-200,200-500,500-1000,1000+',
            'discount' => 'nullable|numeric|min:0|max:100',
            'amenities' => 'nullable|array',
            'amenities.*' => 'in:Parking space,Restrooms,Sound System,Projectors/AV Equipment,Wi-Fi Availability',
            'amenities_description' => 'required|string',
            'availability_days' => 'nullable|array',
            'availability_days.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'availability_hours_start' => 'nullable|date_format:H:i',
            'rules' => 'required|string',
            'venue_images' => 'nullable|array|max:10',
            'venue_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        try {
            Log::debug('Validation passed, processing images...');

            // Handle primary image upload
            $imagePath = $request->file('image')->store('venues', 'public');
            Log::debug('Primary image stored', ['path' => $imagePath]);

            // Create venue
            $venue = Venue::create([
                'name' => $validated['name'],
                'image' => Storage::url($imagePath),
                'location' => $validated['location'],
                'price_per_day' => $validated['price_per_day'],
                'venue_type' => $validated['venue_type'],
                'guest_capacity' => $validated['guest_capacity'],
                'discount' => $validated['discount'],
                'amenities' => $validated['amenities'] ?? [],
                'amenities_description' => $validated['amenities_description'],
                'availability' => [
                    'days' => $validated['availability_days'] ?? [],
                    'start_hour' => $validated['availability_hours_start'],
                ],
                'rules' => $validated['rules'],
                'rating' => 0.0,
                'ratings_count' => 0,
                'user_id' => auth()->id(),
            ]);
            Log::debug('Venue created', ['venue_id' => $venue->id]);
$subscribers = Subscriber::all();
foreach ($subscribers as $subscriber) {
    $subscriber->notify(new GeneralWebNotification(
        'New Venue Listed!',
        'Check out the newly listed venue: ' . $venue->name,
        route('venues.show', $venue->id) // assuming you have this route
    ));
}

            // Handle gallery images
            if ($request->hasFile('venue_images')) {
                foreach ($request->file('venue_images') as $image) {
                    $path = $image->store('venue_images', 'public');
                    VenueImage::create([
                        'venue_id' => $venue->id,
                        'image_path' => Storage::url($path),
                    ]);
                    Log::debug('Gallery image stored', ['path' => $path]);
                }
            }

 $user = auth()->user();
            try {
                Mail::to($user->email)->queue(new VenueListedNotification($venue, $user));
                Log::debug('Venue updated notification queued', ['user_id' => $user->id, 'venue_id' => $venue->id]);
            } catch (\Exception $e) {
                Log::error('Failed to queue venue updated notification: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'venue_id' => $venue->id,
                    'exception' => $e,
                ]);
            }
            Log::debug('Venue store completed successfully');
            return redirect()->route('home')->with('success', 'Venue added successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to store venue: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Failed to add venue. Please try again.');
        }
    }
    
    
 public function edit(Venue $venue)
{
    \Log::debug('Venue edit form loaded', [
        'venue_id' => $venue->id,
        'user_id' => auth()->id(),
    ]);

    $venue->load('images');

    return view('venues.edit', compact('venue'));
}

    public function update(Request $request, Venue $venue)
    {
       
        Log::debug('Venue update request started', [
            'venue_id' => $venue->id,
            'user_id' => auth()->id(),
            'has_image' => $request->hasFile('image'),
            'has_venue_images' => $request->hasFile('venue_images'),
            'venue_images_count' => $request->hasFile('venue_images') ? count($request->file('venue_images')) : 0,
            'input' => $request->except(['image', 'venue_images', 'delete_images']),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'location' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'venue_type' => 'required|string|in:Auditorium,Apartment,Banquet hall,Bar,Beach,Cafe,Cinema,Club House,Conference Room,Coworking Space,Dining Area,Event Center,Film house,Gallery,Garden,Halal,Lounge,Meeting Room,Park,Recording Studio,Restaurant,Rooftop,Sport Center,Stadium,Studio,Theatre',
            'guest_capacity' => 'required|string|in:1-50,50-100,100-200,200-500,500-1000,1000+',
            'discount' => 'nullable|numeric|min:0|max:100',
            'amenities' => 'nullable|array',
            'amenities.*' => 'in:Parking space,Restrooms,Sound System,Projectors/AV Equipment,Wi-Fi Availability',
            'amenities_description' => 'required|string',
            'availability_days' => 'nullable|array',
            'availability_days.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'availability_hours_start' => 'nullable|date_format:H:i',
            'rules' => 'required|string',
            'venue_images' => 'nullable|array|max:10',
            'venue_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:1024',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:venue_images,id',
        ]);

        try {
            Log::debug('Validation passed, processing updates...');

            // Handle primary image update
            if ($request->hasFile('image')) {
                if ($venue->image) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $venue->image));
                }
                $imagePath = $request->file('image')->store('venues', 'public');
                $venue->image = Storage::url($imagePath);
                Log::debug('Primary image updated', ['path' => $imagePath]);
            }

            // Update venue
            $venue->update([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'location' => $validated['location'],
                'price_per_day' => $validated['price_per_day'],
                'venue_type' => $validated['venue_type'],
                'guest_capacity' => $validated['guest_capacity'],
                'discount' => $validated['discount'],
                'amenities' => $validated['amenities'] ?? [],
                'amenities_description' => $validated['amenities_description'],
                'availability' => [
                    'days' => $validated['availability_days'] ?? [],
                    'start_hour' => $validated['availability_hours_start'],
                ],
                'rules' => $validated['rules'],
            ]);
            Log::debug('Venue updated', ['venue_id' => $venue->id]);

            // Delete selected gallery images
            if (!empty($validated['delete_images'])) {
                $imagesToDelete = VenueImage::whereIn('id', $validated['delete_images'])->where('venue_id', $venue->id)->get();
                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $image->image_path));
                    $image->delete();
                    Log::debug('Gallery image deleted', ['image_id' => $image->id]);
                }
            }

            // Add new gallery images
            if ($request->hasFile('venue_images')) {
                $currentImageCount = $venue->images()->count();
                $newImageCount = count($request->file('venue_images'));
                if ($currentImageCount + $newImageCount > 10) {
                    throw new \Exception('Total gallery images cannot exceed 10.');
                }
                foreach ($request->file('venue_images') as $image) {
                    $path = $image->store('venue_images', 'public');
                    VenueImage::create([
                        'venue_id' => $venue->id,
                        'image_path' => Storage::url($path),
                    ]);
                    Log::debug('New gallery image stored', ['path' => $path]);
                }
            }

            // Send email notification
           

            Log::debug('Venue update completed successfully');
            return redirect()->route('venues.show', $venue->slug)->with('success', 'Venue updated successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to update venue: ' . $e->getMessage(), [
                'venue_id' => $venue->id,
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Failed to update venue. ' . $e->getMessage());
        }
    }




public function bookForm($id)
    {
        $venue = Venue::findOrFail($id);
        return view('book', compact('venue'));
    }
    
public function book(Request $request, $id)
    {
        Log::info('Booking submission started', ['venue_id' => $id, 'user_id' => auth()->id() ?? 'guest']);
        try {
            $venue = Venue::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Venue not found for booking', ['id' => $id, 'error' => $e->getMessage()]);
            abort(404, 'Venue not found');
        }

        if (!auth()->check()) {
            Log::warning('Unauthenticated booking attempt', ['venue_id' => $id]);
            return redirect()->route('login')->with('error', 'Please log in to book.');
        }

        $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:' . (is_numeric($venue->capacity) ? (int)$venue->capacity : 100)],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'name' => ['required', 'string', 'max:255'],
            
            'location' => ['required', 'string', 'max:255'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'type' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'amenities_description' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate) + 1;

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dayOfWeek = strtolower($currentDate->format('l'));
            $availability = $venue->availability;
            if (!is_array($availability) || !in_array($dayOfWeek, $availability['days'] ?? [])) {
                Log::warning('Invalid booking date', ['date' => $currentDate->format('Y-m-d')]);
                return back()->withErrors(['start_date' => "Venue is not available on {$currentDate->format('Y-m-d')}."]);
            }

            $existingBooking = Booking::where('venue_id', $venue->id)
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->where('status', 'confirmed')
                ->exists();
            if ($existingBooking) {
                Log::warning('Booking conflict', ['date' => $currentDate->format('Y-m-d')]);
                return back()->withErrors(['start_date' => "Venue is already booked on {$currentDate->format('Y-m-d')}."]);
            }
            $currentDate->addDay();
        }

        $totalPrice = $venue->price_per_day * $days * (1 - ($venue->discount ?? 0) / 100);
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'venue_id' => $venue->id,
            'name' => $request->name,
            
            'location' => $request->location,
            'price_per_day' => $request->price_per_day,
            'type' => $request->type,
            'capacity' => $request->capacity,
            'amenities_description' => $request->amenities_description,
            'rules' => $request->rules,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'guest_count' => $request->guest_count,
            'special_requests' => $request->special_requests,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        Log::info('Booking created', ['booking_id' => $booking->id, 'user_id' => auth()->id()]);
        return redirect()->route('venues.show', $venue->slug)
            ->with('success', 'Booking request submitted successfully! Awaiting confirmation.');
    }
    
  
public function storeFeedback(Request $request)
{
    $request->validate([
        'message' => 'required|string|min:5',
    ]);

    Feedback::create([
        'message' => $request->message,
    ]);

    return response()->json(['status' => 'success', 'message' => 'Thank you for your feedback!']);
}



public function storeContact(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'phone' => 'nullable|string',
        'subject' => 'required|string',
        'message' => 'required|string',
    ]);

    Contact::create($request->all());

    return response()->json(['success' => 'Your message has been sent!']);
}


}
