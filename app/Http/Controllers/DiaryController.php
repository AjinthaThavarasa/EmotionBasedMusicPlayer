<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diary;
use Illuminate\Support\Facades\Auth;

class DiaryController extends Controller
{
    // Show all diaries of logged user
    public function index()
    {
        $diaries = Diary::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('layouts.User.diary_index', compact('diaries'));
    }

    // Show create form
    public function create()
{
    $emotion = session('user_emotion_text');

    if (!$emotion) {
        $lastDiary = \App\Models\Diary::where('user_id', auth()->id())
                        ->latest()
                        ->first();

        $emotion = $lastDiary->mood ?? 'Neutral';
    }

    return view('layouts.User.diary_create', compact('emotion'));
}
    // Store diary
    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required',
            'content' => 'required'
        ]);

        Diary::create([
            'user_id' => Auth::id(),
            'mood' => $request->mood,
            'content' => $request->content
        ]);

        return redirect()->route('diary.index')
                         ->with('success', 'Diary saved successfully ❤️');
    }

    // Show single diary
    public function show($id)
    {
        $diary = Diary::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        return view('layouts.User.diary_show', compact('diary'));
    }
    // Show edit form
public function edit($id)
{
    $diary = Diary::where('id', $id)
                  ->where('user_id', Auth::id())
                  ->firstOrFail();

    return view('layouts.User.diary_edit', compact('diary'));
}

// Update diary
public function update(Request $request, $id)
{
    $request->validate([
        'content' => 'required'
    ]);

    $diary = Diary::where('id', $id)
                  ->where('user_id', Auth::id())
                  ->firstOrFail();

    $diary->content = $request->content;
    $diary->save();

    return redirect()->route('diary.index')
                     ->with('success', 'Diary updated successfully ✏️');
}

// Delete diary
public function destroy($id)
{
    $diary = Diary::where('id', $id)
                  ->where('user_id', Auth::id())
                  ->firstOrFail();

    $diary->delete();

    return redirect()->route('diary.index')
                     ->with('success', 'Diary deleted successfully 🗑️');
}

}
