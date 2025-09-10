<?php

namespace App\Http\Controllers;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
public function index()
{
    $latestVenues = Item::latest()->take(10)->get();
    $bookings = auth()->check() ? auth()->user()->bookings()->with('item')->latest()->paginate(5) : collect();

    return view('home', compact('latestVenues', 'bookings'));
}
    public function mylisting()
    {
        $venues = Item::where('user_id', Auth::id())->get();
        return view('mylisting', compact('venues'));
    }
public function destroy(Venue $venue)
    {
        // Check if the authenticated user owns the venue
        if ($venue->user_id !== Auth::id()) {
            return redirect()->route('venues.my-listings')->with('error', 'Unauthorized action: You do not own this venue.');
        }

        try {
            $venue->delete();
            return redirect()->route('venues.my-listings')->with('success', 'Venue deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('venues.my-listings')->with('error', 'Failed to delete venue: ' . $e->getMessage());
        }
    }

}
