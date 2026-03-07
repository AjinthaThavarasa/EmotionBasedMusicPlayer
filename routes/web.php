<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmotionController;
use App\Http\Controllers\DiaryController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\CreateMusicController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\DiaryPinController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\CreateVideoController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\CreateStoryController;
use App\Http\Controllers\HealingController;
use App\Http\Controllers\AdminController;


// ------------------------
// Public Routes
// ------------------------


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Static pages
Route::get('/AboutUS', function () {
    return view('layouts.AboutUs');
})->name('AboutUs');

Route::get('/ContactUs', function () {
    return view('layouts.ContactUs');
})->name('ContactUs');

Route::get('/Help', function () {
    return view('layouts.Help');
})->name('Help');

// Auth routes
Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login/submit', [LoginController::class, 'loginsubmit'])->name('login_submit');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.reset.form');
Route::post('/forgot-password/submit', [ForgotPasswordController::class, 'updatePassword'])->name('password.reset.submit');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');

Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact/submit', [ContactController::class, 'submitForm'])->name('contact.submit');

Route::post('/ai-chat', [HealingController::class, 'aiChat']);


// ------------------------
// Protected Routes (Authenticated Users)
// ------------------------
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/user/dashboard', function () {
        return view('layouts.User.user_dashboard');
    })->name('user_dashboard');

    Route::get('/user/app', function () {
        return view('layouts.User.user_app');
    })->name('user_app');

    // Route::get('/admin/dashboard', function () {
    //     return view('layouts.Admin.admin_dashboard');
    // })->name('admin.dashboard');

    Route::get('/admindashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get(
        '/admin/user/status/{id}',
        [UserController::class, 'toggleStatus']
    )->name('user.status');

    Route::get('/profile', [UserController::class, 'profile'])
        ->middleware('auth')
        ->name('user.profile');

    Route::get('/feedback', [ReplyController::class, 'feedbackindex'])->name('feedbacktabel');
    Route::get('/feedback/reply/{id}', [ReplyController::class, 'reply'])->name('contact.reply');
    Route::post('/feedback_replysent/{id}', [ReplyController::class, 'sendReply'])->name('contact.sendReply');

    // Show songs based on detected emotion
    Route::get('/songs/{emotion}', [SongController::class, 'showSongs'])->name('songs.emotion');

    // Play specific song
    Route::get('/play-song/{id}', [SongController::class, 'playSong'])->name('song.play');

    Route::get('/songs/{emotionId}', [ContentController::class, 'playSongs'])->name('user.songs');

    // Videos
    Route::get('/videos/{emotion}', [ContentController::class, 'watchVideos'])->name('user.videos');
    // Stories
    // Route::get('/stories/{emotionId}', [ContentController::class, 'readStories'])->name('user.stories');

    Route::get('/songs', function () {
        return view('layouts.User.songs');
    })->name('PlaySongs');

    Route::get('/videos', function () {
        return view('layouts.User.video');
    })->name('Watch_Vedio');



    Route::get('/stories/{emotion}', [StoryController::class, 'showStories'])->name('user.stories');

    // Diary routes
    Route::get('/diary', [DiaryController::class, 'index'])->name('diary.index');
    Route::get('/diary/create', [DiaryController::class, 'create'])->name('diary.create');
    Route::post('/diary', [DiaryController::class, 'store'])->name('diary.store');
    Route::get('/diary/{id}', [DiaryController::class, 'show'])->name('diary.show');
    Route::get('/diary/{id}/edit', [DiaryController::class, 'edit'])->name('diary.edit');
    Route::put('/diary/{id}', [DiaryController::class, 'update'])->name('diary.update');
    Route::delete('/diary/{id}', [DiaryController::class, 'destroy'])->name('diary.destroy');

    Route::get('/diary_pin', [DiaryPinController::class, 'showPinForm'])->name('diary.pin');
    Route::post('/diary/pin/verify', [DiaryPinController::class, 'verifyOrSetPin'])->name('diary.pin.verify');

    Route::get('songs', [CreateMusicController::class, 'index'])->name('Song_management');
    Route::get('music/create', [CreateMusicController::class, 'createsongs'])->name('music_create');
    Route::post('/Storesong', [CreateMusicController::class, 'storemusic'])->name('Store_music');
    Route::delete('/music/{id}', [CreateMusicController::class, 'destroy'])->name('music.destroy');

    Route::get('/videos', [CreateVideoController::class, 'index'])->name('Video_management');
    Route::get('/createForm', [CreateVideoController::class, 'createForm'])->name('video_create');
    Route::post('/videos/store', [CreateVideoController::class, 'store'])->name('video_store');
    Route::delete('/videos/delete/{id}', [CreateVideoController::class, 'destroy'])->name('video_delete');

    Route::get('/stories', [CreateStoryController::class, 'index'])->name('stories.index');
    Route::get('/CreateForm', [CreateStoryController::class, 'create'])->name('stories.create');
    Route::post('/stories/store', [CreateStoryController::class, 'store'])->name('stories.store');
    Route::delete('admin/stories/{story}', [CreateStoryController::class, 'destroy'])->name('stories.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');

    // Emotion detection routes
    Route::post('/detect-emotion', [EmotionController::class, 'detectEmotion'])
        ->name('detect.emotion');

    Route::post('/saveEmotion', [EmotionController::class, 'saveEmotion'])
        ->name('save.emotion');

    Route::get('/ai-consult', function () {
        return view('layouts.User.ai_consult');
    })->name('ai.consult');

    Route::post('/healing-response', [HealingController::class, 'storeHealing']);
    Route::get('/recovery-analytics', [HealingController::class, 'analytics']);

    Route::get('/admin/analytics', [HealingController::class, 'adminAnalytics'])->name('admin.analytics');
    Route::get('/admin/analytics/download', [HealingController::class, 'downloadAnalytics'])->name('analytics.download');
    Route::post('/final-emotion-check', [HealingController::class, 'finalEmotionCheck']);
    Route::post('/detect-emotion-from-image', [EmotionController::class, 'detectFromBase64']);
    Route::post('/start-healing', [HealingController::class, 'startHealing']);
    

    Route::get('/my-analytics', [AdminController::class, 'myAnalytics'])
        ->name('user.analytics');

    Route::get('/admin/recovery-analytics', [AdminController::class, 'recoveryAnalytics'])
        ->name('admin.recovery');

    Route::get('/admin/recovery-analytics/csv', [AdminController::class, 'downloadRecoveryCSV'])
        ->name('admin.recovery.csv');

        Route::post('/store-emotion-log', [EmotionController::class, 'storeLog']);
        Route::get('/emotion-report', [HealingController::class, 'index'])->name('emotion.report');
Route::get('/emotion-report/csv', [HealingController::class, 'downloadCSV'])->name('emotion.report.csv');
Route::get('/emotion/latest-scan', [EmotionController::class, 'getLatestScan'])->name('emotion.latest');
});
