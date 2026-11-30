<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\StokController;
use App\Http\Middleware\GlamAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(GlamAuth::class)->prefix('api')->group(function () {
    Route::get('/data', [DataController::class, 'index']);

    Route::post('/barang', [BarangController::class, 'store']);
    Route::put('/barang/{id}', [BarangController::class, 'update']);
    Route::delete('/barang/{id}', [BarangController::class, 'destroy']);

    Route::post('/stok-masuk', [StokController::class, 'masuk']);
    Route::post('/stok-keluar', [StokController::class, 'keluar']);
});
