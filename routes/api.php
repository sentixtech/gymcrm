<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ApiController;

// Version 1 API Routes
Route::prefix('v1')->group(function () {
    
    // Public Authentication Endpoint
    Route::post('auth/login', [ApiController::class, 'login']);

    // Protected Endpoints (Requires Sanctum Personal Access Token)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Member Mobile App Endpoints
        Route::get('member/profile', [ApiController::class, 'memberProfile']);
        Route::get('member/attendance', [ApiController::class, 'memberAttendance']);
        Route::get('member/workouts', [ApiController::class, 'memberWorkouts']);
        Route::get('member/diets', [ApiController::class, 'memberDiets']);

        // Trainer Mobile App Endpoints
        Route::get('trainer/dashboard', [ApiController::class, 'trainerDashboard']);
        Route::get('trainer/members', [ApiController::class, 'trainerMembers']);
        
    });
});
