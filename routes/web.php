<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('clients', ClientController::class);
Route::resource('products', ProductController::class);
Route::resource('sales', SaleController::class);

Route::post('/sales/add-item', [SaleController::class, 'addItem'])->name('sales.addItem');
Route::post('/sales/remove-item/{index}', [SaleController::class, 'removeItem'])->name('sales.removeItem');
Route::get('/sales/{sale}/pdf', [SaleController::class, 'generatePdf'])->name('sales.generatePdf');
