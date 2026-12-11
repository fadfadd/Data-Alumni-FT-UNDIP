<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KelolaAdminController extends Controller
{
    public function index(): View
    {
        $akun = User::query()
            ->whereIn('status', [User::STATUS_ACTIVE, User::STATUS_DISABLED])
            ->orderByRaw('status = ? desc', [User::STATUS_ACTIVE])
            ->orderByRaw('role = ? desc', [User::ROLE_SUPER_ADMIN])
            ->orderBy('created_at')
            ->get();

        $pending = User::query()
            ->where('status', User::STATUS_PENDING)
            ->orderBy('created_at')
            ->get();

        $statistik = [
            'total' => $akun->count(),
            'aktif' => $akun->where('status', User::STATUS_ACTIVE)->count(),
            'nonaktif' => $akun->where('status', User::STATUS_DISABLED)->count(),
        ];

        return view('kelola-admin.index', compact('akun', 'pending', 'statistik'));
    }

    // Menyetujui pendaftaran akun
    public function konfirmasi(
        Request $request,
        User $user,
        ActivityLogger $activityLogger
    ): RedirectResponse {

        if ($user->status !== User::STATUS_PENDING) {
            return back()->with('galat', 'Akun ini tidak sedang menunggu konfirmasi.');
        }

        $statusLama = $user->status;

        DB::transaction(function () use ($request, $user, $activityLogger, $statusLama) {

            $user->forceFill([
                'status' => User::STATUS_ACTIVE,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ])->save();

            $activityLogger->log(
                'admin.verifikasi',
                'Super Admin menyetujui pendaftaran akun ' . $user->name . '.',
                $user,
                [
                    'old' => $statusLama,
                    'new' => $user->status,
                ]
            );

        });

        return back()->with('sukses', 'Akun ' . $user->name . ' dikonfirmasi dan sudah bisa login.');
    }

    // Menolak pendaftaran akun
    public function tolak(
        User $user,
        ActivityLogger $activityLogger
    ): RedirectResponse {

        if ($user->status !== User::STATUS_PENDING) {
            return back()->with('galat', 'Akun ini tidak sedang menunggu konfirmasi.');
        }

        $statusLama = $user->status;

        DB::transaction(function () use ($user, $activityLogger, $statusLama) {

            $user->forceFill([
                'status' => User::STATUS_REJECTED,
            ])->save();

            $activityLogger->log(
                'admin.tolak',
                'Super Admin menolak pendaftaran akun ' . $user->name . '.',
                $user,
                [
                    'old' => $statusLama,
                    'new' => $user->status,
                ]
            );

        });

        return back()->with('sukses', 'Pendaftaran ' . $user->name . ' ditolak.');
    }

    // Mengaktifkan atau menonaktifkan akun
    public function status(
        Request $request,
        User $user,
        ActivityLogger $activityLogger
    ): RedirectResponse {

        if ($user->is($request->user())) {
            return back()->with('galat', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        if ($user->status === User::STATUS_ACTIVE) {

            $statusLama = $user->status;

            DB::transaction(function () use ($user, $activityLogger, $statusLama) {

                $user->forceFill([
                    'status' => User::STATUS_DISABLED,
                ])->save();

                $activityLogger->log(
                    'admin.nonaktifkan',
                    'Super Admin menonaktifkan akun ' . $user->name . '.',
                    $user,
                    [
                        'old' => $statusLama,
                        'new' => $user->status,
                    ]
                );

                // Mengakhiri sesi pengguna yang dinonaktifkan
                DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->delete();

            });

            return back()->with('sukses', 'Akun ' . $user->name . ' dinonaktifkan.');
        }

        if ($user->status === User::STATUS_DISABLED) {

            $statusLama = $user->status;

            DB::transaction(function () use ($user, $activityLogger, $statusLama) {

                $user->forceFill([
                    'status' => User::STATUS_ACTIVE,
                ])->save();

                $activityLogger->log(
                    'admin.aktifkan',
                    'Super Admin mengaktifkan kembali akun ' . $user->name . '.',
                    $user,
                    [
                        'old' => $statusLama,
                        'new' => $user->status,
                    ]
                );

            });

            return back()->with('sukses', 'Akun ' . $user->name . ' diaktifkan kembali.');
        }

        return back()->with('galat', 'Status akun ini tidak bisa diubah dari sini.');
    }
}