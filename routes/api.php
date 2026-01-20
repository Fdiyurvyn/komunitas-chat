<?php

use App\Http\Controllers\Api\ChatApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('chat/{group}')->middleware('auth:sanctum')->group(function () {
    Route::get('/messages', [ChatApiController::class, 'getMessages']);
    Route::post('/send', [ChatApiController::class, 'sendMessage']);
    Route::get('/online', [ChatApiController::class, 'getOnlineUsers']);
});
