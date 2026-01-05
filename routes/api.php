<?php

use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserCreatorController;
use App\Http\Controllers\User\UserSearchController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->middleware('auth')->group(function () {
    // User
    Route::get('me', [UserController::class, 'show']);
    Route::patch('me', [UserController::class, 'update']);
    // Creator
    Route::get('creator', [UserCreatorController::class, 'index']);
    Route::post('creator', [UserCreatorController::class, 'store']);
    Route::get('creator/{id}', [UserCreatorController::class, 'show'])->whereUuid('id');
    Route::delete('creator/{id}', [UserCreatorController::class, 'delete'])->whereUuid('id');
    // Contents
    Route::get('creator/{id}/contents', [UserCreatorController::class, 'showContentList'])->whereUuid('id');
    Route::get('content/{id}', [UserCreatorController::class, 'showContent'])->whereUuid('id');
    // Search
    Route::get('search', UserSearchController::class);
});

require __DIR__.'/auth.php';

