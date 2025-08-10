<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::get('/cities/{province_id}', [App\Http\Controllers\Api\LocationController::class, 'getCities']);

// Protected API routes (using web middleware for session-based auth)
Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/addresses', [App\Http\Controllers\Api\AddressController::class, 'store']);
    Route::post('/shipping-cost', [App\Http\Controllers\CheckoutController::class, 'calculateShipping']);
    Route::post('/expeditions', [App\Http\Controllers\CheckoutController::class, 'getExpeditions']);
    Route::post('/midtrans/snap-token/{order}', [CheckoutController::class, 'generateSnapToken'])->name('midtrans.snap-token');
});
Route::post('/webhook/midtrans', [CheckoutController::class, 'midtransWebhook'])->name('webhook.midtrans');
