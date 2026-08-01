<?php

declare(strict_types=1);

use App\Http\Controllers\Frontend\ArticleController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\CommentController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\TagController;
use App\Http\Controllers\Frontend\TicketController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('frontend.home');

Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])
    ->name('frontend.article.show');

Route::get('/rilis/{article:slug}', [ArticleController::class, 'release'])
    ->name('frontend.release.show');

Route::get('/tickets', [TicketController::class, 'index'])
    ->name('frontend.ticket.index');    

Route::get('/kategori/{category:slug}', [CategoryController::class, 'show'])
    ->name('frontend.category.show');

Route::get('/tag/{tag:slug}', [TagController::class, 'show'])
    ->name('frontend.tag.show');

Route::post('/artikel/{article:slug}/komentar', [CommentController::class, 'store'])
    ->name('frontend.comment.store');

Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthController::class, 'showSignin'])
        ->name('frontend.signin');

    Route::post('/signin', [AuthController::class, 'signin'])
        ->name('frontend.signin.post');

    Route::get('/signup', [AuthController::class, 'showSignup'])
        ->name('frontend.signup');

    Route::post('/signup', [AuthController::class, 'signup'])
        ->name('frontend.signup.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('frontend.logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('frontend.profile');
});