<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, "index"] );
Route::get('/authorization', [IndexController::class, "auth"] );

Route::get('/profile', [IndexController::class, "profile"] );
Route::get('/tracker', [IndexController::class, "tracker"] );


Route::middleware('auth:sanctum')->group(function(){



});