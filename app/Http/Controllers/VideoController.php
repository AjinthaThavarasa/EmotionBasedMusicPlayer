<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\DB;

class VideoController extends Controller
{
    public function showVideos($emotion)
    {
        // Convert emotion to lowercase (same as SongController)
        $emotionName = strtolower($emotion);

        // Get emotion record from DB
        $emotionRecord = DB::table('emotions')->where('name', $emotionName)->first();

        // If no emotion record, return empty collection to Blade
        if (!$emotionRecord) {
            return view('layouts.User.video', [
                'videos' => collect(), // empty collection
                'emotion' => $emotionName
            ]);
        }

        // Get all videos for this emotion
        $videos = Video::where('emotion_id', $emotionRecord->id)->get();

        // Pass to Blade
        return view('layouts.User.video', compact('videos', 'emotion'));
    }
}
