<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ======================
// AUTH MIDDLEWARE AREA
// ======================
Route::middleware(['auth'])->group(function () {

    // CHAT PAGE
    Route::get('/chat', function () {
        return view('chat');
    })->name('chat');

    // SEND CHAT
    Route::post('/chat/send', [ChatController::class, 'send'])
        ->name('chat.send');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ======================
    // UPGRADE PRO (SAAS)
    // ======================
    Route::post('/upgrade-pro', function () {

        $user = auth()->user();
        $user->plan = 'pro';
        $user->save();

        return back()->with('success', 'Upgrade berhasil 🚀');
    })->name('upgrade.pro');

});

require __DIR__.'/auth.php';