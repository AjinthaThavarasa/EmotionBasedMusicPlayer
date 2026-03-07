<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DiaryPinController extends Controller
{
    
    

    // Show PIN form
    public function showPinForm()
    {
        
        $user = User::find(Auth::id()); 

        $hasPin = !is_null($user->diary_pin);

        return view('layouts.User.diary_pin', compact('hasPin'));
    }

    // Verify or set PIN
    public function verifyOrSetPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:4',
        ]);

        // Load the currently logged-in user
        /** @var User $user */
        $user = User::find(Auth::id());

        if (is_null($user->diary_pin)) {
            // First time: set PIN using User model
            $user->diary_pin = Hash::make($request->pin);
            $user->save(); // works because diary_pin is fillable in User model

            return redirect()->route('diary.create')->with('success', 'PIN set successfully!');
        } else {
            // Verify existing PIN
            if (Hash::check($request->pin, $user->diary_pin)) {
                return redirect()->route('diary.index');
            } else {
                return back()->withErrors(['pin' => 'Incorrect PIN. Try again.']);
            }
        }
    }

    // Show Diary index
    public function index()
    {
        return view('layouts.User.diary_index'); // Diary index page
    }
}
