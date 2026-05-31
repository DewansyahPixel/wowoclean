<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContainerController;

Route::prefix('v1')->group(function () {

   
    Route::post('/login', [AuthController::class, 'login']);

    
    Route::get('/containers', [ContainerController::class, 'index']);
    Route::post('/containers', [ContainerController::class, 'store']);

   
    Route::middleware('auth:api')->get('/admin-test', function () {

        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        return response()->json([
            'message' => 'Welcome Admin'
        ]);
    });

});