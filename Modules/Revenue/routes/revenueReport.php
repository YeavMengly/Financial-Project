<?php

use Illuminate\Support\Facades\Route;
use Modules\Revenue\App\Http\Controllers\RevenueSettlementReportController;

Route::middleware('PermissionCheck')->controller(RevenueSettlementReportController::class)->group(function () {
    Route::get('report/revenue_settlement', 'index')->name('revenueReport.index');
    Route::get('report/revenue_settlement/export', 'exportIncentiveBonusCalculation')->name('incentive.bonus.export');
});
