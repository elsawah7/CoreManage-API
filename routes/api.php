<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Models\category;
use App\Http\Controllers\CategoryController;

Route::group(["namespace" => "API"], function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::group(['middleware' => 'verify.token'], function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });
});


Route::group(['middleware' => ['verify.token', 'lang', 'CheckPass']], function () {
    Route::post('create', [CategoryController::class, 'create']);
    Route::post('update', [CategoryController::class, 'update']);
    Route::post('delete', [CategoryController::class, 'delete']);
    Route::post('getAll', [CategoryController::class, 'getAll']);
    Route::post('getcategoryById', [CategoryController::class, 'getcategoryById']);
});
