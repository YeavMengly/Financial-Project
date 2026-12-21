<?php

use Illuminate\Support\Facades\Route;
use Modules\Content\App\Http\Controllers\AgencyAllocationController;

/*
|--------------------------------------------------------------------------
| Initial Budget Routes (2025 Structure)
|--------------------------------------------------------------------------
| These routes manage the initial budget entries for the fiscal year 2025.
| They include index, create, edit, destroy, show, store, and update logic.
*/

// Routes with permission check middleware
Route::middleware('PermissionCheck')->controller(AgencyAllocationController::class)->group(function () {
    Route::get('agency_allocation/', 'index')->name('agencyAllocation.index');
    Route::get('agency_allocation/create', 'create')->name('agencyAllocation.create');
    Route::get('agency_allocation/edit/{params}', 'edit')->name('agencyAllocation.edit');
    Route::get('agency_allocation/destroy/{params}', 'destroy')->name('agencyAllocation.destroy');
});

Route::controller(AgencyAllocationController::class)->group(function () {
    Route::post('agency_allocation/store', 'store')->name('agencyAllocation.store');
    Route::post('agency_allocation/update/{params}', 'update')->name('agencyAllocation.update');
    Route::get('agency_allocation/restore/{params}', 'restore')->name('agencyAllocation.restore');
});
