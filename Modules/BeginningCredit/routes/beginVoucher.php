<?php

use Illuminate\Support\Facades\Route;
use Modules\BeginningCredit\App\Http\Controllers\BeginVoucherController;

// All routes in this file
Route::middleware('PermissionCheck')->controller(BeginVoucherController::class)->group(function () {
    // These routes are for page view
    Route::get('credit-approved/', 'getIndex')->name('initialBudgetVoucher.index');
    Route::get('{params}/credit-approved/', 'index')->name('beginVoucher.index');
    Route::get('{params}/credit-approved/create', 'create')->name('beginVoucher.create');
    Route::get('{params}/credit-approved/edit/{id}', 'edit')->name('beginVoucher.edit');
    Route::get('{params}/credit-approved/destroy/{id}', 'destroy')->name('beginVoucher.destroy');

    // Route for show budget allocation
    Route::get('{params}/credit-approved/{budgetAllocationId}/budget-allocation', 'indexBudgetAllocation')->name('budgetAllocation.index');
    Route::get('{params}/credit-approved/{budgetAllocationId}/budget-allocation/create', 'createBudgetAllocation')->name('budgetAllocation.create');
    Route::get('{params}/credit-approved/{budgetAllocationId}/budget-allocation/edit/{id}', 'editBudgetAllocation')->name('budgetAllocation.edit');
    Route::get('{params}/credit-approved/{budgetAllocationId}/budget-allocation/destroy/{id}', 'destroyBudgetAllocation')->name('budgetAllocation.destroy');
});

// These routes are for form submit and ajax request, so no need to apply PermissionCheck middleware
Route::controller(BeginVoucherController::class)->group(function () {
    // These routes are for form submit
    Route::post('{params}/credit-approved/store', 'store')->name('beginVoucher.store');
    Route::post('{params}/credit-approved/update/{id}', 'update')->name('beginVoucher.update');
    Route::get('{params}/credit-approved/export', 'export')->name('beginVoucher.export');
    Route::get('{params}/annual_report/export', 'exportReport')->name('beginVoucher.exportReport');
    Route::get('{params}/header_expense_types/export', 'exportDir')->name('beginVoucher.exportDir');
    Route::get('{params}/header_expense_types/exportProcurement', 'exportProcurement')->name('beginVoucher.exportProcurement');
    Route::get('{params}/header_expense_types/exportImprestFund', 'exportImprestFund')->name('beginVoucher.exportImprestFund');
    Route::get('{params}/header_expense_types/exportCashAdvance', 'exportCashAdvance')->name('beginVoucher.exportCashAdvance');

    // These routes are for ajax request
    Route::get('/begin-voucher/get-by-program/program-subs', 'getByProgramId')->name('beginVoucher.by.program_sub');
    Route::get('/begin-voucher/get-by-program/agencies', 'getByAgency')->name('beginVoucher.by.agency');
    Route::get('/begin-voucher/get-by-program-sub/clusters', 'getByProgramSubId')->name('beginVoucher.by.cluster');
    // These routes are for edit page ajax request
    Route::get('/begin-voucher/edit-by-program/program-subs', 'editByProgramId')->name('beginVoucher.edit.program_sub');
    Route::get('/begin-voucher/edit-by-program/agencies', 'editByAgency')->name('beginVoucher.edit.agency');
    Route::get('/begin-voucher/edit-by-program-sub/clusters', 'editByProgramSubId')->name('beginVoucher.edit.cluster');

    Route::post('{params}/credit-approved/{budgetAllocationId}/budget-allocation/store', 'storeBudgetAllocation')->name('budgetAllocation.store');
    Route::post('{params}/credit-approved/{budgetAllocationId}/budget-allocation/update/{id}', 'updateBudgetAllocation')->name('budgetAllocation.update');

});
