<?php

use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('reports.dashboard');
});

Route::get('/reports', [ReportsController::class, 'index'])->name('reports.dashboard');
Route::get('/reports/orders', [ReportsController::class, 'orders'])->name('reports.orders');
Route::get('/reports/pdf', [ReportsController::class, 'downloadPDF'])->name('reports.pdf');
Route::get('/reports/interest', [ReportsController::class, 'sellerInterest'])
    ->name('reports.interest');
