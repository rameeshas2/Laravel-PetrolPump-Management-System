<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show the login page
    public function showLoginForm()
    {
        return view('auth.login'); // This points to resources/views/auth/login.blade.php
    }

    // Handle the login request
    public function login(Request $request)
    {
        // 1. Validate the input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Attempt to log the user in
        // 'remember' keeps the user logged in after the browser closes
        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate(); // Protects against session fixation

            return redirect()->intended('dashboard')
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        // 3. If login fails, redirect back with an error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out.');
    }
}