<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TeamUserController;

Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('/projects', ProjectController::class);
Route::apiResource('/tasks', TaskController::class);
Route::post('/register', [UserController::class, 'register']);
Route::post('/comments', [CommentController::class, 'store']);
// Route::apiResource('projects.tasks', TaskController::class);
Route::post('/dashboard/reorder', [DashboardController::class, 'reorder']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::apiResource('/projects', ProjectController::class);
// });

Route::get('/teams/{id}', [TeamController::class, 'show']);
Route::put('/teams/{id}', [TeamController::class, 'update']);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/teams/{team}/users/{user}/role',[TeamUserController::class, 'updateRole']);
    Route::delete('/teams/{team}/users/{user}', [TeamUserController::class, 'destroy']);
});
// Route::put('/projects/{id}', [ProjectController::class, 'update']);
Route::middleware('auth:sanctum')->get('/dashboard', [DashboardController::class, 'index']);
Route::middleware('auth:sanctum')->get('/tasks', [TaskController::class, 'index']);

Route::middleware('auth:sanctum')->get('/user/login', function (Request $request) {
    return $request->user();
});
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', function (Request $request) {
        return $request->user();
    });

});
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [UserController::class, 'show']);

    Route::put('/user', [UserController::class, 'update']);
});

Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'ログアウトしました'
    ]);
});

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return [
        'user' => $request->user(),
        'token' => $request->bearerToken(),
    ];
});
