<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validate form input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Attempt login
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Regenerate session for security
            $request->session()->regenerate();

            // Redirect to intended page or home
            return redirect()->intended('/employees')->with('success', 'Welcome back!');
        }

        // 3. Failed login
        return back()->with('error', 'Invalid email or password. Please try again.');
    }

    public function logout()
    {
        Auth::logout(); // Log out the user

        // Invalidate and regenerate session
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}
