<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use App\Models\Video;
use App\Models\Story;
use Illuminate\Support\Facades\DB;

class ContentController extends Controller
{
    public function playSongs($emotionId)
    {
        $emotion_id = session('emotion_id');

        $songs = Song::where('emotion_id', $emotion_id)->get();

        return view('user.music', compact('songs'));
    }

    // WATCH VIDEOS

    public function watchVideos($emotionName)
    {

        $emotionName = strtolower($emotionName);


        $emotionRecord = DB::table('emotions')->where('name', $emotionName)->first();


        if (!$emotionRecord) {
            $emotion = $emotionName;
            return view('layouts.User.video', [
                'videos' => collect(),
                'emotion' => $emotion
            ]);
        }


        $videos = Video::where('emotion_id', $emotionRecord->id)->get();
        $emotion = $emotionRecord->name;
        return view('layouts.User.video', compact('videos', 'emotion'));
    }


    public function readStories($emotionId)
    {
 $emotion_id = session('emotion_id');

        $stories = Story::where('emotion_id', $emotionId)->get();
        $emotion = DB::table('emotions')->where('id', $emotionId)->value('name');
        return view('layouts.User.story', compact('stories', 'emotion'));
    }
}
