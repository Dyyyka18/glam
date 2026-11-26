<?php

use App\Http\Controllers\GlamController;
use App\Http\Middleware\GlamAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [GlamController::class, 'index']);
Route::post('/login', [GlamController::class, 'login']);
Route::post('/logout', [GlamController::class, 'logout']);

Route::middleware(GlamAuth::class)->prefix('api')->group(function () {
    Route::get('/data', [GlamController::class, 'data']);

    Route::post('/barang', [GlamController::class, 'storeBarang']);
    Route::put('/barang/{id}', [GlamController::class, 'updateBarang']);
    Route::delete('/barang/{id}', [GlamController::class, 'destroyBarang']);

    Route::post('/stok-masuk', [GlamController::class, 'stokMasuk']);
    Route::post('/stok-keluar', [GlamController::class, 'stokKeluar']);
});
