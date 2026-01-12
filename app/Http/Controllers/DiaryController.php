<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diary;
use Illuminate\Support\Facades\Auth;

class DiaryController extends Controller
{
     public function index()
    {
        $diaries = Diary::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('diary.index', compact('diaries'));
    }

   
    public function create()
    {
        return view('diary.create');
    }

    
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

    
    public function show($id)
    {
        $diary = Diary::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        return view('diary.show', compact('diary'));
    }
}
