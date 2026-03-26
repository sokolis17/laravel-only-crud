<?php

use App\Http\Controllers\Api\YandexDiskController;
use Illuminate\Support\Facades\Route;

Route::prefix('disk')->group(function () {
    Route::get('/info',      [YandexDiskController::class, 'info']);
    Route::get('/files',     [YandexDiskController::class, 'files']);
    Route::post('/folder',   [YandexDiskController::class, 'createFolder']);
    Route::post('/upload',   [YandexDiskController::class, 'upload']);
    Route::get('/download',  [YandexDiskController::class, 'download']);
    Route::post('/rename',   [YandexDiskController::class, 'rename']);
    Route::post('/replace',  [YandexDiskController::class, 'replace']);
    Route::post('/delete',   [YandexDiskController::class, 'delete']);
});