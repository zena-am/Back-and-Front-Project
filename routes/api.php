<?php

use App\Http\Controllers\Api\AuthApiController;
Route::prefix('auth')->group(function () {
    Route::post('signup', [AuthApiController::class, 'signup']);
    Route::post('login', [AuthApiController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::post('refresh', [AuthApiController::class, 'refresh']);
        Route::get('me', [AuthApiController::class, 'me']);
        Route::post('logout', [AuthApiController::class, 'logout']);
    });

});
