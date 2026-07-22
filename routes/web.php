<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\SubeController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PuanlamaController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\ApiController;

Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::get('/cikis', [AuthController::class, 'logout'])->name('logout');

Route::middleware([\App\Http\Middleware\CheckBirimSession::class])->group(function () {
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');

    Route::get('/puanlama', [PuanlamaController::class, 'index'])->name('puanlama');

    Route::get('/raporlar', [RaporController::class, 'index'])->name('raporlar');

    Route::get('/subeler', [SubeController::class, 'index'])->name('subeler');
    Route::post('/subeler', [SubeController::class, 'store']);

    Route::get('/kategoriler', [KategoriController::class, 'index'])->name('kategoriler');

    Route::prefix('api')->group(function () {
        Route::post('/donem_olustur', [ApiController::class, 'donem_olustur']);
        Route::post('/donem_durum_degistir', [ApiController::class, 'donem_durum_degistir']);
        Route::post('/donem_sil', [ApiController::class, 'donem_sil']);
        Route::post('/kategoriler_kaydet', [ApiController::class, 'kategoriler_kaydet']);
        Route::post('/kategoriler_kopyala', [ApiController::class, 'kategoriler_kopyala']);

        Route::get('/donem_subelerini_getir', [ApiController::class, 'donem_subelerini_getir']);

        Route::get('/donem_kategorileri_getir', [ApiController::class, 'donem_kategorileri_getir']);

        Route::get('/sube_verisi_getir', [ApiController::class, 'sube_verisi_getir']);
        Route::post('/puanlama_kaydet', [ApiController::class, 'puanlama_kaydet']);

        Route::get('/excel_karnes_indir', [App\Http\Controllers\ExcelController::class, 'karnesIndir']);
        Route::get('/excel_toplu_indir', [App\Http\Controllers\ExcelController::class, 'topluIndir']);
        Route::get('/excel_karsilastirma_indir', [App\Http\Controllers\ExcelController::class, 'karsilastirmaIndir']);
    });
});
