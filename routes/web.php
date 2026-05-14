<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::controller(OrderController::class)->group(function () {
    // Halaman Katalog Utama
    Route::get('/', 'index')->name('home');

    // Proses Pemesanan (WhatsApp Redirect)
    Route::post('/checkout', 'checkout')->name('checkout');
});