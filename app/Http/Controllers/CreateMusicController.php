<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use App\Models\Emotion;

class CreateMusicController extends Controller
{
    public function index()
    {
        $songs = Song::with('emotion')->orderBy('id', 'desc')->get();
        return view('layouts.admin.admin_songs_management', compact('songs'));
    }

    public function createsongs()
    {
        $emotions = Emotion::all();
        return view('layouts.admin.admin_music_create', compact('emotions'));
    }

   public function storemusic(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'artist' => 'nullable|string|max:255',
        'mp3_url' => 'required|mimes:mp3,wav|max:20480', // 20MB max
        'emotion_id' => 'required|exists:emotions,id',
    ]);

    if ($request->hasFile('mp3_url')) {
        $file = $request->file('mp3_url');

        // Generate unique filename
        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

        // Store in storage/app/public/songs
        $file->storeAs('public/songs', $filename);

        // Accessible path for Blade
        $path = 'storage/songs/'.$filename;

    } else {
        return back()->withErrors(['mp3_url' => 'MP3/WAV file not found']);
    }

    // Save song in database
    Song::create([
        'title' => $request->title,
        'artist' => $request->artist,
        'mp3_url' => $path,
        'image_url'=> $request->image_url,
        'emotion_id' => $request->emotion_id,
    ]);

    return redirect()->route('Song_management')->with('success', 'Song uploaded successfully!');
}


    public function destroy($id)
    {
        $song = Song::findOrFail($id);
        $song->delete();
        return redirect()->route('Song_management')->with('success', 'Song deleted successfully!');
    }
}
