<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('subscriptions', SubscriptionController::class);
    Route::post('subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel']);

    Route::apiResource('categories', CategoryController::class)->except(['show']);
    Route::get('categories/{category}/impact', [CategoryController::class, 'impact']);

    Route::get('dashboard/summary', [DashboardController::class, 'summary']);
    Route::get('dashboard/trend', [DashboardController::class, 'trend']);
    Route::get('dashboard/reminders', [DashboardController::class, 'reminders']);

    Route::put('settings', [SettingsController::class, 'update']);
});
