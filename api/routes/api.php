<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PositionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('positions', PositionController::class)->only(['index']);
Route::get('/positions/{position}/applications', [ApplicationController::class, 'index']);
Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus']);
