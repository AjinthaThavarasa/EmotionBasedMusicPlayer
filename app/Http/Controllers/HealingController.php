<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HealingLog;
use App\Models\EmotionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
class HealingController extends Controller
{

    // ===============================
    // STEP 1: CREATE HEALING SESSION
    // ===============================
   public function startHealing(Request $request)
{
    if (!Auth::check()) {
        return response()->json(['error' => 'User not logged in'], 401);
    }

    $emotion = $request->emotion;

    if (!$emotion) {
        return response()->json(['error' => 'Emotion missing'], 400);
    }

    $log = HealingLog::create([
        'user_id' => Auth::id(),
        'initial_emotion' => strtolower($emotion),
        'final_emotion' => null,
        'attempt_number' => 1,
        'satisfied' => false,
        'improved' => false
    ]);

    return response()->json([
        'status' => 'started',
        'log_id' => $log->id
    ]);
}

    // ===============================
    // STEP 2: USER POPUP RESPONSE
    // ===============================
    public function storeHealing(Request $request)
    {
        $request->validate([
            'satisfied' => 'required|boolean'
        ]);

        $log = HealingLog::where('user_id', Auth::id())
            ->latest()
            ->first();

        if (!$log) {
            return response()->json(['error' => 'Session not found']);
        }

        $log->satisfied = $request->satisfied;
        $log->save();

        return response()->json([
            'redirect_ai' => !$request->satisfied
        ]);
    }

    // ===============================
    // STEP 3: FINAL EMOTION CHECK
    // ===============================
    public function finalEmotionCheck(Request $request)
{
    $request->validate([
        'emotion' => 'required|string'
    ]);

    $finalEmotion = strtolower(trim($request->emotion));

    $log = HealingLog::where('user_id', Auth::id())
        ->latest()
        ->first();

    if (!$log) {
        return response()->json([
            'error' => 'Healing session not found'
        ], 404);
    }

    $initialEmotion = strtolower(trim($log->initial_emotion));

    $negativeStates = ['sad', 'angry', 'fear', 'disgust'];
    $positiveStates = ['happy', 'neutral', 'surprise'];

    $improved = false;

    if (
        in_array($initialEmotion, $negativeStates) &&
        in_array($finalEmotion, $positiveStates)
    ) {
        $improved = true;
    }

    $log->final_emotion = $finalEmotion;
    $log->improved = $improved;
    $log->save();

    return response()->json([
        'initial' => $initialEmotion,
        'final' => $finalEmotion,
        'improved' => $improved
    ]);
}

    // ===============================
    // STEP 4: AI CONSULTATION
    // ===============================
    
public function aiChat(Request $request)
{
    $request->validate([
        'message' => 'required|string'
    ]);

    try {

        $apiKey = env('OPENROUTER_API_KEY');

        $response = Http::withOptions([
    'verify' => false
])->withHeaders([
    'Authorization' => 'Bearer ' . $apiKey,
    'Content-Type' => 'application/json',
    'HTTP-Referer' => 'http://localhost',
    'X-Title' => 'HeartBeat'
])->post('https://openrouter.ai/api/v1/chat/completions', [
    'model' => 'deepseek/deepseek-chat',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are a professional emotional support AI. Be empathetic and motivating. Keep reply under 120 words.'
        ],
        [
            'role' => 'user',
            'content' => $request->message
        ]
    ]
]);

        if (!$response->successful()) {
            return response()->json([
                'reply' => 'API Error: ' . $response->status()
            ]);
        }

        $data = $response->json();

        $reply = $data['choices'][0]['message']['content'] ?? "I'm here for you ❤️";

        return response()->json([
            'reply' => $reply
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'reply' => 'Connection Error: ' . $e->getMessage()
        ]);
    }
}


     public function index()
    {
        // All logs with user info
        $logs = EmotionLog::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // ── Summary Stats ──────────────────────────────
        $totalLogs       = $logs->count();
        $avgImprovement  = $logs->avg('improvement') ?? 0;
        $improved        = $logs->where('improvement', '>', 10)->count();
        $stable          = $logs->whereBetween('improvement', [-10, 10])->count();
        $declined        = $logs->where('improvement', '<', -10)->count();
        $totalUsers      = $logs->pluck('user_id')->unique()->count();

        // ── Per-user improvement averages ──────────────
        $userStats = EmotionLog::select(
                'user_id',
                DB::raw('AVG(improvement) as avg_improvement'),
                DB::raw('COUNT(*) as total_sessions'),
                DB::raw('MAX(improvement) as best_improvement'),
                DB::raw('MIN(improvement) as worst_improvement')
            )
            ->with('user:id,username')
            ->groupBy('user_id')
            ->orderByDesc('avg_improvement')
            ->get();

        // ── Day-wise average improvement (last 30 days) ─
        $dayWise = EmotionLog::select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('AVG(improvement) as avg_improvement'),
                DB::raw('COUNT(*) as sessions')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // ── Old emotion distribution ────────────────────
        $oldEmotionDist = EmotionLog::select(
                'old_emotion',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('old_emotion')
            ->orderByDesc('total')
            ->get();

        // ── New emotion distribution ────────────────────
        $newEmotionDist = EmotionLog::select(
                'new_emotion',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('new_emotion')
            ->orderByDesc('total')
            ->get();

        // ── Source breakdown: songs / videos / stories / diary
        // (based on which page triggered the log — we use old_emotion as proxy,
        //  or you can add a 'source' column to emotion_logs later)
        // For now, we show improvement by emotion transition pairs
        $transitionPairs = EmotionLog::select(
                'old_emotion',
                'new_emotion',
                DB::raw('COUNT(*) as count'),
                DB::raw('AVG(improvement) as avg_improvement')
            )
            ->groupBy('old_emotion', 'new_emotion')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return view('layouts.Admin.analytics', compact(
            'logs',
            'totalLogs',
            'avgImprovement',
            'improved',
            'stable',
            'declined',
            'totalUsers',
            'userStats',
            'dayWise',
            'oldEmotionDist',
            'newEmotionDist',
            'transitionPairs'
        ));
    }

    // ===============================
    // DOWNLOAD CSV
    // ===============================
    public function downloadCSV()
    {
        $logs = EmotionLog::with('user')->orderBy('created_at', 'desc')->get();

        $response = new StreamedResponse(function () use ($logs) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID', 'User ID', 'Username',
                'Old Emotion', 'Old Confidence',
                'New Emotion', 'New Confidence',
                'Improvement (%)', 'Created At'
            ]);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->user_id,
                    $log->user->username ?? 'Unknown',
                    $log->old_emotion,
                    $log->old_confidence,
                    $log->new_emotion,
                    $log->new_confidence,
                    $log->improvement,
                    $log->created_at,
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="emotion_logs.csv"');

        return $response;
    }
}

