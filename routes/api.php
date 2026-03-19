<?php

use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// This will be accessible at /api/users
Route::get('/users', [UserController::class, 'index']);
