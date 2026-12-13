
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KelolaAdminController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\VerifikasiAlumniController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('register.store');

    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:5,10')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        $totalAlumni = DB::table('alumnis')->count();

        $lulusan2007 = DB::table('alumnis')
            ->where('tahun_lulus', 2007)
            ->count();

        $perProdi = DB::table('alumnis')
            ->select('program_studi', DB::raw('count(*) as total'))
            ->groupBy('program_studi')
            ->orderByDesc('total')
            ->get();

        $perTahun = DB::table('alumnis')
            ->whereNotNull('tahun_lulus')
            ->select('tahun_lulus', DB::raw('count(*) as total'))
            ->groupBy('tahun_lulus')
            ->orderBy('tahun_lulus')
            ->get();

        $alumniTerbaru = DB::table('alumnis')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalAlumni',
            'lulusan2007',
            'perProdi',
            'perTahun',
            'alumniTerbaru'
        ));
    })->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil/nama', [ProfilController::class, 'updateNama'])->name('profil.nama');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    Route::middleware('super_admin')
        ->prefix('kelola-admin')
        ->name('akun.')
        ->group(function () {
            Route::get('/', [KelolaAdminController::class, 'index'])->name('index');
            Route::post('/{user}/konfirmasi', [KelolaAdminController::class, 'konfirmasi'])->name('konfirmasi');
            Route::post('/{user}/tolak', [KelolaAdminController::class, 'tolak'])->name('tolak');
            Route::post('/{user}/status', [KelolaAdminController::class, 'status'])->name('status');
        });

    Route::resource('alumni', AlumniController::class)->parameters([
        'alumni' => 'alumni',
    ]);

    Route::prefix('verifikasi-data')->name('verifikasi.')->group(function () {
    Route::get('/', [VerifikasiAlumniController::class, 'index'])->name('index');
    Route::post('/import', [VerifikasiAlumniController::class, 'import'])->name('import');
    Route::post('/terima-semua', [VerifikasiAlumniController::class, 'terimaSemua'])->name('terimaSemua');
    Route::post('/{verifikasi}/terima', [VerifikasiAlumniController::class, 'terima'])->name('terima');
    Route::post('/{verifikasi}/tolak', [VerifikasiAlumniController::class, 'tolak'])->name('tolak');
});

});
