<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\jobController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;

Route::get('/', IndexController::class);
Route::get('/about', AboutController::class);
Route::get('/contact', ContactController::class);

Route::get('/job', [jobController::class, 'index']);

Route::resource('blog', PostController::class);
// Route::get('/blog', [PostController::class, 'index']);
// Route::get('/blog/{id}', [PostController::class, 'show']);

Route::resource('comments', CommentController::class);
// Route::get('/comments', [CommentController::class, 'index']);

Route::resource('tags', TagController::class);
// Route::get('/tags', [TagController::class, 'index']);
Route::get('/tags/test-many', [TagController::class, 'testManyToMany']);
