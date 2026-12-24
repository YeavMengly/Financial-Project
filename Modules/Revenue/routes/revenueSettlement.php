<?php

use Illuminate\Support\Facades\Route;
use Modules\Revenue\App\Http\Controllers\RevenueSettlementController;

Route::middleware('PermissionCheck')->controller(RevenueSettlementController::class)->group(function () {
    Route::get('revenue_settlement/', 'getIndex')->name('initialRevenue.index');
    Route::get('revenue_settlement/{params}', 'index')->name('revenueSettlement.index');
    Route::get('revenue_settlement/{params}/create', 'create')->name('revenueSettlement.create');
    Route::get(
        'revenue_settlement/{params}/edit/{id}',
        'edit'
    )->name('revenueSettlement.edit');
    Route::get('revenue_settlement/{params}/destroy/{id}', 'destroy')->name('revenueSettlement.destroy');
});
Route::controller(RevenueSettlementController::class)->group(function () {
    Route::post('revenue_settlement/{params}/store', 'store')->name('revenueSettlement.store');
    Route::post('revenue_settlement/{params}/update/{id}', 'update')->name('revenueSettlement.update');

    // Preview LACMS Excel
    Route::post('/settlement/{params}/preview-lacms', 'previewLACMS')
        ->name('revenue.preview.lacams');

    // Import LACMS Excel
    Route::post('/settlement/{params}/import-lacms', 'importLACMS')
        ->name('revenue.import.lacams');

    // Preview FWCMS Excel
    Route::post('/settlement/{params}/preview-fwcms', 'previewFWCMS')
        ->name('revenue.preview.fwcms');

    // Import FWCMS Excel
    Route::post('/settlement/{params}/import-fwcms', 'importFWCMS')
        ->name('revenue.import.fwcms');

    Route::post('/revenue/{params}/camdx/store', 'storeCamDX')
        ->name('revenue.camdx.store');

    // Info Details
    Route::get('revenue_settlement/{params}/show/{id}/details', 'show')->name('revenueSettlement.show');
});
