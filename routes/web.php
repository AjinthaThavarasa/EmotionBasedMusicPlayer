<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmotionController;
use App\Http\Controllers\DiaryController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');
Route::get('/login', function () {
    return view('layouts.ContactUs');
})->name('ContactUs');

Route::get('/ContactUs', function () {
    return view('layouts.ContactUs');
})->name('ContactUs');

Route::get('/AboutUS', function () {
    return view('layouts.AboutUs');
})->name('AboutUs');

Route::get('/Help', function () {
    return view('layouts.Help');
})->name('Help');

// Route::get('/Login', function () {
//     return view('layouts.Login.login');
// })->name('login');

// Route::get('/Register', function () {
//     return view('layouts.Register.register');
// })->name('register');

Route::get('/ForgetPassword', function () {
    return view('layouts.Login.forget_password');
})->name('forgetpassword');

// Route::get('/admin_dashboard', function () {
//     return view('layouts.Admin.admin_dashboard');
// })->name('admin_dashboard');

// Route::get('/user_dashboard', function () {
//     return view('layouts.User.user_dashboard');
// })->name('user_dashboard');

// Route::get('/admin/dashboard', function() {
//     return view('layouts.Admin.admin_dashboard');
// })->middleware('auth')->name('admin_dashboard');

// // User Dashboard
// Route::get('/dashboard', function() {
//     return view('layouts.User.user_dashboard');
// })->middleware('auth')->name('user_dashboard');
Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
Route::post('/login', [LoginController::class, 'loginsubmit'])->name('login_submit');
Route::post('/admin/logout', [LoginController::class, 'adminLogout'])->name('admin.logout');
Route::post('/user/logout', [LoginController::class, 'userLogout'])->name('user.logout');

Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', function () {
        return view('layouts.User.user_app');
    })->name('user_dashboard');

    Route::post('/detect-emotion', [EmotionController::class, 'detectEmotion'])
        ->name('detect.emotion');

    Route::post('/save-emotion', [UserController::class, 'saveEmotion']);
    Route::get('/options', [UserController::class, 'options']);
    Route::get('/music', [UserController::class, 'music']);


    Route::get('/diary', [DiaryController::class, 'index'])
        ->name('diary.index');

    Route::get('/diary/create', [DiaryController::class, 'create'])
        ->name('diary.create');

    Route::post('/diary', [DiaryController::class, 'store'])
        ->name('diary.store');

    Route::get('/diary/{id}', [DiaryController::class, 'show'])
        ->name('diary.show');

    Route::get('/admin/dashboard', function () {
        return view('layouts.Admin.admin_dashboard');
    })->name('admin.dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('user.index'); // Show all users
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit'); // Edit user
    Route::put('/users/{id}', [UserController::class, 'update'])->name('user.update'); // Update user
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});
