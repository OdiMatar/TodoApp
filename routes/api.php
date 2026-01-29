<?php

use App\Http\Controllers\Api\ApiTokenController;
use App\Http\Controllers\Api\CategorieApiController;
use App\Http\Controllers\Api\SubtaakApiController;
use App\Http\Controllers\Api\TaakApiController;
use App\Http\Middleware\ApiTokenAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::post('/auth/token', [ApiTokenController::class, 'authenticate']);

// Protected API routes
Route::middleware([ApiTokenAuth::class])->group(function () {
    
    // Task routes
    Route::apiResource('tasks', TaakApiController::class, [
        'parameters' => ['tasks' => 'taak']
    ]);
    
    // Additional task endpoints
    Route::get('tasks-stats', [TaakApiController::class, 'stats']);
    Route::get('tasks-recent', [TaakApiController::class, 'recent']);
    Route::get('tasks-urgent', [TaakApiController::class, 'urgent']);
    Route::get('tasks-trash', [TaakApiController::class, 'trash']);
    Route::post('tasks/{id}/restore', [TaakApiController::class, 'restore']);
    Route::delete('tasks/{id}/force-delete', [TaakApiController::class, 'forceDelete']);
    Route::post('tasks/{taak}/mark-completed', [TaakApiController::class, 'markCompleted']);
    
    // Category routes
    Route::apiResource('categories', CategorieApiController::class, [
        'parameters' => ['categories' => 'categorie']
    ]);
    Route::get('categories-stats', [CategorieApiController::class, 'stats']);
    
    // Subtask routes
    Route::get('tasks/{taak}/subtasks', [SubtaakApiController::class, 'index']);
    Route::post('subtasks', [SubtaakApiController::class, 'store']);
    Route::get('subtasks/{subtaak}', [SubtaakApiController::class, 'show']);
    Route::put('subtasks/{subtaak}', [SubtaakApiController::class, 'update']);
    Route::delete('subtasks/{subtaak}', [SubtaakApiController::class, 'destroy']);
    Route::post('subtasks/{subtaak}/toggle-completed', [SubtaakApiController::class, 'toggleCompleted']);
    Route::post('tasks/{taak}/subtasks/update-order', [SubtaakApiController::class, 'updateOrder']);
    Route::get('tasks/{taak}/subtasks/stats', [SubtaakApiController::class, 'stats']);
    
    // API Token management routes (for authenticated users)
    Route::apiResource('api-tokens', ApiTokenController::class, [
        'parameters' => ['api-tokens' => 'apiToken']
    ]);
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Todo List API is running',
        'timestamp' => now()->toISOString(),
        'version' => '1.0.0'
    ]);
});