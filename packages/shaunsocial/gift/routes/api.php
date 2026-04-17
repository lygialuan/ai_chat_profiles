<?php

use Illuminate\Support\Facades\Route;
use Packages\ShaunSocial\Gift\Http\Controllers\Api\GiftController;

Route::group(['prefix' => 'api/gift/'], function () {
    Route::group(['middleware' => ['auth:sanctum', 'api']], function () {
        Route::post('send', [GiftController::class, 'send'])->name('gift_send');
    }); 
});