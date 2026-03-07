<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use Illuminate\Support\Facades\DB;

class SongController extends Controller
{
    public function showSongs($emotion)
    {
        // Convert emotion to lowercase for consistency
        $emotionName = strtolower($emotion); 

        // Get emotion record from DB
        $emotionRecord = DB::table('emotions')->where('name', $emotionName)->first();

        if (!$emotionRecord) {
            // No songs for this emotion
            return view('layouts.User.songs', [
                'songs' => collect(), // empty collection
                'emotion' => $emotionName
            ]);
        }

        // Get all songs for this emotion as a plain array
        $songs = Song::where('emotion_id', $emotionRecord->id)->get(); 

        // Pass to Blade
        return view('layouts.User.songs', compact('songs', 'emotion'));
    }
}
