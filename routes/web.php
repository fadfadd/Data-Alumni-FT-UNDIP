
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\VerifikasiAlumniController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KelolaAdminController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\SampahController;

// Halaman utama
Route::redirect('/', '/login');

// Pengguna belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('register.store');

    // Lupa dan reset password
    Route::get('/lupa-password', [PasswordResetController::class, 'request'])
        ->name('password.request');

    Route::post('/lupa-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:5,10')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->name('password.store');
});

// Pengguna sudah login dan aktif
Route::middleware(['auth', 'active', 'password.fresh'])->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // Dashboard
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

    // Data Alumni (CRUD)
    Route::resource('alumni', AlumniController::class)
        ->parameters([
            'alumni' => 'alumni',
        ]);

    // Verifikasi Data Alumni
    Route::prefix('verifikasi-data')
        ->name('verifikasi.')
        ->group(function () {

            Route::get('/', [VerifikasiAlumniController::class, 'index'])
                ->name('index');

            Route::post('/import', [VerifikasiAlumniController::class, 'import'])
                ->name('import');

            Route::post('/{verifikasi}/terima', [VerifikasiAlumniController::class, 'terima'])
                ->name('terima');

            Route::post('/{verifikasi}/tolak', [VerifikasiAlumniController::class, 'tolak'])
                ->name('tolak');
        });

    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil');

    Route::put('/profil/nama', [ProfilController::class, 'updateNama'])
        ->name('profil.nama');

    Route::put('/profil/foto', [ProfilController::class, 'updateFoto'])
        ->name('profil.foto');

    Route::delete('/profil/foto', [ProfilController::class, 'hapusFoto'])
        ->name('profil.foto.hapus');

    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');

    // Activity Log
    Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])
        ->name('activity-logs.export');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');

    // Program Studi
    Route::get('/program-studi', [ProgramStudiController::class, 'index'])
        ->name('prodi.index');

    Route::post('/program-studi', [ProgramStudiController::class, 'store'])
        ->name('prodi.store');

    Route::put('/program-studi/{prodi}', [ProgramStudiController::class, 'update'])
        ->name('prodi.update');

    Route::delete('/program-studi/{prodi}', [ProgramStudiController::class, 'destroy'])
        ->name('prodi.destroy');

    // Sampah
    Route::get('/sampah', [SampahController::class, 'index'])
        ->name('sampah');

    Route::post('/sampah/pulihkan', [SampahController::class, 'pulihkan'])
        ->name('sampah.pulihkan');

    Route::post('/sampah/pulihkan-semua', [SampahController::class, 'pulihkanSemua'])
        ->name('sampah.pulihkan-semua');

    Route::middleware('super_admin')->group(function () {

        Route::delete('/sampah/hapus-permanen', [SampahController::class, 'hapusPermanen'])
            ->name('sampah.hapus');

        Route::delete('/sampah/kosongkan', [SampahController::class, 'kosongkan'])
            ->name('sampah.kosongkan');
    });

    // Kelola Admin - hanya Super Admin
    Route::middleware('super_admin')
        ->prefix('kelola-admin')
        ->name('akun.')
        ->group(function () {

            Route::get('/', [KelolaAdminController::class, 'index'])
                ->name('index');

            Route::post('/{user}/konfirmasi', [KelolaAdminController::class, 'konfirmasi'])
                ->name('konfirmasi');

            Route::post('/{user}/tolak', [KelolaAdminController::class, 'tolak'])
                ->name('tolak');

            Route::post('/{user}/status', [KelolaAdminController::class, 'status'])
                ->name('status');
        });

});
