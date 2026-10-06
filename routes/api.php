<?php

use App\Http\Controllers\Webhook\TripayCallbackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Tripay Payment Gateway Webhook Callback
Route::post('/webhooks/tripay', [TripayCallbackController::class, 'handle'])->name('tripay.webhook');
