<?php

use App\Http\Controllers\DailyCollectionReportController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollectionController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
Route::get('/debtor', [DebtorController::class, 'index'])->name('debtor.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtor.show');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
Route::get('/reports/daily-collection', DailyCollectionReportController::class)
    ->name('reports.daily-collection');
