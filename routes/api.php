<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotpasswordController;
use App\Http\Controllers\ResetPasswordController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::group(['prefix'=> 'auth'], function () {
    Route::post('/login',[AuthController::class,'login']);
    Route::post('/register',[AuthController::class,'register']);
    
    });

    Route::post('/forgot-password',[ForgotpasswordController::class,'setResetLinkEmail']);
     Route::post('/reset-password',[ResetPasswordController::class,'reset'])->name('password.reset');
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout',[AuthController::class,'logout']);
        Route::post('/me',[AuthController::class,'me']);
        Route::post('/refresh',[AuthController::class,'refresh']);
    });