<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiswaController::class, 'dashboard'])->name('dashboard');

Route::resource('siswa', SiswaController::class);
