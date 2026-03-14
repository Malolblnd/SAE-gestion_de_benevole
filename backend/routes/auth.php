<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::post("/users/register", [UserController::class, "create"]);

Route::middleware('web')->post('/users/login', [AuthController::class, 'login']);

Route::middleware(['web', 'auth:sanctum'])->post('/users/logout', [AuthController::class, 'logout']);
