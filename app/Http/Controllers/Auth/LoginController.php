<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('layouts.Login.login');
    }


    public function loginsubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();


            $role = Auth::user()->role ?? 'user';
if ($role === 'admin') {
    return redirect()->route('admin.dashboard')->with('success', 'Welcome to Our Admin DashBoard');
}
return redirect()->route('user_dashboard')->with('success', 'Welcome to Our DashBoard');


        return back()->withErrors([
            'email' => 'Invalid login credentials.',
        ])->withInput();
    }
}
public function adminLogout(Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/admin/login')->with('success', 'Admin logged out successfully!');
}

public function userLogout(Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/userlogin')->with('success', 'You have been logged out successfully!');
}
}