<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Invoices\InvoiceController;
use App\Http\Controllers\Consumers\ConsumerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('role:administrator')->group(function () {
    Route::get('/dashboards', function () {
        return view('layouts.app');
    })->name('dashboards');

    Route::prefix('consumers')->controller(ConsumerController::class)->group(function () {
        Route::get('/', 'table')->name('consumers');
        Route::get('/{id}/edit', 'edit')->name('consumers.edit');
        Route::put('/update', 'update')->name('consumers.update');
        Route::delete('/delete', 'delete')->name('consumers.delete');
    });

    Route::prefix('invoices')->controller(InvoiceController::class)->group(function () {
        Route::get('/{id}/consumer', 'table')->name('invoices.consumer');
        Route::get('/{id}/create', 'create')->name('invoices.create');
        Route::get('/{id}/edit', 'edit')->name('invoices.edit');
        Route::put('/update', 'update')->name('invoices.update');
        Route::delete('/delete', 'delete')->name('invoices.delete');
        Route::get('/{id}/pdf', 'pdf')->name('invoices.pdf');
    });
    
	// Route::get('/consumers', function () {
    //     return view('consumers.consumers');
    // })->name('consumers');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');