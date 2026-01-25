<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, "index"]);
Route::get('/authorization', [IndexController::class, "auth"]);
Route::get('/registration', [IndexController::class, "registration"]);




Route::middleware('auth')->group(function () {
    Route::get('/profile', [IndexController::class, "profile"]);
    Route::get('/tracker', [IndexController::class, "tracker"]);
});
