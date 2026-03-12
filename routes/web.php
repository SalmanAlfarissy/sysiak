<?php

use App\Http\Controllers\AlgoritmaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UjianController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

Route::get('/',[DashboardController::class,'index']);

Route::resource('siswa',SiswaController::class);
Route::resource('matpel',MataPelajaranController::class);
Route::resource('ujian',UjianController::class);
Route::resource('peserta',PesertaController::class);
Route::resource('nilai',NilaiController::class);

Route::get('/laporan/ujian', [LaporanController::class,'ujian']);
Route::get('/laporan/jumlah-lulus', [LaporanController::class,'jumlahLulus']);
Route::get('/laporan/tidak-lulus', [LaporanController::class,'tidakLulus']);

Route::get('/algoritma/pembalik-string',[AlgoritmaController::class,'pembalikString']);
Route::post('/algoritma/pembalik-string',[AlgoritmaController::class,'prosesString']);

Route::get('/algoritma/bilangan-prima',[AlgoritmaController::class,'bilanganPrima']);
Route::post('/algoritma/bilangan-prima',[AlgoritmaController::class,'prosesPrima']);

Route::get('/algoritma/hitung-umur',[AlgoritmaController::class,'hitungUmur']);
Route::post('/algoritma/hitung-umur',[AlgoritmaController::class,'prosesUmur']);

Route::get('/algoritma/sorting-nilai',[AlgoritmaController::class,'sortingNilai']);
Route::post('/algoritma/sorting-nilai',[AlgoritmaController::class,'prosesSorting']);
