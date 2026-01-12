<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('layouts.Admin.admin_user_management', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('layouts.Admin.admin_user_edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
           'address'  => 'nullable|string|max:255',
            'mobile'   => 'nullable|string|max:10',
            'dob'      => 'nullable|date',
            'gender'   => 'nullable|in:male,female,other',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);

        $user->username = $request->username;
        $user->email    = $request->email;
    $user->address  = $request->address;
        $user->mobile   = $request->mobile;
        $user->dob      = $request->dob;
        $user->gender   = $request->gender;

        // Update password only if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route('user.index')
            ->with('success', 'User updated successfully');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('user.index')
            ->with('success', 'User deleted successfully');
    }

    // CNN emotion save
public function saveEmotion(Request $request)
{
    session(['emotion' => $request->emotion]);
    return redirect('/options');
}

// Options page
public function options()
{
    $emotion = session('emotion');
    return view('options', compact('emotion'));
}

// Music page
public function music()
{
    $emotion = session('emotion');

    if($emotion=='sad') $category='motivational';
    else if($emotion=='happy') $category='happy';
    else if($emotion=='angry') $category='calm';
    else if($emotion=='fear') $category='confidence';
    else if($emotion=='disgust') $category='positive';
    else if($emotion=='surprise') $category='energetic';
    else $category='normal';

    $songs = \App\Models\Content::where('type','music')
             ->where('category',$category)
             ->get();

    return view('music', compact('songs','category'));
}

}
