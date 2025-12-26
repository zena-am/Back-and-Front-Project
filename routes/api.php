<?php

use App\Http\Controllers\Api\ApartmentController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\FilteringController;
Route::prefix('auth')->group(function () {
    Route::post('signup', [AuthApiController::class, 'signup']);
    Route::post('login', [AuthApiController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::post('refresh', [AuthApiController::class, 'refresh']);
        Route::get('me', [AuthApiController::class, 'me']);
        Route::post('logout', [AuthApiController::class, 'logout']);
    });
});
Route::prefix('apartment')->group(function () {
    Route::middleware('auth:api')->group(function () {
        Route::post('create', [ApartmentController::class, 'create']);
        Route::delete('remove/{id}', [ApartmentController::class, 'remove']);
        Route::post('edit/{id}', [ApartmentController::class, 'edit']);
        Route::get('showall', [ApartmentController::class, 'index']);
        Route::get('show/{id}', [ApartmentController::class, 'show']);
        Route::get('myApartments', [ApartmentController::class, 'myApartments']);
        Route::post('filter', [FilteringController::class, 'filtering']);
        //zena or Essam or Marwa please use this http://127.0.0.1:8000/api/apartment/filter in post man
//to get filtering function and add your parameters.

    });


});
