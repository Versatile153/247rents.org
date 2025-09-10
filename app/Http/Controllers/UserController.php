<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
   use App\Mail\DepositRewardNotification;
      use Illuminate\Support\Facades\Log;
      use App\Mail\CustomMessageMail;


class UserController extends Controller
{
    // UserController.php

public function edit()
{
    return view('settings', ['user' => auth()->user()]);
}

public function update(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'first_name' => 'required|string|max:255',
        'surname' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'required|string|max:20',
        'password' => 'nullable|string|min:8|confirmed', // optional password update
    ]);

    $user->first_name = $request->first_name;
    $user->surname = $request->surname;
    $user->email = $request->email;
    $user->phone = $request->phone;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully!');
}

}

