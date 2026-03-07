<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Show all users in admin panel
    public function index()
    {
        $users = User::all();
        return view('layouts.Admin.admin_user_management', compact('users'));
    }

    // Toggle user active / inactive status
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // Toggle status
        $user->status = !$user->status;
        $user->save();

        return redirect()->back()->with('success', 'User status updated successfully.');
    }

    // Save emotion detected from CNN model
    public function saveEmotion(Request $request)
    {
        // Validate request
        $request->validate([
            'emotion' => 'required|string|max:50'
        ]);

        // Store emotion in session
        session(['emotion' => $request->emotion]);

        return redirect('/options')->with('success', 'Emotion detected successfully.');
    }

    // Options page (music, video, diary, etc.)
    public function options()
    {
        $emotion = session('emotion');

        return view('options', compact('emotion'));
    }

    // User profile page
    public function profile()
    {
        return view('layouts.User.profile');
    }
}