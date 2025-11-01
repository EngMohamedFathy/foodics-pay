<?php

use App\Http\Controllers\V1\WebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('webhook')->group(function () {
    Route::post('{bankType}', [WebhookController::class, 'handleWebhook'])
        ->where('bankType', implode('|',array_keys(config('webhook.banks'))));
});
