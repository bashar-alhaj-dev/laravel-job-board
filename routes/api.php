<?php

// use App\Http\Controllers\CommentController;

use App\Http\Controllers\api\v1\PostApiController;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\PostController;
// use App\Http\Controllers\TagController;

// // REST API (Restful API) => HTTP Standard
// // Request => GET, POST, DELETE, PUT, PATCH
// // Response => 200, 201, 204, 400, 404, 500, 

Route::prefix('v1')->group(function(){
    Route::apiResource('post', PostApiController::class);
});

Route::prefix('v2')->group(function(){
    Route::apiResource('post', PostApiController::class);
});

// Route::post('/blog', [PostController::class, 'create']);
// Route::delete('/blog/{id}', [PostController::class, 'delete']);

// Route::post('/comments', [CommentController::class, 'create']);

// Route::post('/tags', [TagController::class, 'create']);
