<?php
// ============================================================
// File    : routes/api.php
// Proyek  : Eco Step – Carbon Tracker (SDGs Lingkungan)
// ============================================================

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // 1. AUTH ROUTES
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
        
        // Ambil data profil user yang sedang login
        Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');
    });

    // 2. PROTECTED ROUTES (Perlu Token JWT)
    Route::middleware('auth:api')->group(function () {
        
        Route::prefix('activities')->group(function () {
            Route::get('summary', [ActivityController::class, 'summary']); 
            Route::get('/',       [ActivityController::class, 'index']);   
            Route::post('/',      [ActivityController::class, 'store']);   
            Route::get('{id}',    [ActivityController::class, 'show']);    
            Route::put('{id}',    [ActivityController::class, 'update']);  
            Route::delete('{id}', [ActivityController::class, 'destroy']); 
        });

        // ROUTE FITUR UNIK (Daily Tip, Achievement Badges, Leaderboard, & Promises)
        Route::get('daily-tip', [ActivityController::class, 'dailyTip']);
        Route::get('badges',    [ActivityController::class, 'badges']);
        Route::get('leaderboard', [ActivityController::class, 'leaderboard']);
        Route::get('promises',    [ActivityController::class, 'getPromises']);
        Route::post('promises',   [ActivityController::class, 'savePromise']);
        Route::post('chat',       [ActivityController::class, 'chatWithTerra']);

    });

    // 3. FALLBACK
    Route::fallback(function () {
        return response()->json([
            'status'  => 'error',
            'message' => 'Endpoint tidak ditemukan.',
        ], 404);
    });

});