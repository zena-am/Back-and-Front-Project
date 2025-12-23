<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', HomeController::class);

Route::get('/login', [AdminController::class, 'showLoginForm']);
Route::post('/login', [AdminController::class, 'login'])->name('login');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::post('/users/{id}/approve', [AdminController::class, 'approve'])->name('admin.users.approve');

    Route::post('/users/{id}/reject', [AdminController::class, 'reject'])->name('admin.users.reject');

    Route::post('/users/{id}/block', [AdminController::class, 'block'])->name('admin.users.block');
});

