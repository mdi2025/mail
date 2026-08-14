<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $users = App\Models\User::latest()->get();
    $templates = App\Models\EmailTemplate::where('user_id', Illuminate\Support\Facades\Auth::id())->latest()->get();
    return view('welcome', compact('users', 'templates'));
})->middleware('auth')->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    
    // Mail sending
    Route::post('/mails', [\App\Http\Controllers\Api\MailController::class, 'store'])->name('web.mails.store');
    
    // Fetch All Mails
    Route::get('/mails/all', [\App\Http\Controllers\Api\MailController::class, 'getAllMails'])->name('web.mails.all');
    
    // Sync Mails from IMAP
    Route::get('/mails/sync', [\App\Http\Controllers\Api\MailController::class, 'syncGmail'])->name('web.mails.sync');
    
    // Read Mail
    Route::get('/mails/{mail}/read', [\App\Http\Controllers\Api\MailController::class, 'show'])->name('web.mails.read');
});

// Email template management routes
Route::resource('templates', \App\Http\Controllers\EmailTemplateController::class)->middleware('auth');

require __DIR__.'/auth.php';
