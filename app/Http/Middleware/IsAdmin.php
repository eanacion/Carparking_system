<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // If not logged in, send to admin login
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Use 'usertype' column from users table
        if (Auth::user()->user_type !== 'admin') {
            return redirect()
                ->route('home')
                ->with('error', 'You are not allowed to access that page.');
        }

        return $next($request);
    }
}
