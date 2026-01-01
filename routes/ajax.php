<?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Invoices\InvoiceController;
    
    Route::middleware('role:administrator')->group(function () {
        Route::prefix('invoices')->controller(InvoiceController::class)->group(function () {
            Route::post('/store', 'store')->name('invoices.store');
        });
    });