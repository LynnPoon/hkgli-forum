<?php

use App\Http\Controllers\HkgliforumController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// get request from welcome page
Route::get('/', [HkgliforumController::class, 'index'])->name('/');
Route::get('/thread/{id}', [HkgliforumController::class, 'show'])->name('thread');


// get request after login page
Route::get('allthread', [HkgliforumController::class, 'allindex'])->name('allthread');
Route::get('/userthread/{id}', [HkgliforumController::class, 'usershow'])->middleware(['auth', 'verified'])->name('userthread');

// get request of user posts
Route::get('/dashboard', [HkgliforumController::class, 'userindex'])->middleware(['auth', 'verified'])->name('dashboard');

// new posts
Route::get('/newthread', [HkgliforumController::class, 'create'])->middleware(['auth', 'verified'])->name('newthread');
Route::post('/newthread', [HkgliforumController::class, 'store'])->middleware(['auth', 'verified']);

// edit posts
Route::get('/editthread/{id}', [HkgliforumController::class, 'edit'])->middleware(['auth', 'verified'])->name('editthread');
Route::put('/editthread/{id}', [HkgliforumController::class, 'update'])->middleware(['auth', 'verified']);

// new comment posts
Route::post('/userthread/{id}', [HkgliforumController::class, 'storeComment'])->middleware(['auth', 'verified'])->name('userthread.id');


// delete posts
Route::delete('/userthread/{id}', [HkgliforumController::class, 'destroy'])->middleware(['auth', 'verified']);
Route::delete('/allthread/{id}', [HkgliforumController::class, 'destroyAll'])->middleware(['auth', 'verified'])->name('allthread.id');


// like and dislike comment
Route::post('/likecomment/{id}', [HkgliforumController::class, 'likeComment'])->middleware(['auth', 'verified'])->name('like.comment');
Route::post('/dislikecomment/{id}', [HkgliforumController::class, 'dislikeComment'])->middleware(['auth', 'verified'])->name('dislike.comment');

// like and dislike thread
Route::post('/likethread/{id}', [HkgliforumController::class, 'likeThread'])->middleware(['auth', 'verified'])->name('like.thread');
Route::post('/dislikethread/{id}', [HkgliforumController::class, 'dislikeThread'])->middleware(['auth', 'verified'])->name('dislike.thread');


// get request of user friends
Route::get('/friends', [HkgliforumController::class, 'fdindex'])->middleware(['auth', 'verified'])->name('log.addfriend');
Route::get('/friends/{id}', [HkgliforumController::class, 'fdforumindex'])->middleware(['auth', 'verified'])->name('log.frienddetails');
Route::post('/friends', [HkgliforumController::class, 'fdstore'])->middleware(['auth', 'verified']);

Route::put('/acceptfriend/{id}', [HkgliforumController::class, 'fdacceptupdate'])->middleware(['auth', 'verified'])->name('acceptfriend');
Route::put('/declinefriend/{id}', [HkgliforumController::class, 'fddeclineupdate'])->middleware(['auth', 'verified'])->name('declinefriend');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
