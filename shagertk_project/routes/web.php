<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Admin Routes
// Note: Authentication is handled client-side via JavaScript with Sanctum tokens
// The API routes are protected, but view routes are accessible to allow JavaScript to handle auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::get('/content', [AdminController::class, 'content'])->name('content');
    Route::get('/invitations', [AdminController::class, 'invitations'])->name('invitations');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('subscriptions');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});
