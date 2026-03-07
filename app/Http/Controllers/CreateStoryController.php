<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\Emotion;
use Illuminate\Support\Facades\Storage;

class CreateStoryController extends Controller
{
    public function index()
    {
        $stories = Story::with('emotion')->get();
        return view('layouts.Admin.admin_story_management', compact('stories'));
    }

    // Show form to create new story
    public function create()
    {
        $emotions = Emotion::all();
        return view('layouts.Admin.admin_create_story', compact('emotions'));
    }

    // Store new story
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'emotion_id' => 'nullable|exists:emotions,id',
            'file' => 'required|mimes:pdf,doc,docx',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $filePath = $request->file('file')->store('stories', 'public');
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('stories/images', 'public') : null;

        Story::create([
            'title' => $request->title,
            'emotion_id' => $request->emotion_id,
            'file' => $filePath,
            'image' => $imagePath,
        ]);

        return redirect()->route('stories.index')->with('success', 'Story added successfully!');
    }

    

    // Delete story
    public function destroy(Story $story)
    {
        if ($story->file) Storage::disk('public')->delete($story->file);
        if ($story->image) Storage::disk('public')->delete($story->image);

        $story->delete();

        return redirect()->route('stories.index')->with('success', 'Story deleted successfully!');
    }
}
