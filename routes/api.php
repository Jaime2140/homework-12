<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CharacterController;
use App\Http\Controllers\Api\ProductionController;

Route::apiResource('characters', CharacterController::class);
Route::apiResource('productions', ProductionController::class);