<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\clientController;
use App\Http\Controllers\Api\documentController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::get('/clients', [clientController::class, 'index']);

Route::get('/clients/{id}', [clientController::class, 'show']);

Route::post('/clients', [clientController::class, 'store']);

Route::put('/clients/{id}', [clientController::class, 'update']);

Route::patch('/clients/{id}', [clientController::class, 'updatePartial']);

Route::delete('/clients/{id}', [clientController::class, 'destroy']);

Route::get('/documents', [documentController::class, 'index']);

Route::get('/documents/{id}', [documentController::class, 'show']);

Route::post('/documents', [documentController::class, 'store']);

Route::put('/documents/{id}', [documentController::class, 'update']);

Route::patch('/documents/{id}', [documentController::class, 'updatePartial']);

Route::delete('/documents/{id}', [documentController::class, 'destroy']);