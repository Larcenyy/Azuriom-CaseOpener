<?php

use Azuriom\Plugin\CaseOpener\Controllers\CaseOpenerHomeController;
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


Route::get('/', [CaseOpenerHomeController::class, 'index'])->name('index');
// Route::post('/openchest', [CaseOpenerHomeController::class, 'openChest'])->name('openChest');
Route::post('spin', [CaseOpenerHomeController::class, 'startSpin'])->name('startSpin');
Route::post('getwin', [CaseOpenerHomeController::class, 'getWin'])->name('getWin');
