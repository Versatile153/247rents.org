<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;

class VenueManageController extends Controller
{
  
  public function AllVenues(Request $request)
    {
        $query = Item::query()->orderBy('created_at', 'desc');

        if ($request->has('time_filter') && $request->time_filter !== '') {
            $filter = $request->time_filter;
            $parts = explode('_', $filter);
            $unit = $parts[0] ?? null;
            $value = $parts[1] ?? null;

            if ($unit && $value) {
                $query->where('created_at', '>=', Carbon::now()->sub($unit, $value));
            }
        }

        $venues = $query->paginate(10)->appends($request->query());

        if ($request->ajax()) {
            Log::info('AJAX request received for venue filter', ['time_filter' => $request->time_filter]);
            return response()->json([
                'table' => view('admin.venues.partials.venue-table', compact('venues'))->render(),
                'pagination' => view('admin.venues.partials.venue-table', compact('venues'))->render()
            ]);
        }

        return view('manage-venues', compact('venues'));
    }

public function updateRating(Request $request)
{
    try {
        $validated = $request->validate([
            'id' => 'required|exists:items,id',
            'rating' => 'required|numeric|min:0|max:5',
        ]);

        $venue = Item::findOrFail($validated['id']);
        $venue->update(['rating' => $validated['rating']]);

        return response()->json(['success' => true, 'message' => 'Rating updated successfully']);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
    } catch (\Exception $e) {
        \Log::error('Failed to update venue rating', [
            'id' => $request->id,
            'rating' => $request->rating,
            'error' => $e->getMessage(),
        ]);
        return response()->json(['success' => false, 'message' => 'Failed to update rating'], 500);
    }
}
public function toggle(Request $request)
    {
        try {
            $request->validate(['id' => 'required|exists:items,id']);
            $venue = Item::findOrFail($request->id);
            $newStatus = $venue->approved === 'yes' ? 'no' : 'yes';
            $venue->update(['approved' => $newStatus]);

            Log::info('Venue status toggled', [
                'venue_id' => $venue->id,
                'approved' => $newStatus,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'approved' => $newStatus
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Failed to toggle venue status', [
                'venue_id' => $request->id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            Log::error('Unexpected error in toggle venue status', [
                'venue_id' => $request->id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unexpected error: ' . $e->getMessage()
            ], 500);
        }
    }

     public function showBySlug($slug)
    {
        try {
            $venue = Item::where('slug', $slug)->firstOrFail();
            return view('venue-details', compact('venue'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Venue not found by slug', ['slug' => $slug, 'user_id' => auth()->id()]);
            abort(404, 'Venue not found');
        } catch (\Exception $e) {
            Log::error('Error displaying venue by slug', ['slug' => $slug, 'error' => $e->getMessage(), 'user_id' => auth()->id()]);
            abort(500, 'An error occurred');
        }
    }

    
    
    public function bulkApprove(Request $request)
    {
        try {
            $request->validate(['ids' => 'required|array', 'ids.*' => 'exists:venues,id']);
            Item::whereIn('id', $request->ids)->update(['approved' => 'yes']);

            Log::info('Bulk venue approval', [
                'venue_ids' => $request->ids,
                'user_id' => auth()->id()
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Failed to bulk approve venues', [
                'venue_ids' => $request->ids,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to approve venues: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function updatePrice(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:items,id',
                'price_per_day' => 'required|numeric|min:0'
            ]);

            $venue = Item::findOrFail($request->id);
            $venue->update(['price_per_day' => $request->price_per_day]);

            Log::info('Venue price updated', [
                'venue_id' => $venue->id,
                'price_per_day' => $request->price_per_day,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Price updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed for price update', [
                'venue_id' => $request->id,
                'errors' => $e->errors(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->errors()['price_per_day'] ?? ['Invalid input'])
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to update venue price', [
                'venue_id' => $request->id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update price: ' . $e->getMessage()
            ], 500);
        }
    }
    
    
    
    public function edit($slug)
    {
        $item = Item::where('slug', $slug)->firstOrFail();
        return view('admin.edit', compact('item'));
    }
    
    public function destroy($slug)
    {
        try {
            $item = Item::where('slug', $slug)->firstOrFail();
            $item->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Failed to delete item: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete item: ' . $e->getMessage()
            ], 500);
        }
    }
    public function update(Request $request, $slug)
    {
        $item = Item::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:items,slug,' . $item->id,
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024', // 1MB each
            'gallery_images' => 'nullable|array|max:3',
            'location' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0.01',
            'item_type' => 'required|string|in:Event Space,Chairs and Tables,Tents and Canopies,Sound Equipment,Lighting Equipment,Projectors and Screens,Catering Equipment,Party Decorations,Vehicles,Portable Toilets,Generator Sets,Air Conditioning Units,Photography Equipment,Stage Platforms,Costumes and Props',
            'category' => 'required|string|in:Prop Items,Sets,Decorations,Services',
            'discount' => 'nullable|numeric|min:0|max:100',
            'tags' => 'nullable|string|max:255',
            'amenities_description' => 'nullable|string',
            'availability_days' => 'nullable|array',
            'availability_days.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'rules' => 'nullable|string',
            'status' => 'required|in:available,unavailable',
            'approved' => 'required|in:yes,no',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        $tags = $request->tags ? array_map('trim', explode(',', $request->tags)) : [];
        $tags = array_filter($tags);
        if (count($tags) > 10) {
            return redirect()->route('admin.venues')->withErrors(['tags' => 'Maximum 10 tags allowed.'])->withInput();
        }

        $validated['tags'] = $tags;

        try {
            // Handle primary image upload
            if ($request->hasFile('image_path')) {
                // Delete old image if exists
                if ($item->image_path && Storage::exists($item->image_path)) {
                    Storage::delete($item->image_path);
                }
                $validated['image_path'] = $request->file('image_path')->store('items', 'public');
            }

            // Handle gallery images upload
            if ($request->hasFile('gallery_images')) {
                // Delete old gallery images if exists
                if ($item->gallery_images) {
                    foreach ($item->gallery_images as $image) {
                        if (Storage::exists($image)) {
                            Storage::delete($image);
                        }
                    }
                }
                $galleryImages = [];
                foreach ($request->file('gallery_images') as $image) {
                    $galleryImages[] = $image->store('items/gallery', 'public');
                }
                $validated['gallery_images'] = $galleryImages;
            }

            // Handle availability_days
            $validated['availability_days'] = $request->availability_days ?? [];

            // Generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['name'] . '-' . Str::random(6));
            } else {
                $validated['slug'] = Str::slug($validated['slug']);
            }

            $item->update($validated);
            return redirect()->route('admin.venues')->with('success', 'Item updated successfully');
        } catch (\Exception $e) {
            Log::error('Failed to update item: ' . $e->getMessage());
            return redirect()->route('admin.venues')->withErrors(['error' => 'Failed to update item: ' . $e->getMessage()])->withInput();
        }
    }
}