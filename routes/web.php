<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemReportController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index']);

Route::middleware(['auth', 'verified', 'authorized'])->group(function () {
    // READ
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // READ
    Route::get('statistics', [StatisticsController::class, 'index'])->name('statistics');

    // READ / EXPORT
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::get('items/export', [ItemReportController::class, 'export'])->name('items.export');
    Route::get('items/labels/all', [ItemReportController::class, 'printAllLabels'])->name('items.labels.all');
    Route::get('items/{item}/label', [ItemReportController::class, 'printLabel'])->name('items.label');

    // CREATE / UPDATE / DELETE
    Route::post('items', [ItemController::class, 'store'])->name('items.store');
    Route::match(['put', 'patch'], 'items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    Route::post('items/{item}/deliver', [ItemController::class, 'deliver'])->name('items.deliver');
});
