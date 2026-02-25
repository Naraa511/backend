<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\LookupController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\ProfessionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('lookups')->group(function (): void {
    Route::get('roles', [LookupController::class, 'roles']);
    Route::get('schools', [LookupController::class, 'schools']);
    Route::get('news-types', [LookupController::class, 'newsTypes']);
});

Route::apiResource('departments', DepartmentController::class);
Route::apiResource('professions', ProfessionController::class);
Route::apiResource('news', NewsController::class);
Route::apiResource('users', UserController::class);
