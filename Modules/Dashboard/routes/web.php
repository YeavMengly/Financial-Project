<?php

use Illuminate\Support\Facades\Route;
use Modules\Content\App\Http\Controllers\ProgramController;
use Modules\Dashboard\App\Http\Controllers\DashboardController;
use Modules\Dashboard\App\Http\Controllers\DashboardMissionController;
use Modules\Dashboard\App\Http\Controllers\DashboardSecondController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('dashboard')->middleware(['auth'])->group(function () {
    Route::controller(DashboardController::class)->group(function () {
        Route::get("/", "index")->name("dashboard.index");
        // ✅ program subs for popup (AJAX)

        // ✅ AJAX: get program subs for popup
        Route::get("/program/{program}/subs", "getProgramSubs")
            ->name("dashboard.program.subs");
        Route::get("/account/{account}/subs", "getAccountSubs")
            ->name("dashboard.account.subs");

        // AJAX: Get paid mission IDs by payment date
        Route::get('/export-ids', 'exportIds')
            ->name('dashboard.exportIds');

        // Export paid missions again
        Route::get('/export/{params}', 'export')
            ->name('dashboard.export');
    });
});
Route::prefix('dashboard_second')->middleware(['auth'])->group(function () {
    Route::controller(DashboardSecondController::class)->group(function () {
        Route::get("/", "index")->name("dashboardSecond.index");
    });
});
Route::get('/program-sub/{program}', [DashboardController::class, 'getProgramSubs']);
Route::get(
    '/dashboard/program-sub/{programSub}/clusters',
    [DashboardController::class, 'getClusters']
);

// Route::prefix('dashboard_mission')
//     ->middleware(['auth'])
//     ->controller(DashboardMissionController::class)
//     ->group(function () {

//         Route::get('/', 'index')
//             ->name('dashboardMission.index');
//     });
