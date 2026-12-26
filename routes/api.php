<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/services', [App\Http\Controllers\Apis\ServiceApiController::class, 'index']);
Route::get('/services/{service}', [App\Http\Controllers\Apis\ServiceApiController::class, 'show']);


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
