<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\DosenController;

// Halaman Welcome
Route::get('/', function () {
    return view('welcome'); // tampilkan halaman welcome.blade.php
})->name('welcome');

// Resource route untuk CRUD
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('dosen', DosenController::class);
Route::resource('matakuliah', MataKuliahController::class);
