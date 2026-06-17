<?php

use App\Http\Controllers\OpenAIController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::post('/process-content', [OpenAIController::class, 'handle'])
    ->withoutMiddleware([VerifyCsrfToken::class]);
