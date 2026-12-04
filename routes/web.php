<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtor.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtor.show');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::get('/', function () {
    return view('welcome');
});
