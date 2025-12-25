<?php

use App\Http\Controllers\Api\ApartmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', HomeController::class);

Route::get('/login', [AdminController::class, 'showLoginForm']);
Route::post('/login', [AdminController::class, 'login'])->name('login');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/admin/users', [AdminController::class, 'allUsers'])->name('admin.users.index');
    Route::get('/admin/users/pending', [AdminController::class, 'pending'])->name('admin.users.pending');
    Route::get('/admin/apartments', [AdminController::class, 'apartments'])->name('admin.apartments.apartments');


    Route::post('/users/{id}/approve', [AdminController::class, 'approve'])->name('admin.users.approve');

    Route::post('/users/{id}/reject', [AdminController::class, 'reject'])->name('admin.users.reject');

    Route::post('/users/{id}/block', [AdminController::class, 'block'])->name('admin.users.block');
});

