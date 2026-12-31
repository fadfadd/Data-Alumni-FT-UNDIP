<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Hapus permanen isi Sampah yang sudah lewat 30 hari (tiap hari pukul 00.10 WIB)
Schedule::command('sampah:bersihkan')->dailyAt('00:10')->timezone('Asia/Jakarta');
