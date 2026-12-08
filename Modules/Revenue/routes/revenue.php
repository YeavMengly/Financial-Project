<?php

use Illuminate\Support\Facades\Route;
use Modules\Revenue\App\Http\Controllers\RevenueController;

Route::middleware('PermissionCheck')
    ->controller(RevenueController::class)
    ->group(function () {

        // Initial Revenue
        Route::get('/settlement', 'getIndex')
            ->name('initialRevenue.index');

        // Revenue listing
        Route::get('/settlement/{params}', 'index')
            ->name('revenue.index');

        // Revenue details
        Route::get('/settlement/{params}/show/{id}', 'show')
            ->name('revenue.show');

        // Preview LACMS Excel
        Route::post('/settlement/{params}/preview-lacms', 'previewLACMS')
            ->name('revenue.preview.lacams');

        // Import LACMS Excel
        Route::post('/settlement/{params}/import-lacms', 'importLACMS')
            ->name('revenue.import.lacams');
    });
