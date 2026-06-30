<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm() {
        return view('auth.forgot-password');
    }

    public function sendPassword(Request $request) {
        $request->validate(['email' => 'required|email']);

        // Hardcoded check based on your old logic
        $valid_email = 'rameeshashahid2@gmail.com';
        $valid_password = 'pdji eoea basl lshc';

        if ($request->email === $valid_email) {
            Mail::raw("Dear Rameesha,\n\nYour password is: $valid_password", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Your PSO Password Recovery');
            });

            return back()->with('success', 'Password has been sent to your email!');
        }

        return back()->with('error', 'Email not found!');
    }
}