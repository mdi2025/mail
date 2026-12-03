<?php

use App\Http\Controllers\MailWebController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MailWebController::class, 'index'])->middleware('auth')->name('home');

Route::get('/mail-hosts', [\App\Http\Controllers\MailHostController::class, 'index'])->middleware('auth')->name('mail-hosts.index');
Route::post('/mail-hosts', [\App\Http\Controllers\MailHostController::class, 'store'])->middleware('auth')->name('mail-hosts.store');
Route::post('/mail-hosts/bulk', [\App\Http\Controllers\MailHostController::class, 'bulkStore'])->middleware('auth')->name('mail-hosts.bulk');
Route::delete('/mail-hosts/{id}', [\App\Http\Controllers\MailHostController::class, 'destroy'])->middleware('auth')->name('mail-hosts.destroy');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/users/{user}/assign-email', [UserController::class, 'assignEmail'])->name('users.assign-email');
    Route::post('/users/{user}/assign-emails', [UserController::class, 'assignEmail'])->name('users.assign-emails');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Assigned Emails management
    Route::post('/assigned-emails/bulk', [\App\Http\Controllers\AssignedEmailController::class, 'bulkStore'])->name('assigned-emails.bulk');
    Route::resource('assigned-emails', \App\Http\Controllers\AssignedEmailController::class)->except(['create', 'edit', 'show']);
    Route::get('/emails', [\App\Http\Controllers\AssignedEmailController::class, 'index'])->name('emails.index');
    Route::post('/emails', [\App\Http\Controllers\AssignedEmailController::class, 'store'])->name('emails.store');
    Route::post('/emails/bulk', [\App\Http\Controllers\AssignedEmailController::class, 'bulkStore'])->name('emails.bulk');
    Route::delete('/emails/{id}', [\App\Http\Controllers\AssignedEmailController::class, 'destroy'])->name('emails.destroy');

    // Redirect legacy create mail route to Add Email management
    Route::get('/mails/create', function () {
        return redirect()->to('/?view=emails');
    })->name('mails.create');
    Route::post('/mails/create', [\App\Http\Controllers\MailWebController::class, 'store'])->name('mails.store');

    // Mail sending API
    Route::post('/mails', [\App\Http\Controllers\Api\MailController::class, 'store'])->name('web.mails.store');

    // Fetch All Mails
    Route::get('/mails/all', [\App\Http\Controllers\Api\MailController::class, 'getAllMails'])->name('web.mails.all');

    // Sync Mails from IMAP
    Route::get('/mails/sync', [\App\Http\Controllers\Api\MailController::class, 'syncGmail'])->name('web.mails.sync');

    // Read Mail
    Route::get('/mails/{mail}/read', [\App\Http\Controllers\Api\MailController::class, 'show'])->name('web.mails.read');

    // Toggle Starred Status
    Route::post('/mails/{mail}/toggle-starred', [\App\Http\Controllers\Api\MailController::class, 'toggleStarred'])->name('web.mails.toggle-starred');

    // Ollama AI Agentic Overview & Streaming Chat
    Route::get('/ai/status', [\App\Http\Controllers\Api\AiAgentController::class, 'status'])->name('web.ai.status');
    Route::post('/ai/overview', [\App\Http\Controllers\Api\AiAgentController::class, 'mailboxOverview'])->name('web.ai.overview');
    Route::post('/ai/chat/stream', [\App\Http\Controllers\Api\AiAgentController::class, 'streamChat'])->name('web.ai.stream');
    Route::post('/ai/mails/{mail}/overview', [\App\Http\Controllers\Api\AiAgentController::class, 'threadOverview'])->name('web.ai.thread-overview');
});

// Email template management routes
Route::resource('templates', \App\Http\Controllers\EmailTemplateController::class)->middleware('auth');

require __DIR__ . '/auth.php';
