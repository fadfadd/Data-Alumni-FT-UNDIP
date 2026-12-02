<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\VerifikasiAlumniController;

Route::get('/', function () {
    return redirect()->route('alumni.index');
});

Route::resource('alumni', AlumniController::class)->parameters([
    'alumni' => 'alumni'

]);

Route::prefix('verifikasi-data')->name('verifikasi.')->group(function () {
    Route::get('/', [VerifikasiAlumniController::class, 'index'])->name('index');
    Route::post('/import', [VerifikasiAlumniController::class, 'import'])->name('import');
    Route::post('/{verifikasi}/terima', [VerifikasiAlumniController::class, 'terima'])->name('terima');
    Route::post('/{verifikasi}/tolak', [VerifikasiAlumniController::class, 'tolak'])->name('tolak');
});
