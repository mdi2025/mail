<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmailTemplateController;
use App\Http\Controllers\Api\MailController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider/bootstrap routing and will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::name('api.')->group(function () {
    // Public Authentication Routes
    Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

    // Authenticated API Routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth Profile & Logout
        Route::get('/auth/profile', [AuthController::class, 'profile'])->name('auth.profile');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        // User Directory Management
        Route::apiResource('users', UserController::class);

        // Email Templates Management
        Route::apiResource('templates', EmailTemplateController::class);

        // Mails Management & Folders
        Route::get('/mails/inbox', [MailController::class, 'index'])->name('mails.inbox');
        Route::get('/mails/sent', [MailController::class, 'sent'])->name('mails.sent');
        Route::get('/mails/drafts', [MailController::class, 'drafts'])->name('mails.drafts');
        Route::get('/mails/starred', [MailController::class, 'starred'])->name('mails.starred');
        Route::get('/mails/trash', [MailController::class, 'trash'])->name('mails.trash');

        // Mail Operations
        Route::post('/mails', [MailController::class, 'store'])->name('mails.store');
        Route::get('/mails/{mail}', [MailController::class, 'show'])->name('mails.show');
        Route::post('/mails/{mail}/toggle-starred', [MailController::class, 'toggleStarred'])->name('mails.toggle-starred');
        Route::post('/mails/{mail}/toggle-read', [MailController::class, 'toggleRead'])->name('mails.toggle-read');
        Route::post('/mails/{id}/restore', [MailController::class, 'restore'])->name('mails.restore');
        Route::delete('/mails/{id}', [MailController::class, 'destroy'])->name('mails.destroy');
    });
});
