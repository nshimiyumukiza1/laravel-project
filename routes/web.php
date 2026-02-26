<?php

use Illuminate\Support\Facades\Route;


Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
