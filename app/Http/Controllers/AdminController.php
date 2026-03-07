<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use App\Models\Video;
use App\Models\Story;
use App\Models\Diary;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\HealingLog;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
{
    $totalUsers   = User::count();
    $totalSongs   = Song::count();
    $totalVideos  = Video::count();
    $totalStories = Story::count();
    $totalMembers = User::where('role', 'user')->count();
    $diaryWriters = Diary::distinct('user_id')->count('user_id');
    $activeUsers  = User::whereDate('updated_at', Carbon::today())->count();

    return view('layouts.Admin.admin_dashboard', compact(
        'totalUsers',
        'totalSongs',
        'totalVideos',
        'totalStories',
        'totalMembers',
        'diaryWriters',
        'activeUsers'
    ));
}
    
public function recoveryAnalytics()
{
    $users = User::where('role', 'user')->get();
    $analytics = [];

    foreach ($users as $user) {

         $logs = HealingLog::where('user_id', $user->id)
                ->where('improved', 1) // only successful recovery
                ->get();

    $total = $logs->count();

    $improved = $logs->count(); // since already filtered

    $satisfied = $logs->where('satisfied', 1)->count();

    $percentage = $total > 0
        ? round(($improved / $total) * 100, 2)
        : 0;

    $emotionFlow = $logs->map(function ($log) {
        return $log->initial_emotion . " → " . ($log->final_emotion ?? 'N/A');
    });

    $analytics[] = [
        'username' => $user->username,
        'total' => $total,
        'improved' => $improved,
        'satisfied' => $satisfied,
        'percentage' => $percentage,
        'emotionFlow' => $emotionFlow
    ];
}
    return view('layouts.Admin.recovery_analytics', compact('analytics'));
}
public function downloadRecoveryCSV()
{
    $filename = "recovery_analytics.csv";

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];

    $columns = ['Username', 'Total Sessions', 'Improved', 'Satisfied', 'Recovery Rate (%)'];

    $callback = function () use ($columns) {

        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {

            $total = HealingLog::where('user_id', $user->id)->count();

            $improved = HealingLog::where('user_id', $user->id)
                ->where('improved', 1)
                ->count();

            $satisfied = HealingLog::where('user_id', $user->id)
                ->where('satisfied', 1)
                ->count();

            $percentage = $total > 0
                ? round(($improved / $total) * 100, 2)
                : 0;

            fputcsv($file, [
                $user->username,
                $total,
                $improved,
                $satisfied,
                $percentage
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
public function myAnalytics()
    {
        $userId = auth()->id();

        // Total Healing Attempts
        $totalAttempts = HealingLog::where('user_id', $userId)->count();

        // Improved Sessions Count
        $improvedCount = HealingLog::where('user_id', $userId)
            ->where('improved', 1)
            ->count();

        // Satisfied Sessions Count
        $satisfiedCount = HealingLog::where('user_id', $userId)
            ->where('satisfied', 1)
            ->count();

        // Emotion Distribution (Initial Emotions Only)
        $emotionStats = HealingLog::where('user_id', $userId)
            ->select('initial_emotion', DB::raw('count(*) as total'))
            ->groupBy('initial_emotion')
            ->pluck('total', 'initial_emotion');

        // Recovery Rate Calculation
        $recoveryRate = $totalAttempts > 0
            ? round(($improvedCount / $totalAttempts) * 100, 2)
            : 0;

        // ✅ First Emotion (Earliest Initial Emotion)
        $firstEmotion = HealingLog::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->value('initial_emotion');

        // ✅ Latest Emotion
        $lastRecord = HealingLog::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->first();

        $latestEmotion = null;

        if ($lastRecord) {
            $latestEmotion = $lastRecord->final_emotion 
                ? $lastRecord->final_emotion 
                : $lastRecord->initial_emotion;
        }

        return view('layouts.User.user_analytics', compact(
            'totalAttempts',
            'improvedCount',
            'satisfiedCount',
            'emotionStats',
            'recoveryRate',
            'firstEmotion',
            'latestEmotion'
        ));
    }
}

