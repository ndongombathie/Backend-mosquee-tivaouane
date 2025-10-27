<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LieuController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\CategorieController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('lieus', LieuController::class);
Route::apiResource('categories', CategorieController::class);
Route::apiResource('evenements', EvenementController::class);