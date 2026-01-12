<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmotionController extends Controller
{
   public function detectEmotion(Request $request)
{
    $file = $request->file('image');

    $response = Http::attach(
        'image',
        fopen($file->getRealPath(), 'r'),
        $file->getClientOriginalName()
    )->post('http://127.0.0.1:5000/predict-emotion');

    return response()->json($response->json());
}

}
