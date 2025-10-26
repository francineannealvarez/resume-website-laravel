<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('login'); // login.blade.php
    }

    // Handle login POST
    public function login(Request $request)
    {
        // Validate
        $validator = Validator::make($request->all(), [
            'username' => ['required', 'alpha_num'],
            'password' => ['required', 'min:8'],
        ], [
            'username.required' => '⚠️ All fields are required!',
            'password.required' => '⚠️ All fields are required!',
            'username.alpha_num' => '⚠️ Username must only contain letters, numbers, or underscores.',
            'password.min' => '⚠️ Password must be at least 8 characters long.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Find user by username
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Login success
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('resume')->with('login_success', true);

        }

        return redirect()->back()
            ->withErrors(['login_error' => '⚠️ Invalid Username or Password'])
            ->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'You have been logged out.');
    }
}
