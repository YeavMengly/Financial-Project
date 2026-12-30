<?php

use Illuminate\Support\Facades\Route;
use Modules\Material\App\Http\Controllers\MaterialReleaseController;

Route::middleware('PermissionCheck')->controller(MaterialReleaseController::class)->group(function () {
    Route::get('material/release/', 'getIndex')->name('initialMaterialRelease.index');
    Route::get('material/release/{params}', 'index')->name('materialRelease.index');
    Route::get('material/release/{params}/create', 'create')->name('materialRelease.create');
    Route::get('material/release/{params}/edit/{id}', 'editRelease')->name('materialRelease.edit');
    Route::get('material/release/{params}/destroy/{id}', 'destroy')->name('materialRelease.destroy');
});
Route::controller(MaterialReleaseController::class)->group(function () {
    Route::post('material/release/{params}/store', 'store')->name('materialRelease.store');
    Route::post('material/release/{params}/update/{id}', 'update')->name('materialRelease.update');
    Route::get('material/{params}/export', 'export')->name('materialRelease.export');
});
Route::get('/getByProjectSubId', [MaterialReleaseController::class, 'getByProjectSubId'])->name('materialRelease.get.project');
Route::get('/getByItemId', [MaterialReleaseController::class, 'getByItemId'])->name('materialRelease.get.projectItem');
Route::get('/getCategory', [MaterialReleaseController::class, 'getCategory'])->name('materialRelease.get.category');
Route::get('/getSubCategory', [MaterialReleaseController::class, 'getSubCategory'])->name('materialRelease.get.subCategory');
Route::get('/getDetial', [MaterialReleaseController::class, 'getDetial'])->name('materialRelease.get.detail');
Route::post('material-release/{params}/import-preview', [MaterialReleaseController::class, 'importPreview'])
    ->name('materialRelease.importPreview');

Route::get('material-release/{params}/import-preview', function ($params) {
    return redirect()->route('materialRelease.index', $params);
})->name('materialRelease.importPreview.get');

Route::post('material-release/{params}/import-confirm', [MaterialReleaseController::class, 'importConfirm'])
    ->name('materialRelease.importConfirm');
