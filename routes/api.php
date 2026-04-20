<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
 use App\Http\Controllers\PasswordController;
use App\Http\Middleware\AdminMiddleware;

//oute::get('/welcome',[WelcomeController::class,'welcome']);
//Route::get('/user/{id}',[UserController::class,'CheckUser']);





Route::post('/forgot-password', [PasswordController::class, 'forgotPassword']);
Route::post('/reset-password', [PasswordController::class, 'resetPassword']);




// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


Route::middleware(['auth:sanctum', AdminMiddleware::class])->group(function () {

    Route::get('/admin-test', function () {
        return response()->json(['message' => 'Welcome Admin']);
    });

});