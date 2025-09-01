<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifyEmailController;
use App\Http\Middleware\SetLocaleFromHeader;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::post('/signup', RegisterController::class)->name('auth.signup');
    Route::post('/login', [SessionController::class, 'login'])->name('auth.login');

    Route::post('/forgot-password', [ResetPasswordController::class, 'sendResetLink']);
    Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword']);
    Route::get('/reset-password/validate', [ResetPasswordController::class, 'validateToken']);

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::post('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'index']);
    Route::post('/logout', [SessionController::class, 'logout']);
    Route::post('/email/resend', [VerifyEmailController::class, 'resend'])->name('verification.send');

    Route::patch('/profile', [UserController::class, 'update']);

    Route::post('/movies', [MovieController::class, 'store']);
    Route::get('/movies/{movie}/edit', [MovieController::class, 'getMovie']);
    Route::patch('/movies/{movie}/edit', [MovieController::class, 'update']);
    Route::delete('/movies/{movie}', [MovieController::class, 'destroy']);
    Route::get('/genres', [MovieController::class, 'genres']);

    Route::middleware(SetLocaleFromHeader::class)->group(function () {
        Route::get('/movies', [MovieController::class, 'index']);
        Route::get('/movies/{movie}', [MovieController::class, 'show']);

        Route::get('/quotes', [QuoteController::class, 'index']);
    });

    Route::post('/quotes', [QuoteController::class, 'store']);
    Route::patch('/quotes/{quote}/edit', [QuoteController::class, 'update']);
    Route::delete('/quotes/{quote}', [QuoteController::class, 'destroy']);
    Route::get('/quotes/{quote}/view', [QuoteController::class, 'viewQuote']);

    Route::post('/quotes/{quote}/comments', [CommentController::class, 'store'])->name('quotes.comments.store');
    Route::post('/quotes/{quote}/likes', [LikeController::class, 'toggle'])->name('quotes.likes.toggle');

    Route::get('/users/{user}/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
});

Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, 'verify'])
    ->middleware(['auth:sanctum', 'signed'])
    ->name('verification.verify');

Route::get('/translations/{locale}', TranslationController::class);
