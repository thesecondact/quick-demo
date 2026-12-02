<?php

use App\Http\Controllers\QuickController;
use Illuminate\Support\Facades\Route;

Route::delete(
    '/quick/transactions/bulk-delete',
    [\App\Http\Controllers\QuickBulkDeleteController::class, 'destroy']
)->middleware('auth')->name('quick.transactions.bulk-delete');

Route::middleware('auth')->prefix('quick')->name('quick.')->group(function () {
    Route::get('/', [QuickController::class, 'index'])->name('index');

    Route::get('/reports',
        [\App\Http\Controllers\QuickReportsController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/print',
        \App\Http\Controllers\QuickReportPrintController::class)
        ->name('reports.print');
    Route::post('/accounts', [QuickController::class, 'storeAccount'])->name('accounts.store');
    Route::patch('/accounts/{account}', [QuickController::class, 'updateAccount'])->name('accounts.update');
    Route::get('/categories', [\App\Http\Controllers\QuickCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [\App\Http\Controllers\QuickCategoryController::class, 'store'])->name('categories.store');
    Route::patch('/categories/{category}', [\App\Http\Controllers\QuickCategoryController::class, 'update'])->name('categories.update');
    Route::patch(
        '/categories/{category}/color',
        [\App\Http\Controllers\QuickCategoryController::class, 'updateColor']
    )->name('categories.color');
    Route::delete('/categories/{category}', [\App\Http\Controllers\QuickCategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/transactions', [QuickController::class, 'storeTransaction'])->name('transactions.store');
    Route::patch(
        '/transactions/{transaction}/category',
        [QuickController::class, 'updateTransactionCategory']
    )->name('transactions.category');
    Route::patch(
        '/transactions/{transaction}/merchant',
        [QuickController::class, 'updateTransactionMerchant']
    )->name('transactions.merchant');
    Route::post('/transactions/{transaction}/apply-matches',
        [QuickController::class, 'applyMatchingCategory'])
        ->name('transactions.apply-matches');
    Route::delete('/transactions/{transaction}', [QuickController::class, 'destroyTransaction'])->name('transactions.destroy');
});

Route::middleware('auth')->prefix('quick')->name('quick.')->group(function () {
    Route::get('/import', [\App\Http\Controllers\QuickCsvController::class, 'index'])
        ->name('import.index');
    Route::post('/import/preview', [\App\Http\Controllers\QuickCsvController::class, 'preview'])
        ->name('import.preview');
    Route::post('/import/confirm', [\App\Http\Controllers\QuickCsvController::class, 'confirm'])
        ->name('import.confirm');
    Route::post('/import/cancel', [\App\Http\Controllers\QuickCsvController::class, 'cancel'])
        ->name('import.cancel');
});


Route::middleware('auth')->prefix('quick')->name('quick.')->group(function () {
    Route::get('/merchant-rules',
        [\App\Http\Controllers\QuickMerchantRuleController::class, 'index'])
        ->name('merchant-rules.index');

    Route::post('/merchant-rules',
        [\App\Http\Controllers\QuickMerchantRuleController::class, 'store'])
        ->name('merchant-rules.store');

    // Save merchant learning immediately from CSV preview.
    Route::post('/merchant-rules/learn',
        [\App\Http\Controllers\QuickMerchantRuleController::class, 'learn'])
        ->name('merchant-rules.learn');

    Route::post('/merchant-rules/{merchantRule}/move',
        [\App\Http\Controllers\QuickMerchantRuleController::class, 'move'])
        ->name('merchant-rules.move');

    Route::patch('/merchant-rules/{merchantRule}',
        [\App\Http\Controllers\QuickMerchantRuleController::class, 'update'])
        ->name('merchant-rules.update');

    Route::delete('/merchant-rules/{merchantRule}',
        [\App\Http\Controllers\QuickMerchantRuleController::class, 'destroy'])
        ->name('merchant-rules.destroy');
});




Route::middleware('auth')->prefix('quick')->name('quick.')->group(function () {
    Route::get('/budget',
        [\App\Http\Controllers\QuickBudgetController::class, 'index'])
        ->name('budget.index');

    Route::patch('/budget/categories/{category}',
        [\App\Http\Controllers\QuickBudgetController::class, 'update'])
        ->name('budget.update');
});


// QUICK SPENDING V1
Route::middleware('auth')->prefix('quick')->name('quick.')->group(function () {
    Route::get('/spending',
        [\App\Http\Controllers\QuickSpendingController::class, 'index'])
        ->name('spending.index');

    Route::post('/spending/default',
        [\App\Http\Controllers\QuickSpendingController::class, 'saveDefault'])
        ->name('spending.default');

    Route::patch('/transactions/{transaction}/spending',
        [\App\Http\Controllers\QuickSpendingController::class, 'update'])
        ->name('spending.update');
});
