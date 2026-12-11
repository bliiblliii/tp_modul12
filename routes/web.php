<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::get('/', [PegawaiController::class, 'index']);
Route::get('/tambah', [PegawaiController::class, 'createView']);
Route::post('/simpan', [PegawaiController::class, 'create']);