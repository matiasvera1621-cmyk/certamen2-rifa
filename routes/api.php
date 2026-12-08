<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiParticipantController;
use App\Http\Controllers\ApiPrizeController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'login'])
    ->middleware('throttle:10,1');

Route::middleware('auth:api')->name('api.')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout'])->name('logout');
    Route::apiResource('participants', ApiParticipantController::class)
        ->where(['participant' => '[0-9]+']);
    Route::get('/prizes', ApiPrizeController::class)->name('prizes.index');
});
