<?php

use App\Models\User;
use App\Models\comment;
use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;



Route::get('/postss',function(){
    $posts=post::all();
    return response()->json(['posts'=>$posts]);
});
Route::get('/commentss',function(){
    $comments=comment::all();
    return response()->json(['comments'=>$comments]);
});
Route::get('/users',function(){
    $users=User::all();
    return response()->json(['users'=>$users]);
});
Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);
Route::post('/user/{user}', [AuthController::class,'update']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

        // Like a post
    Route::post('/posts/{post}/like', [LikeController::class, 'likePost']);
    Route::delete('/posts/{post}/like', [LikeController::class, 'unlikePost']);

    Route::get('posts/{post}',[PostController::class,'show']);
    // Like a comment
    Route::post('/comments/{comment}/like', [LikeController::class, 'likeComment']);
    Route::delete('/comments/{comment}/like', [LikeController::class, 'unlikeComment']);

    Route::apiResource('posts', PostController::class);
    Route::get('posts/{user}/posts',[PostController::class,'userPosts']);
    Route::post('posts/{post}/update',[PostController::class,'update']);

    Route::apiResource('comments', CommentController::class);
    Route::post('posts/{post}/comments',[CommentController::class,'store']);
    Route::get('posts/{post}/comments',[CommentController::class,'index']);
});
Route::get('/test', function () {
    return 'welcome';
});



