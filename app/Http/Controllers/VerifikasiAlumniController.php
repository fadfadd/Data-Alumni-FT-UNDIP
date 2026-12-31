<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\User;
use App\Models\VerifikasiAlumni;
use App\Notifications\VerifikasiAlumniNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class VerifikasiAlumniController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'menunggu');

        // Hitung 4 kartu ringkasan atas
        $countMenunggu = VerifikasiAlumni::where('status', 'menunggu')->count();
        $countDiterima = VerifikasiAlumni::where('status', 'diterima')->count();
        $countDitolak  = VerifikasiAlumni::where('status', 'ditolak')->count();
        $totalAntrean  = VerifikasiAlumni::count();

        $query = VerifikasiAlumni::query();

        // Filter berdasarkan Tab Pill (Menunggu, Diterima, Ditolak, Semua)
        if ($status !== 'semua' && in_array($status, ['menunggu', 'diterima', 'ditolak'])) {
            $query->where('status', $status);
        }

        // Filter tanggal Dari - Sampai
        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $verifikasis = $query->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('verifikasi.index', compact(
            'verifikasis',
            'status',
            'countMenunggu',
            'countDiterima',
            'countDitolak',
            'totalAntrean'
        ));
    }

    // Terima data -> pindahkan otomatis ke tabel Data Alumni utama
    public function terima(VerifikasiAlumni $verifikasi)
    {
        Alumni::updateOrCreate(
            ['nim' => $verifikasi->nim],
            [
                'nama'          => $verifikasi->nama,
                'program_studi' => $verifikasi->program_studi,
                'angkatan'      => $verifikasi->angkatan ?? date('Y'),
                'tahun_lulus'   => $verifikasi->tahun_lulus,
                'email'         => $verifikasi->email,
                'no_telepon'    => $verifikasi->no_telepon,
                'alamat'        => $verifikasi->alamat,
            ]
        );

        $verifikasi->update(['status' => 'diterima']);

        Notification::send(
            User::where('status', User::STATUS_ACTIVE)->get(),
            new VerifikasiAlumniNotification(
                'telah diterima dan masuk ke Data Alumni',
                $verifikasi->nama,
                $verifikasi->nim
            )
        );

        return back()->with('success', "Data {$verifikasi->nama} diterima dan masuk ke Data Alumni.");
    }

    // Tolak data
    public function tolak(VerifikasiAlumni $verifikasi)
    {
        $verifikasi->update(['status' => 'ditolak']);

        Notification::send(
            User::where('status', User::STATUS_ACTIVE)->get(),
            new VerifikasiAlumniNotification(
                'telah ditolak',
                $verifikasi->nama,
                $verifikasi->nim
            )
        );

        return back()->with('success', "Data {$verifikasi->nama} ditolak.");
    }

    // Simulasi / Form Import Data ke antrean verifikasi
    public function import(Request $request)
    {
        $request->validate([
            'file_import' => 'required|file|mimes:xlsx,xls,csv,doc,docx,pdf|max:5120',
        ]);

        $fileName = $request->file('file_import')->getClientOriginalName();

        // Contoh memasukkan data dari file yang diunggah ke antrean verifikasi
        $verifikasi = VerifikasiAlumni::create([
            'nim'           => '210878' . rand(1000, 9999),
            'nama'          => 'Reza Fahlevi',
            'program_studi' => 'Teknik Sipil',
            'angkatan'      => 2022,
            'tahun_lulus'   => 2026,
            'sumber_file'   => $fileName,
            'status'        => 'menunggu',
        ]);

        Notification::send(
            User::where('status', User::STATUS_ACTIVE)->get(),
            new VerifikasiAlumniNotification(
                'masuk ke antrean verifikasi',
                $verifikasi->nama,
                $verifikasi->nim
            )
        );

        return back()->with('success', "File {$fileName} berhasil diunggah ke antrean verifikasi.");
    }
}