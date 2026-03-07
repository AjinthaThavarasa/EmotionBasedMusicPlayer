<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\EmotionLog;
use Illuminate\Support\Facades\Auth;
use App\Models\EmotionScan;

class EmotionController extends Controller
{
    // 🔹 Detect Emotion (Flask API call)
    public function detectEmotion(Request $request)
    {
//     {
//         $file = $request->file('image');

//         $response = Http::attach(
//             'image',
//             fopen($file->getRealPath(), 'r'),
//             $file->getClientOriginalName()
//         )->post('http://127.0.0.1:5000/predict-emotion');

//         return response()->json($response->json());
//     }

//     // 🔹 Save Emotion in Session
//     public function saveEmotion(Request $request)
//     {
//         $request->validate([
//             'emotion' => 'required|string'
//         ]);

//         // Convert to lowercase
//         $emotionText = strtolower($request->emotion);

//         // FER2013 Emotion Mapping
//         // 0=angry, 1=disgust, 2=fear, 3=happy, 4=sad, 5=surprise, 6=neutral
//         $emotionMap = [
//             'angry' => 0,
//             'disgust' => 1,
//             'fear' => 2,
//             'happy' => 3,
//             'sad' => 4,
//             'surprise' => 5,
//             'neutral' => 6
//         ];

//         $emotion_id = $emotionMap[$emotionText] ?? 6; // default neutral

//         // 🔥 Emotions that require healing check
//         $healingEmotions = ['sad', 'angry', 'fear', 'disgust'];

//         session([
//             'user_emotion'        => $emotion_id,
//             'user_emotion_text'   => $emotionText,
//             'needs_healing_check' => in_array($emotionText, $healingEmotions),
//             'healing_attempt'     => 1
//         ]);

//         return response()->json([
//             'status' => 'ok',
//             'emotion_saved' => $emotionText,
//             'healing_required' => in_array($emotionText, $healingEmotions)
//         ]);
        
//     }

//     public function detectFromBase64(Request $request)
// {
//     $image = $request->image;

//     $image = str_replace('data:image/jpeg;base64,', '', $image);
//     $image = base64_decode($image);

//     $tempPath = storage_path('app/temp.jpg');
//     file_put_contents($tempPath, $image);

//     $response = Http::attach(
//         'image',
//         fopen($tempPath, 'r'),
//         'temp.jpg'
//     )->post('http://127.0.0.1:5000/predict-emotion');

//     unlink($tempPath);

//     return response()->json($response->json());
// }
// public function storeLog(Request $request)
// {
//     EmotionLog::create([
//         'user_id' => Auth::id(),
//         'old_emotion' => $request->old_emotion,
//         'old_confidence' => $request->old_confidence,
//         'new_emotion' => $request->new_emotion,
//         'new_confidence' => $request->new_confidence,
//         'improvement' => $request->improvement,
//     ]);

//     return response()->json(['status' => 'saved']);
// }

        $file = $request->file('image');

        $response = Http::attach(
            'image',
            fopen($file->getRealPath(), 'r'),
            $file->getClientOriginalName()
        )->post('http://127.0.0.1:5000/predict-emotion');

        return response()->json($response->json());
    }

    // ─────────────────────────────────────────
    // STEP 2 : Save Emotion → DB + Session
    // ─────────────────────────────────────────
    public function saveEmotion(Request $request)
    {
        $request->validate([
            'emotion'    => 'required|string',
            'confidence' => 'nullable|numeric'
        ]);

        $emotionText = strtolower(trim($request->emotion));
        $confidence  = $request->confidence ?? 0.0;

        $emotionMap = [
            'angry'    => 0, 'disgust'  => 1,
            'fear'     => 2, 'happy'    => 3,
            'sad'      => 4, 'surprise' => 5,
            'neutral'  => 6
        ];

        $emotion_id      = $emotionMap[$emotionText] ?? 6;
        $healingEmotions = ['sad', 'angry', 'fear', 'disgust'];

        // ✅ Save to DB — persistent, works for every new user
        EmotionScan::create([
            'user_id'    => Auth::id(),
            'emotion'    => $emotionText,
            'confidence' => $confidence,
            'source'     => 'scan',
        ]);

        // Keep in session too (for same-page quick access)
        session([
            'user_emotion'        => $emotion_id,
            'user_emotion_text'   => $emotionText,
            'emotion_confidence'  => $confidence,
            'needs_healing_check' => in_array($emotionText, $healingEmotions),
            'healing_attempt'     => 1
        ]);

        return response()->json([
            'status'           => 'ok',
            'emotion_saved'    => $emotionText,
            'confidence_saved' => $confidence,
            'healing_required' => in_array($emotionText, $healingEmotions)
        ]);
    }

    // ─────────────────────────────────────────
    // STEP 3 : Detect from Base64 (recheck)
    // ─────────────────────────────────────────
    public function detectFromBase64(Request $request)
    {
        $image = str_replace('data:image/jpeg;base64,', '', $request->image);
        $image = base64_decode($image);

        $tempPath = storage_path('app/temp_' . Auth::id() . '.jpg');
        file_put_contents($tempPath, $image);

        $response = Http::attach(
            'image', fopen($tempPath, 'r'), 'temp.jpg'
        )->post('http://127.0.0.1:5000/predict-emotion');

        @unlink($tempPath);

        $data = $response->json();

        // ✅ Save recheck to DB (skip error faces)
        $skipEmotions = ['No Face Detected', 'Multiple Faces Detected'];
        if (!empty($data['emotion']) && !in_array($data['emotion'], $skipEmotions)) {
            EmotionScan::create([
                'user_id'    => Auth::id(),
                'emotion'    => strtolower($data['emotion']),
                'confidence' => $data['confidence'] ?? 0.0,
                'source'     => 'recheck',
            ]);
        }

        return response()->json($data);
    }

    // ─────────────────────────────────────────
    // STEP 4 : Get latest scan from DB
    //          (songs page uses this for comparison)
    // ─────────────────────────────────────────
    public function getLatestScan()
    {
        $scan = EmotionScan::where('user_id', Auth::id())
            ->where('source', 'scan')
            ->latest()
            ->first();

        return response()->json([
            'emotion'    => $scan->emotion    ?? 'neutral',
            'confidence' => $scan->confidence ?? 0.5,
        ]);
    }

    // ─────────────────────────────────────────
    // STEP 5 : Store Improvement Log
    // ─────────────────────────────────────────
    public function storeLog(Request $request)
    {
        EmotionLog::create([
            'user_id'        => Auth::id(),
            'old_emotion'    => $request->old_emotion,
            'old_confidence' => $request->old_confidence,
            'new_emotion'    => $request->new_emotion,
            'new_confidence' => $request->new_confidence,
            'improvement'    => $request->improvement,
        ]);

        return response()->json(['status' => 'saved']);
    }
    public function storeEmotionLog(Request $request)
{
    EmotionLog::create([
        'user_id'        => Auth::id(),
        'old_emotion'    => $request->old_emotion,
        'old_confidence' => $request->old_confidence,
        'new_emotion'    => $request->new_emotion,
        'new_confidence' => $request->new_confidence,
        'improvement'    => $request->improvement,
        'source'         => $request->source ?? 'songs',  // ✅ இதை சேருங்க
    ]);

    return response()->json(['status' => 'saved']);
}

}
