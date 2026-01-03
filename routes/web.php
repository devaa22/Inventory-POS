<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('/login');
});

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
});



Route::middleware(['auth','role:super_admin,admin'])->group(function () {
    Route::get('/stocks', [StockController::class, 'index']);
    Route::post('/stocks/in', [StockController::class, 'stockIn']);
});

Route::get('/stock-movements/create', [StockMovementController::class, 'create']);
Route::post('/stock-movements', [StockMovementController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/pos', [PosController::class, 'create']);
    Route::post('/pos', [PosController::class, 'store']);
});