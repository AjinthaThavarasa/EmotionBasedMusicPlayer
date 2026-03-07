<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Story;
use Illuminate\Support\Facades\DB;

class StoryController extends Controller
{
    /**
     * Show all stories for a given emotion (by name)
     *
     * @param string $emotion
     * @return \Illuminate\View\View
     */
    public function showStories($emotion)
{
    $emotionName = strtolower($emotion);

    $emotionRecord = DB::table('emotions')->where('name', $emotionName)->first();

    if (!$emotionRecord) {
        return view('layouts.User.stories', [
            'stories' => collect(),
            'emotion' => ucfirst($emotionName)
        ]);
    }

    $stories = Story::where('emotion_id', $emotionRecord->id)->get();

    // Pass exact name from DB (case-correct)
    $emotion = $emotionRecord->name;

    return view('layouts.User.story', compact('stories', 'emotion'));
}

}
