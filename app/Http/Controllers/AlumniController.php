<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use App\Models\Sampah;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogger;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumni::query();

        // Pencarian nama dan NIM
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Filter program studi
        if ($request->filled('program_studi')) {
            $query->where('program_studi', $request->program_studi);
        }

        // Filter tahun lulus
        if ($request->filled('tahun_lulus')) {
            $query->where('tahun_lulus', $request->tahun_lulus);
        }

        // Filter tanggal input
        if ($request->filled('input_dari')) {
            $query->whereDate('created_at', '>=', $request->input_dari);
        }

        if ($request->filled('input_sampai')) {
            $query->whereDate('created_at', '<=', $request->input_sampai);
        }

        // Daftar alumni
        $alumnis = $query
            ->orderBy('nama', 'asc')
            ->paginate(8)
            ->withQueryString();

        // Daftar program studi
        $programStudis = Alumni::select('program_studi')
            ->distinct()
            ->orderBy('program_studi')
            ->pluck('program_studi');

        // Kolom angkatan tidak tersedia di database
        $angkatans = [];

        // Daftar tahun kelulusan
        $tahunLulusList = Alumni::whereNotNull('tahun_lulus')
            ->select('tahun_lulus')
            ->distinct()
            ->orderByDesc('tahun_lulus')
            ->pluck('tahun_lulus');

        return view('alumni.index', compact(
            'alumnis',
            'programStudis',
            'angkatans',
            'tahunLulusList'
        ));
    }

    public function store(Request $request, ActivityLogger $activityLogger)
{
    $validated = $request->validate([
        'nim' => 'required|string|max:30|unique:alumnis,nim',
        'nama' => 'required|string|max:255',
        'program_studi' => 'required|string|max:255',
        'tanggal_lulus' => 'nullable|date',
        'tahun_lulus' => 'nullable|integer|min:1901|max:2155',
        'jenis_kelamin' => 'nullable|string|max:20',
        'tempat_lahir' => 'nullable|string|max:255',
        'tanggal_lahir' => 'nullable|date',
        'alamat' => 'nullable|string',
        'kota' => 'nullable|string|max:255',
        'pulau' => 'nullable|string|max:255',
        'no_telp' => 'nullable|string|max:255',
        'judul_ta' => 'nullable|string',
    ]);

    $validated['metode_input'] = 'Manual';
    $validated['is_verified'] = false;
    $validated['diinput_oleh'] = auth()->user()->name ?? 'Admin';

    $alumni = Alumni::create($validated);

    $activityLogger->log(
        'alumni.tambah',
        'Menambahkan data alumni ' . $alumni->nama . ' (' . $alumni->nim . ').',
        $alumni
    );

    return redirect()
        ->route('alumni.index')
        ->with('success', 'Data alumni berhasil ditambahkan.');
}

    public function show(Alumni $alumni)
    {
        return view('alumni.show', compact('alumni'));
    }

    public function edit(Alumni $alumni)
    {
        return view('alumni.edit', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:alumnis,nim,' . $alumni->id,
            'nama' => 'required|string|max:255',
            'program_studi' => 'required|string|max:255',
            'tanggal_lulus' => 'nullable|date',
            'tahun_lulus' => 'nullable|integer|min:1901|max:2155',
            'jenis_kelamin' => 'nullable|string|max:20',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:255',
            'pulau' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:255',
            'judul_ta' => 'nullable|string',
        ]);

        $alumni->update($validated);

        return redirect()
            ->route('alumni.index')
            ->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(
    Alumni $alumni,
    ActivityLogger $activityLogger
) {
    DB::transaction(function () use ($alumni, $activityLogger) {

        // Simpan data alumni ke Sampah
        Sampah::buang(
            'alumni',
            $alumni,
            $alumni->nama,
            $alumni->nim,
            $alumni->program_studi,
            null
        );

        // Catat aktivitas penghapusan
        $activityLogger->log(
            'alumni.hapus',
            'Memindahkan data alumni ' . $alumni->nama .
            ' (' . $alumni->nim . ') ke Sampah.'
        );

        // Hapus data dari tabel alumni
        $alumni->delete();
    });

    return redirect()
        ->route('alumni.index')
        ->with('success', 'Data alumni berhasil dipindahkan ke Sampah.');
}
}