<?php

use App\Http\Controllers\Api\V1\ActivityController;
use App\Http\Controllers\Api\V1\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(callback: function() {
    Route::apiResource('task', TaskController::class);
    Route::post('task/{task}/drop', [TaskController::class, 'dropOntoDay']);

    Route::apiResource('activities', ActivityController::class);
    Route::patch('/activities/{id}/occurrence', [ActivityController::class, 'removeOccurrence']);
    Route::patch('/activities/order', [ActivityController::class, 'updateOrder']);


});
