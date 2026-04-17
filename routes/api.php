<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\WordApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [AuthTokenController::class, 'store']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('words', WordApiController::class)->names('api.words');
});
