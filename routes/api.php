<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ChatController};

Route::prefix('chat')->group(function () {
    Route::controller(ChatController::class)->group(function () {
        Route::post('/', 'sendMessage');
    });
});
