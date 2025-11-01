<?php

use App\Http\Controllers\V1\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payment')->group(function () {
    Route::post('generate-xml', [PaymentController::class, 'generatePaymentXml']);
});
