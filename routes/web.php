<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/pos', [POSController::class, 'index'])->name('pos');
Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/reports', [ReportController::class, 'index'])->name('reports');
