<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ChatController, AuthController};

Route::middleware('guest')->group(function () {
    Route::controller(AuthController::class)->group(function () {   
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login');
        Route::get('/register', 'showRegister')->name('register');
        Route::post('/register', 'register');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('chat');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});