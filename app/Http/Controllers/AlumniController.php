<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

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

        // Filter angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        // Filter tahun lulus
        if ($request->filled('tahun_lulus')) {
            $query->where('tahun_lulus', $request->tahun_lulus);
        }

        // Filter tanggal input dari - sampai
        if ($request->filled('input_dari')) {
            $query->whereDate('created_at', '>=', $request->input_dari);
        }

        if ($request->filled('input_sampai')) {
            $query->whereDate('created_at', '<=', $request->input_sampai);
        }

        $alumnis = $query
            ->orderBy('nama', 'asc')
            ->paginate(8)
            ->withQueryString();

        $programStudis = Alumni::select('program_studi')
            ->distinct()
            ->orderBy('program_studi')
            ->pluck('program_studi');

        $angkatans = Alumni::select('angkatan')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:alumni,nim', // Diubah dari 'alumnis' ke 'alumni'
            'nama' => 'required|string|max:255',
            'program_studi' => 'required|string|max:255',
            'angkatan' => 'required|integer',
            'tahun_masuk' => 'nullable|integer',
            'tahun_lulus' => 'nullable|integer',
            'email' => 'nullable|email|max:255',
            'no_telepon' => 'nullable|string|max:25',
            'alamat' => 'nullable|string',
        ]);

        Alumni::create($validated);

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
            'nim' => 'required|string|max:30|unique:alumni,nim,' . $alumni->id, // Diubah ke 'alumni' dengan pengecualian ID saat update
            'nama' => 'required|string|max:255',
            'program_studi' => 'required|string|max:255',
            'angkatan' => 'required|integer',
            'tahun_masuk' => 'nullable|integer',
            'tahun_lulus' => 'nullable|integer',
            'email' => 'nullable|email|max:255',
            'no_telepon' => 'nullable|string|max:25',
            'alamat' => 'nullable|string',
        ]);

        $alumni->update($validated);

        return redirect()
            ->route('alumni.index')
            ->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni)
    {
        $alumni->delete();

        return redirect()
            ->route('alumni.index')
            ->with('success', 'Data alumni berhasil dihapus.');
    }
}