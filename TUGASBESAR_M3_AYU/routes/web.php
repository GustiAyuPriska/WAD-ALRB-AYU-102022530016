<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FarmasiController;

Route::get('/data-obat', [FarmasiController::class, 'indexObat']);
Route::get('/kategori-obat', [FarmasiController::class, 'indexKategori']);
Route::post('/tambah-obat', [FarmasiController::class, 'storeObat']);
Route::get('/hapus-obat/{id}', [FarmasiController::class, 'destroyObat']);