<?php

use Illuminate\Support\Facades\Route;
use Modules\Report\App\Http\Controllers\MissionReportController;

Route::middleware('PermissionCheck')->controller(MissionReportController::class)->group(function () {
    Route::get('/mission', 'index')->name('mission.reports.index');
});
