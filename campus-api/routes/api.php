<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\DepartmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function (): void {
    Route::apiResource('departments', DepartmentController::class)
        ->whereNumber('department');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
