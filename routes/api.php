<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;



Route::group(['prefix'=>'auth'],function(){
    Route::post('sign_up',[AuthController::class,'sign_up']);
    Route::post('login',[AuthController::class,'login']);
});

Route::resource('tasks',TasksController::class)->middleware(
    middleware: 'auth:sanctum');
