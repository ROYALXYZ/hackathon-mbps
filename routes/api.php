<?php

use App\Http\Controllers\Api\FikApplicationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/fik/applications/{nim}', [FikApplicationController::class, 'show'])
        ->where('nim', '[A-Za-z0-9.]+');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
