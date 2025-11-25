<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\StoreController;

Route::middleware([\App\Http\Middleware\CheckAuthorizationHeader::class, 'auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest')
    ->name('register');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest')
    ->name('login');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware([\App\Http\Middleware\CheckAuthorizationHeader::class, 'auth:sanctum']) 
    ->name('logout');


    Route::middleware(['auth:sanctum'])->group(function () {
        // Super Admin Routes
        Route::get('/stores', [StoreController::class, 'index']);
        Route::post('/stores', [StoreController::class, 'store']);
        Route::prefix('plans')->group(function () {
            Route::get('/', [SubscriptionPlanController::class, 'index']);
            Route::post('/', [SubscriptionPlanController::class, 'store']);
            Route::get('/{id}', [SubscriptionPlanController::class, 'show']);
            Route::put('/{id}', [SubscriptionPlanController::class, 'update']);
            Route::delete('/{id}', [SubscriptionPlanController::class, 'destroy']);
            
            // Specific route to toggle status quickly
            Route::patch('/{id}/toggle-status', [SubscriptionPlanController::class, 'toggleStatus']);
        });
    });