<?php

declare(strict_types=1);

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/{provider}', [WebhookController::class, 'handle']);

Route::middleware('web')->post('/cart/adjust', [\App\Http\Controllers\CartController::class, 'adjust']);
