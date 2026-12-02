<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/quick.php';

require __DIR__.'/quick-auth.php';


Route::post(
    'quick/categories/restore-defaults',
    [\App\Http\Controllers\QuickCategoryController::class, 'restoreDefaults']
)->middleware('auth')->name('quick.categories.restore-defaults');


// QUICK DEDICATED WATER LEVEL V2
Route::get(
    'quick/water-level',
    [\App\Http\Controllers\QuickReportsController::class, 'waterLevel']
)->middleware('auth')->name('quick.water-level');
