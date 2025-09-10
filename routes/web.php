<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TransferController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\BookingsController;
use App\Http\Controllers\VenueManageController;
use App\Http\Controllers\BlogController;
use App\Models\Blog;
use App\Http\Controllers\SubscriberController;

use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminController;

use App\Http\Controllers\AdminUserController;

use App\Http\Controllers\SupportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::firstOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'google_id' => $googleUser->getId(),
        'password' => bcrypt(Str::random(16)),
    ]);

    Auth::login($user);
    return redirect('/home');
});
Route::get('/', function () {
  
    return view('welcome');
});
Route::get('/list/space', function () {
    return view('space');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/naijabet', function () {
    return view('naija');
});

// Route::get('/community', function () {
//     return view('community');
// });
// Route::get('/link', function () {
//     return view('link');
// });

Route::get('/faqs', function () {
    return view('pages.faq');
});

Route::get('/terms', function () {
    return view('pages.myterms');
});

Route::get('/markets', function () {
    return view('market');
});

Route::get('/trading/rules', function () {
    return view('rules');
});

Route::get('/privacy', function () {
    return view('pages.terms');
});


Route::get('/userlevel', function () {
    return view('pages.level');
});



// Route::get('/txnstatus', function () {
//     return view('pages.status');
// });


// Route::get('/myrefs', function () {
//     return view('pages.ref');
// });




// Route::get('/mywithdrawal', function () {
//     return view('pages.withdrawal');
// });
Route::get('/mygames', function () {
    return view('pages.game');
})->middleware('auth');


Route::get('/hows', function () {
    return view('pages.hows');
});


Route::get('/trends', function () {
    return view('trend');
});

Auth::routes(); 

Route::get('/refbonus', function () {
    return view('ref');
});


Route::get('/weeklybonus', function () {
    return view('weekly');
});
Route::get('/blogs', function () {
    $blogs = Blog::all(); // Fetch all blog posts
    return view('blog1', compact('blogs'));
});

Route::get('/testimonials', function () {
    return view('testimonials');
});

Route::get('/privacy', function () {
    return view('privacy');
});
Route::get('/games', function () {
    return view('game');
});
Route::get('/footballgame', function () {
    return view('footballgame');
});

Route::get('/invest', function () {
    return view('invest');
});
Route::get('/venue', function () {
    return view('blog');
});


Route::get('/contact', function () {
    return view('contact');
});





Route::put('/venues/{venue}', [VenueController::class, 'update'])
    ->name('venues.update')
    ->middleware('auth');



Route::get('/venues/{venue}/edit', [VenueController::class, 'edit'])
    ->name('venues.edit')->middleware('auth')
    ->middleware('auth');
Route::get('/247rents/search', [VenueController::class, 'index'])->name('venues.index');
Route::get('/247rent/support', [VenueController::class, 'support'])->name('venues.support')->middleware('auth');
Route::get('/item/{slug}', [VenueController::class, 'show'])->name('venues.show')->middleware('auth');
Route::get('/create', [VenueController::class, 'create'])->name('venues.create')->middleware('auth');

Route::post('/items', [VenueController::class, 'store'])->name('items.store');
Route::post('/bookings/store', [App\Http\Controllers\BookingsController::class, 'store'])->name('bookings.store');
Route::post('/venues/{id}/book', [VenueController::class, 'book'])->name('venues.book');


Route::get('/test-booking', function () {
    return 'It works!';
})->name('test.booking');
Route::get('/my-listings', [App\Http\Controllers\HomeController::class, 'mylisting'])->name('venues.my-listings');

Route::delete('/venues/{venue}', [App\Http\Controllers\HomeController::class, 'destroy'])->name('venues.destroy')->middleware('auth');
Route::fallback(function () {
    Log::error('Route not found', ['url' => request()->url(), 'method' => request()->method()]);
    return response()->json(['error' => 'Route not found'], 404);
});





Route::get('/profile/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change-password')->middleware('auth');
Route::post('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password')->middleware('auth');



Route::middleware(['auth'])->group(function () {
    Route::get('/bookings/{booking}', [BookingsController::class, 'show'])->name('bookings.show');

});
  Route::middleware(['auth'])->group(function () {
    Route::get('/mybookings', [BookingsController::class, 'myBookings'])->name('bookings.my-bookings');
});


    Route::get('/emails', [App\Http\Controllers\EmailController::class, 'create'])->name('admin.emails.create');
    Route::post('/emails/send', [App\Http\Controllers\EmailController::class, 'send'])->name('admin.emails.send');


Route::post('/admin/venues/update-rating', [VenueManageController::class, 'updateRating'])->name('admin-venues.update-rating');
    Route::get('/admin/247rents', [App\Http\Controllers\VenueManageController::class, 'AllVenues'])->name('admin.venues');
    Route::post('/admin/venues/toggle', [App\Http\Controllers\VenueManageController::class, 'toggle'])->name('admin-venues.toggle');
Route::get('/venues/{id}', [VenueManageController::class, 'show'])->name('admin-venues.show');
Route::post('/venues/bulk-approve', [VenueManageController::class, 'bulkApprove'])->name('admin-venues.bulk-approve');

Route::get('/bookings/{booking}/payment', [App\Http\Controllers\BookingsController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/process-payment', [App\Http\Controllers\BookingsController::class, 'processPayment'])->name('bookings.process-payment');
    
    Route::get('/bookings/{booking}', [App\Http\Controllers\BookingsController::class, 'show'])->name('bookings.show');
     Route::get('/bookings/{booking}/download-invoice', [App\Http\Controllers\BookingsController::class, 'downloadInvoice']);
    
    
    Route::get('/test-auth', function () {
    return auth()->check() ? 'Logged in as user ID: ' . auth()->id() : 'Not logged in';
})->middleware('web');
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware(['auth']);  // only require login, not email verified

Route::get('email/verify/{id}/{hash}', function($id, $hash) {
    return "Test route hit: id={$id}, hash={$hash}";
})->name('verification.verify.test');
Route::post('/contact', [VenueController::class, 'storeContact'])->name('contact.store');
Route::post('/admin/venues/update-price', [VenueManageController::class, 'updatePrice'])->name('admin-venues.update-price');
Route::post('/feedback', [VenueController::class, 'storeFeedback'])->name('feedback.store');
Route::get('/autocomplete', [VenueController::class, 'autocomplete'])->name('autocomplete');
Route::get('/items/create', [App\Http\Controllers\ItemController::class, 'create'])->name('items.create');
Route::post('/items', [App\Http\Controllers\ItemController::class, 'store'])->name('items.store');
Route::get('/items/{slug}', [App\Http\Controllers\BookingsController::class, 'show'])->name('items.show');

Route::post('/support', [SupportController::class, 'store'])->name('support.store');
Route::get('/bookings/{booking}', [BookingsController::class, 'showmy'])->name('bookings.show');
Route::get('/247rentreviews', [BookingsController::class, 'reviews']);
Route::get('/my/notifications', [BookingsController::class, 'notify']);










Route::middleware(['auth'])->group(function () {
    Route::get('/admin/contact', [AdminController::class, 'adminContact'])->name('admin.contact');
    Route::post('/admin/email/individual', [AdminController::class, 'sendIndividualEmail'])->name('admin.email.individual');
    Route::post('/admin/email/bulk', [AdminController::class, 'sendBulkEmail'])->name('admin.email.bulk');
});


Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::post('/bookings/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.booking.status');
});

Route::post('admin/contact/delete/{id}', [AdminController::class, 'deleteContact'])->name('admin.contact.delete');
Route::post('admin/contact/clear', [AdminController::class, 'clearAllContacts'])->name('admin.contact.clear');
// routes/web.php

// web.php
Route::middleware('auth')->group(function () {
    Route::get('/settings', [UserController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [UserController::class, 'update'])->name('settings.update');
});

Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscriber.store');


Route::post('/accept-cookies', function () {
    return response()->json(['message' => 'Cookie accepted'])->cookie('cookie_accepted', true, 60 * 24 * 365);
})->name('cookie.accept');



Route::get('/test-500', function () {
    abort(500);
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


Route::get('/admin/dashboard', [AdminLoginController::class, 'index'])->name('admin.dashboard');


Route::get('/admin/feedback', [AdminLoginController::class, 'feedback'])->name('admin.feedback');

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');



Route::post('/admin/items/update-tags', [ItemController::class, 'updateTags'])->name('admin-items.update-tags');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::post('/admin/users/delete', [AdminUserController::class, 'delete'])->name('admin.users.delete');
    Route::post('/admin/users/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
});

Route::post('/bookings/{id}/generate-invoice', [BookingsController::class, 'generateInvoice'])->name('bookings.generate-invoice');
Route::get('/bookings/{id}/download-invoice', [BookingsController::class, 'downloadInvoice'])->name('bookings.download-invoice');



Route::prefix('247rents')->middleware(['auth', 'admin'])->group(function () {
    // Edit item route
    Route::get('{slug}/edit', [VenueManageController::class, 'edit'])->name('admin-items.edit');

    // Delete item route
    Route::delete('{slug}', [VenueManageController::class, 'destroy'])->name('admin-items.destroy');
     Route::put('{slug}', [VenueManageController::class, 'update'])->name('admin-items.update');
});




Route::middleware('auth')->group(function () {
    Route::get('/multi-bookings/create', [App\Http\Controllers\MultiBookingsController::class, 'create'])->name('multi-bookings.create');
    Route::post('/multi-bookings/store', [App\Http\Controllers\MultiBookingsController::class, 'store'])->name('multi-bookings.store');
    Route::get('/multi-bookings/checkout', [App\Http\Controllers\MultiBookingsController::class, 'checkout'])->name('multi-bookings.checkout');
    Route::get('/multi-bookings/{multiBooking}', [App\Http\Controllers\MultiBookingsController::class, 'show'])->name('multi-bookings.show');
    Route::get('/multi-bookings/{multiBooking}/payment', [App\Http\Controllers\MultiBookingsController::class, 'payment'])->name('multi-bookings.payment');
    Route::post('/multi-bookings/{multiBooking}/process-payment', [App\Http\Controllers\MultiBookingsController::class, 'processPayment'])->name('multi-bookings.process-payment');
    Route::get('/multi-bookings/{multiBooking}/download-invoice', [App\Http\Controllers\MultiBookingsController::class, 'downloadInvoice'])->name('multi-bookings.download-invoice');
});
Route::put('/multi-bookings/{multiBooking}', [App\Http\Controllers\MultiBookingsController::class, 'update'])->name('multi-bookings.update');
Route::get('/multi-bookings/{multiBooking}', [App\Http\Controllers\MultiBookingsController::class, 'show'])->name('multi-bookings.show')->middleware('auth');

Route::get('/multi-bookings/{multiBooking}/download-invoice', [App\Http\Controllers\MultiBookingsController::class, 'downloadInvoice'])->name('multi-bookings.download-invoice');
    Route::post('/multi-bookings/{multiBooking}/generate-invoice', [App\Http\Controllers\MultiBookingsController::class, 'generateInvoice'])->name('multi-bookings.generate-invoice');
Route::get('/admin/bookings/multi/{booking}/edit', [App\Http\Controllers\MultiBookingsController::class, 'editMultiBooking'])->name('admin.bookings.multi.edit');
Route::put('/admin/bookings/multi/{booking}', [App\Http\Controllers\MultiBookingsController::class, 'updateMultiBooking'])->name('admin.bookings.multi.update');
