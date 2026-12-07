<?php

use App\Http\Controllers\Api\V1\KbAiController;
use App\Http\Controllers\Api\V1\KbApiController;
use App\Http\Middleware\KbMachineToken;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware(KbMachineToken::class)
    ->group(function () {
        Route::get('search', [KbApiController::class, 'search']);
        Route::get('articles/{code}', [KbApiController::class, 'show']);
        Route::post('ask', [KbAiController::class, 'ask']);
    });
