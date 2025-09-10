<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        // Only fetch approved items
        $query->where('approved', 'yes');

        // Apply search filters
        if ($category = $request->query('category')) {
            $query->where('category', $category);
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

        $items = $query->paginate(6);

        return view('items.index', compact('items'));
    }

    public function show($slug)
    {
        $item = Item::where('slug', $slug)->where('approved', 'yes')->with('images')->firstOrFail();
        return view('items.show', compact('item'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:items,slug',
                'short_description' => 'required|string',
                'long_description' => 'required|string',
                'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'gallery_images' => 'array|max:3',
                'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:1024',
                'location' => 'required|string|max:255',
                'price_per_day' => 'required|numeric|min:0',
                'item_type' => 'required|string|in:Event Space,Chairs and Tables,Tents and Canopies,Sound Equipment,Lighting Equipment,Projectors and Screens,Catering Equipment,Party Decorations,Vehicles,Portable Toilets,Generator Sets,Air Conditioning Units,Photography Equipment,Stage Platforms,Costumes and Props',
                'category' => 'required|string|in:Prop Items,Sets,Decorations,Services',
                'discount' => 'nullable|integer|min:0|max:100',
                'amenities_description' => 'nullable|string',
                'availability_days' => 'required|array',
                'availability_days.*' => 'string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
                'rules' => 'nullable|string',
            ]);

            $item = new Item();
            $item->name = $validated['name'];
            $item->slug = $validated['slug'] ?? null; // Allow model to handle auto-generation
            $item->short_description = $validated['short_description'];
            $item->long_description = $validated['long_description'];
            $item->location = $validated['location'];
            $item->price_per_day = $validated['price_per_day'];
            $item->item_type = $validated['item_type'];
            $item->category = $validated['category'];
            $item->discount = $validated['discount'] ?? 0;
            $item->amenities_description = $validated['amenities_description'] ?? 'nil';
            $item->availability_days = $validated['availability_days'];
            $item->rules = $validated['rules'] ?? null;
            $item->user_id = Auth::id();
            $item->approved = 'no';

            if ($request->hasFile('image_path')) {
                $item->image_path = $request->file('image_path')->store('items', 'public');
            }

            $item->save();

            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $image->store('item_images', 'public');
                    ItemImage::create([
                        'item_id' => $item->id,
                        'image_path' => $path,
                    ]);
                }
            }

            return redirect()->route('items.create')->with('success', 'Item created successfully! Awaiting approval.');
        } catch (\Exception $e) {
            \Log::error('Item creation failed: ' . $e->getMessage());
            return redirect()->route('items.create')->with('error', 'Failed to create item. Please try again.');
        }
    }
    
    
    
    
    
    
    
    public function updateTags(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:items,id',
                'tags' => 'required|json',
            ]);

            $item = Item::findOrFail($validated['id']);
            $tags = json_decode($validated['tags'], true);

            if (!is_array($tags)) {
                return response()->json(['success' => false, 'message' => 'Invalid tags format'], 400);
            }

            if (count($tags) > 40) {
                return response()->json(['success' => false, 'message' => 'Maximum 10 tags allowed'], 400);
            }

            $item->tags = array_unique(array_filter(array_map('trim', $tags)));
            $item->save();

            return response()->json(['success' => true, 'message' => 'Tags updated successfully']);
        } catch (\Exception $e) {
            \Log::error('Tag update failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update tags'], 500);
        }
    }
    
    
    
    
}