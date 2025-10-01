<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BookingController;

use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\PegawaiController;

Route::get('/pegawai', [PegawaiController::class, 'index']);


Route::get('/', function () {
    return view('welcome');
});

Route::get('/lapangan', [LapanganController::class, 'index']);
Route::get('/lapangan/show/{nama?}', [LapanganController::class, 'show']);

Route::get('/booking', [BookingController::class, 'index']);
Route::get('/booking/show/{id?}', [BookingController::class, 'show']);

Route::get('/user', [UserController::class, 'index']);
Route::get('/user/show/{username?}', [UserController::class, 'show']);

Route::get('/matakuliah', [MatakuliahController::class, 'index']);
Route::get('/matakuliah/show/{kode?}', [MatakuliahController::class, 'show']);

Route::get('/home', [HomeController::class, 'index']);