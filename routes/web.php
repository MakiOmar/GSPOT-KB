<?php

use App\Http\Controllers\GuideController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/agent');

Route::middleware('auth')
    ->get('/guide/{page?}', [GuideController::class, 'show'])
    ->where('page', '[a-z0-9-]+')
    ->name('guide.show');
