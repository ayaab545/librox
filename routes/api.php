<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
 use App\Http\Controllers\PasswordController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\WalletController;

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



// للمستخدم
//Route::middleware('auth:sanctum')->group(function () {

    //Route::get('/balance', [WalletController::class, 'balance']);
  //  Route::post('/withdraw', [WalletController::class, 'withdraw']);
    //Route::get('/transactions', [WalletController::class, 'transactions']);

//});

// للأدمن فقط
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    Route::post('/deposit', [WalletController::class, 'deposit']);

});



Route::middleware('auth:sanctum')->get('/profile', [AuthController::class, 'profile']);