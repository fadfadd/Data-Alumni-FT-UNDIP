<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/alumni', 'alumni.index');
Route::view('/sampah', 'sampah.index');