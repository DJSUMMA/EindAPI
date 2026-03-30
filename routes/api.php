<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('campaigns', CampaignController::class);

Route::post('campaigns/{id}/donate', [DonationController::class, 'store']);
Route::get('campaigns/{id}/donations', [DonationController::class, 'index']);
Route::get('/campaigns', [CampaignController::class, 'index']);