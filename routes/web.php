<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);


Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);

Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('master_items.categories.index');
Route::get('/categories/form/{id?}', [App\Http\Controllers\CategoryController::class, 'form'])->name('master_items.categories.form');
Route::post('/categories/form/{id?}', [App\Http\Controllers\CategoryController::class, 'save'])->name('master_items.categories.save');
Route::get('/categories/show/{id}', [App\Http\Controllers\CategoryController::class, 'show'])->name('master_items.categories.show');
Route::get('/categories/delete/{id}', [App\Http\Controllers\CategoryController::class, 'delete'])->name('master_items.categories.delete');

Route::get('/master-items/export/excel', [App\Http\Controllers\MasterItemsController::class, 'exportExcel']);
Route::get('/categories/print/{id}', [App\Http\Controllers\CategoryController::class, 'printPdf'])->name('master_items.categories.print');