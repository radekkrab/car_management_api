<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarBrandController;
use App\Http\Controllers\CarModelController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');


Route::apiResource('car-brands', CarBrandController::class);

Route::apiResource('car-models', CarModelController::class);

Route::apiResource('cars', CarController::class)->middleware('auth:sanctum');

Route::get('user/cars', [CarController::class, 'getUserCars'])->middleware('auth:sanctum');
