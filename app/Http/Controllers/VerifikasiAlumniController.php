<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\VerifikasiAlumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        return back()->with('success', "Data {$verifikasi->nama} diterima dan masuk ke Data Alumni.");
    }

    // Tolak data
    public function tolak(VerifikasiAlumni $verifikasi)
    {
        $verifikasi->update(['status' => 'ditolak']);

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
        VerifikasiAlumni::create([
            'nim'           => '210878' . rand(1000, 9999),
            'nama'          => 'Reza Fahlevi',
            'program_studi' => 'Teknik Sipil',
            'angkatan'      => 2022,
            'tahun_lulus'   => 2026,
            'sumber_file'   => $fileName,
            'status'        => 'menunggu',
        ]);

        return back()->with('success', "File {$fileName} berhasil diunggah ke antrean verifikasi.");
    }

    public function terimaSemua()
{
    $diterima = 0;
    $dilewati = 0;

    DB::transaction(function () use (&$diterima, &$dilewati) {
        // Ambil semua NIM yang sudah ada di tabel alumnis (dinormalisasi trim)
        $nimTerdaftar = Alumni::pluck('nim')
            ->map(fn ($nim) => trim((string) $nim))
            ->filter()
            ->flip();

        // Ambil antrean yang masih menunggu secara berurutan
        $antrean = VerifikasiAlumni::where('status', 'menunggu')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($antrean as $item) {
            $nimBersih = trim((string) $item->nim);

            // Jika NIM kosong, sudah ada di Alumni, atau sudah kembar di antrean ini -> lewati
            if ($nimBersih === '' || $nimTerdaftar->has($nimBersih)) {
                $dilewati++;
                continue;
            }

            Alumni::create([
                'nim'           => $nimBersih,
                'nama'          => $item->nama,
                'program_studi' => $item->program_studi,
                'angkatan'      => $item->angkatan ?? date('Y'),
                'tahun_lulus'   => $item->tahun_lulus,
                'email'         => $item->email,
                'no_telepon'    => $item->no_telepon,
                'alamat'        => $item->alamat,
            ]);

            $item->update([
                'status'        => 'diterima',
                'catatan_error' => null,
            ]);

            // Catat NIM agar baris kembar berikutnya di antrean yang sama ikut dilewati
            $nimTerdaftar->put($nimBersih, true);
            $diterima++;
        }
    });

    return redirect()
        ->route('verifikasi.index', ['status' => 'menunggu'])
        ->with('success', "Proses selesai: {$diterima} data diterima ke Data Alumni, {$dilewati} data dilewati karena NIM double.");
}
}