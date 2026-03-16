<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\IssueController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// PUBLIC TEST ROUTES - No authentication required
Route::get('/test', function() {
    return response()->json([
        'success' => true,
        'message' => 'API is working!',
        'timestamp' => now()->toDateTimeString()
    ]);
});

Route::get('/ping', function() {
    return response()->json([
        'success' => true,
        'message' => 'pong'
    ]);
});

// PROTECTED ROUTES - Require authentication
Route::middleware('auth:sanctum')->group(function () {
    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    
    // Books
    Route::apiResource('books', BookController::class);
    Route::get('/books/available', [BookController::class, 'available']);
    
    // Students
    Route::apiResource('students', StudentController::class);
    
    // Issues
    Route::get('/issues/recent', [IssueController::class, 'recent']);
    Route::get('/issues/current', [IssueController::class, 'current']);
    Route::post('/issues', [IssueController::class, 'store']);
    Route::post('/issues/{issue}/return', [IssueController::class, 'return']);
});