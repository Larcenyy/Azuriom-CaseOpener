<?php

use Azuriom\Plugin\CaseOpener\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your plugin. These
| routes are loaded by the RouteServiceProvider of your plugin within
| a group which contains the "web" middleware group and your plugin name
| as prefix. Now create something great!
|
*/

Route::middleware(['can:case-opener.admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/', [AdminController::class, 'store'])->name('stores');
    Route::post('save', [AdminController::class, 'setting'])->name('settings');

    Route::delete('/{id}', [AdminController::class, 'delete'])->name('deletes');
});

