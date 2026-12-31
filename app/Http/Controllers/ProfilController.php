<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('approver');

        $aktivitas = collect();

        return view('profil.index', compact('user', 'aktivitas'));
    }

    // Mengubah nama pengguna
    public function updateNama(
        Request $request,
        ActivityLogger $activityLogger
    ): RedirectResponse {

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
        ]);

        $user = $request->user();
        $namaLama = $user->name;

        $user->update([
            'name' => $data['name'],
        ]);

        $activityLogger->log(
            'profile.update_name',
            'Pengguna mengubah nama profil.',
            $user,
            [
                'old' => $namaLama,
                'new' => $user->name,
            ]
        );

        return back()->with('status_nama', 'Nama berhasil diubah.');
    }

    // Mengubah foto profil
    public function updateFoto(Request $request): RedirectResponse
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Pilih foto terlebih dahulu.',
            'foto.uploaded' => 'Foto gagal diunggah. Ukuran maksimal 2 MB.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();
        $pathBaru = $request->file('foto')->store('foto-profil', 'public');

        // Hapus foto lama
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->forceFill([
            'foto' => $pathBaru,
        ])->save();

        return back()->with('status_foto', 'Foto profil berhasil diubah.');
    }

    // Menghapus foto profil
    public function hapusFoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
            $user->forceFill(['foto' => null])->save();
        }

        return back()->with('status_foto', 'Foto profil berhasil dihapus.');
    }

    // Mengubah password pengguna
    public function updatePassword(
        Request $request,
        ActivityLogger $activityLogger
    ): RedirectResponse {

        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'different:password_lama',
                'confirmed',
            ],
        ], [
            'password_lama.required' => 'Password saat ini wajib diisi.',
            'password_lama.current_password' => 'Password saat ini salah.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.max' => 'Password baru maksimal 72 karakter.',
            'password_baru.different' => 'Password baru harus berbeda dari password saat ini.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = $request->user();

        $user->forceFill([
            'password' => Hash::make($data['password_baru']),
            'must_change_password' => false,
        ])->save();

        $activityLogger->log(
            'profile.update_password',
            'Pengguna berhasil mengubah password.'
        );

        return back()->with('status_password', 'Password berhasil diubah.');
    }
}