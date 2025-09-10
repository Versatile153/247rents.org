<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        \Log::info('Login attempt', ['email' => $request->email]);

        $this->validateLogin($request);

        if ($this->hasTooManyLoginAttempts($request)) {
            \Log::warning('Too many login attempts', ['email' => $request->email]);
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            \Log::info('Login successful', ['email' => $request->email]);
            return $this->sendLoginResponse($request);
        }

        \Log::warning('Login failed', ['email' => $request->email]);
        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }
}