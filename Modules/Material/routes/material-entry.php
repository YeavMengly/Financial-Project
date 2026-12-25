<?php

use Illuminate\Support\Facades\Route;
use Modules\Material\App\Http\Controllers\MaterialEntryController;

Route::middleware('PermissionCheck')->controller(MaterialEntryController::class)->group(function () {

    Route::get('material/entry/', 'getIndex')->name('initialMaterialEntry.index');

    Route::get('material/entry/{params}', 'index')->name('materialEntry.index');
    Route::get('material/entry/{params}/create', 'create')->name('materialEntry.create');
    Route::get('material/entry/{params}/edit/{id}', 'edit')->name('materialEntry.edit');
    Route::get('material/entry/{params}/destroy/{id}', 'destroy')->name('materialEntry.destroy');
});

Route::controller(MaterialEntryController::class)->group(function () {
    Route::get('material/entry/getByProjectId', 'getByProjectId')->name('materialEntry.get.project');

    Route::post('material/entry/{params}/store', 'store')->name('materialEntry.store');
    Route::post('material/entry/{params}/update/{id}', 'update')->name('materialEntry.update');
    Route::get('material/entry/{params}/export', 'export')->name('materialEntry.export');

    Route::post('/unit-types/store', [MaterialEntryController::class, 'storeUnitType'])
        ->name('unit-types.store');
});
Route::get('/getByProjectId', [
    MaterialEntryController::class,
    'getByProjectId'
])->name('materialEntry.get.project');

Route::post('inventory/material-entry/{params}/import/preview', [MaterialEntryController::class, 'importPreview'])
    ->name('materialEntry.import.preview');

Route::get('inventory/material-entry/{params}/import/preview', function ($params) {
    return redirect()->route('materialEntry.index', $params)
        ->withErrors(['file' => 'Please select your Excel file again to preview.']);
});

Route::post('/material-entry/{params}/import/confirm', [MaterialEntryController::class, 'importConfirm'])
    ->name('materialEntry.import.confirm');
