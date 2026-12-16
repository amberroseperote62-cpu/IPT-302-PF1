<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtor.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtor.show');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::get('/reports/daily-collection', [ReportController::class, 'dailyCollection'])
    ->name('reports.daily-collection');

Route::get('/', function () {
    return view('welcome');
});
