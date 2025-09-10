<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Subscriber;
use App\Models\User;
use Carbon\Carbon;

    use App\Models\Feedback;
class AdminLoginController extends Controller
{
 
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->is_admin) {
                $request->session()->regenerate();
                return redirect()->intended('/admin/dashboard'); // Changed from /admin/bookings
            }
            Auth::logout();
            return back()->withErrors(['email' => 'You are not authorized to access the admin panel.']);
        }

        return back()->withErrors(['email' => 'Invalid credentials provided.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
    
    
    
    public function index()
    {
        $bookingsCount = Booking::whereMonth('start_date', Carbon::now()->month)
            ->whereYear('start_date', Carbon::now()->year)
            ->count();

        $contactsCount = Contact::count();

        $subscribersCount = Subscriber::count();

        return view('admin.dashboard', compact('bookingsCount', 'contactsCount', 'subscribersCount'));
    }
    
    
    
    
    

public function feedback()
{
    $feedbacks = Feedback::orderBy('created_at', 'desc')->paginate(10); // 10 per page
    return view('admin.feedback', compact('feedbacks'));
}

    
    
    
    
}