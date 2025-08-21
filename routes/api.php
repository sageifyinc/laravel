<?php

use App\Http\Controllers\Api\V1\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(callback: function() {
    Route::apiResource('task', TaskController::class);
    Route::post('v1/tasks/{task}/drop', [TaskController::class, 'dropOntoDay']);

});
