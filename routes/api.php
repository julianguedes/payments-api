<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;

Route::post('/payments', [PaymentController::class, 'store']);

Route::get('/payments', [PaymentController::class, 'index']);

Route::get('/payments/{id}', [PaymentController::class, 'show']);

Route::put('/payments/{id}', [PaymentController::class, 'update']);

Route::delete('/payments/{id}', [PaymentController::class, 'destroy']);
