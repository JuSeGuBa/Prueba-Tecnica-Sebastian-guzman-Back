<?php
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\KeywordController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('tasks', [TaskController::class, 'index']);
    Route::post('tasks', [TaskController::class, 'store']);
    Route::patch('tasks/{id}/toggle', [TaskController::class, 'toggle']);

    Route::get('keywords', [KeywordController::class, 'index']);
    Route::post('keywords', [KeywordController::class, 'store']);
});
