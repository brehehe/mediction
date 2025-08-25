<?php

use Illuminate\Support\Facades\Route;

Route::get('/print/invoice-sale', [\App\Http\Controllers\Print\PrintControllerNew::class, 'invoiceSale'])->name('print.invoice.sale');

Route::get('/print/invoice-print', [\App\Http\Controllers\Print\PrintControllerNew::class, 'invoicePrint'])->name('print.invoice.print');
