<?php

use App\Http\Controllers\Api\InvoiceController;

Route::middleware([
    'tenant',   // identifica tenantul prin API key
    'credits',  // verifică și consumă credite
])->group(function () {
    Route::apiResource('invoices', InvoiceController::class);
});
