<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show login page
    public function showLogin()
    {
        return view('layouts.Login.login');
    }

    // Handle login
    public function loginsubmit(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $user = Auth::user();

        // Check if admin blocked the user
        if ($user->status == 0) {
            Auth::logout(); // immediately log out
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Admin blocked your email. You cannot log in.'
                ])->withInput();
        }

        $request->session()->regenerate();

        // Redirect based on role
        $role = $user->role ?? 'user';
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome to Admin Dashboard');
        }

        return redirect()->route('user_dashboard')->with('success', 'Welcome to user Dashboard');
    }

    // Invalid credentials
    return back()->withErrors([
        'email' => 'Invalid login credentials.',
    ])->withInput();
}


     public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logged out successfully');
    }
}


