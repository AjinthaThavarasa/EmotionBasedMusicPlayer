<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBag;
use Illuminate\Support\Facades\Auth;


class RegisterController extends Controller
{
    public function show() {
        return view('layouts.Register.register');
}
public function register(Request $request) {
       
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'address' => 'required|string|max:255',
            'mobile' => 'required|string|max:10',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'password' => 'required|string|min:6|confirmed',
        ]);

        
            $user = User::create([
    'username' => $request->input('username'),
    'email'    => $request->input('email'),
    'address'  => $request->input('address'),
    'mobile'   => $request->input('mobile'),
    'dob'      => $request->input('dob'),
    'gender'   => $request->input('gender'),
    'password' => Hash::make($request->input('password')),
    'role'     => 'user', 
]);
 
      return redirect()->back()->with('success', 'Registered successfully! You can now login 🎧');
}
}
