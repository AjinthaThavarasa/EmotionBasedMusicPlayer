<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Emotion;

class CreateVideoController extends Controller
{
     public function index()
    {
        $videos = Video::with('emotion')->latest()->get();
        return view('layouts.Admin.admin_videos_management', compact('videos'));
    }

    
    public function createForm()
    {
        $emotions = Emotion::all();
        return view('layouts.Admin.admin_video_create', compact('emotions'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'emotion_id'  => 'required|exists:emotions,id',
            'file_path'   => 'required|mimes:mp4,webm,ogg|max:51200', 
        ]);

        
        $path = $request->file('file_path')->store('videos', 'public');

        Video::create([
            'title'       => $request->title,
            'description' => $request->description,
            'emotion_id'  => $request->emotion_id,
            'file_path'   => $path,
        ]);

        return redirect()
            ->route('Video_management')
            ->with('success', 'Video uploaded successfully!');
    }

    public function destroy($id)
    {
        Video::findOrFail($id)->delete();

        return redirect()
            ->route('Video_management')
            ->with('success', 'Video deleted successfully!');
    }
}
