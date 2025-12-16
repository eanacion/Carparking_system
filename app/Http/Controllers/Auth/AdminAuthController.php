<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.login');   // resources/views/admin/login.blade.php
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login ONLY for users where user_type = 'admin'
        if (Auth::attempt([
            'email'     => $request->email,
            'password'  => $request->password,
            'user_type' => 'admin',
        ])) {
            // Regenerate session to prevent fixation
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        // If we reach here, login failed
        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ])->onlyInput('email');
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Clear session    
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been logged out.');
    }
}
