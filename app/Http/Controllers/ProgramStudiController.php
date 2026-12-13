<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class ProgramStudiController extends Controller
{
    /**
     * Kolom alumni yang dihitung untuk "kelengkapan".
     * Satu alumni dianggap LENGKAP kalau semua kolom ini terisi.
     * (judul_ta tidak dihitung karena memang boleh kosong.)
     */
    private const KOLOM_LENGKAP = [
        'nama', 'nim', 'program_studi', 'tanggal_lulus', 'tahun_lulus',
        'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'alamat', 'kota', 'pulau', 'no_telp',
    ];

    public function index()
    {
        return view('prodi.index', ['items' => $this->daftar()]);
    }

    public function store(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);

        $data = $request->validate([
            'kode'    => ['required', 'regex:/^[A-Z][A-Z0-9]{2,3}$/', 'unique:program_studis,kode'],
            'nama'    => ['required', 'string', 'max:255', 'unique:program_studis,nama'],
            'jenjang' => ['required', Rule::in(['S1', 'S2', 'S3', 'D4'])],
            'kaprodi' => ['nullable', 'string', 'max:255'],
        ], $this->pesan());

        ProgramStudi::create($data);

        return response()->json(['ok' => true, 'items' => $this->daftar()]);
    }

    public function update(Request $request, ProgramStudi $prodi)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);

        $data = $request->validate([
            'kode'    => ['required', 'regex:/^[A-Z][A-Z0-9]{2,3}$/', Rule::unique('program_studis', 'kode')->ignore($prodi->id)],
            'nama'    => ['required', 'string', 'max:255', Rule::unique('program_studis', 'nama')->ignore($prodi->id)],
            'jenjang' => ['required', Rule::in(['S1', 'S2', 'S3', 'D4'])],
            'kaprodi' => ['nullable', 'string', 'max:255'],
        ], $this->pesan());

        DB::transaction(function () use ($prodi, $data) {
            $namaLama = $prodi->nama;

            $prodi->update($data);

            // Alumni menyimpan prodi sebagai teks nama. Kalau nama berubah,
            // ikut perbarui supaya alumni tidak "terlepas" dari prodinya.
            if ($namaLama !== $data['nama']) {
                DB::table('alumnis')->where('program_studi', $namaLama)
                    ->update(['program_studi' => $data['nama']]);
            }
        });

        return response()->json(['ok' => true, 'items' => $this->daftar()]);
    }

    public function destroy(Request $request, ProgramStudi $prodi)
    {
        $request->validate([
            'alasan' => ['required', 'string', 'min:8'],
        ], [
            'alasan.required' => 'Alasan penghapusan wajib diisi, minimal 8 karakter.',
            'alasan.min'      => 'Alasan penghapusan wajib diisi, minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($request, $prodi) {
            Sampah::buang(
                'program_studi',
                $prodi,
                $prodi->nama,
                'Kode: ' . $prodi->kode,
                'Jenjang: ' . $prodi->jenjang,
                $request->input('alasan')
            );

            // Data alumni sengaja tidak disentuh.
            $prodi->delete();
        });

        return response()->json(['ok' => true, 'items' => $this->daftar()]);
    }

    /**
     * Daftar prodi + angka statistik dari data alumni.
     */
    private function daftar(): array
    {
        $tahunIni = (int) now()->year;
        $stat = []; // nama prodi (huruf kecil) => [total, lulusTahunIni, lengkap]

        $kolom = array_values(array_unique(array_merge(['id', 'tahun_lulus'], self::KOLOM_LENGKAP)));

        foreach (DB::table('alumnis')->select($kolom)->cursor() as $a) {
            $attr = (array) $a;
            $key  = mb_strtolower(trim((string) ($attr['program_studi'] ?? '')));
            if ($key === '') continue;

            $stat[$key] ??= ['total' => 0, 'lulus' => 0, 'lengkap' => 0];
            $stat[$key]['total']++;

            if ((int) ($attr['tahun_lulus'] ?? 0) === $tahunIni) {
                $stat[$key]['lulus']++;
            }

            $lengkap = true;
            foreach (self::KOLOM_LENGKAP as $k) {
                if (trim((string) ($attr[$k] ?? '')) === '') { $lengkap = false; break; }
            }
            if ($lengkap) $stat[$key]['lengkap']++;
        }

        $adaRuteAlumni = Route::has('alumni.index');

        return ProgramStudi::orderBy('nama')->get()->map(function ($p) use ($stat, $adaRuteAlumni) {
            $s     = $stat[mb_strtolower(trim($p->nama))] ?? ['total' => 0, 'lulus' => 0, 'lengkap' => 0];
            $persen = $s['total'] > 0 ? (int) round($s['lengkap'] / $s['total'] * 100) : 0;

            return [
                'id'              => $p->id,
                'code'            => $p->kode,
                'subCode'         => $p->kode,
                'name'            => $p->nama,
                'jenjang'         => $p->jenjang,
                'kaprodi'         => $p->kaprodi,
                'totalAlumni'     => $s['total'],
                'lulusanTahunIni' => $s['lulus'],
                'kelengkapan'     => $persen . '%',
                // Halaman Data Alumni milik teman sudah mendukung ?program_studi=
                'alumniUrl'       => $adaRuteAlumni
                    ? route('alumni.index', ['program_studi' => $p->nama])
                    : '#',
            ];
        })->all();
    }

    private function pesan(): array
    {
        return [
            'kode.required'  => 'Kode prodi wajib diisi.',
            'kode.regex'     => 'Kode prodi harus 3-4 huruf atau angka dan diawali huruf, contoh SIP atau SIP2.',
            'kode.unique'    => 'Kode prodi ini sudah dipakai. Gunakan kode lain, contoh SIP2.',
            'nama.required'  => 'Nama program studi wajib diisi.',
            'nama.unique'    => 'Nama program studi ini sudah ada. Kalau jenjangnya berbeda, cantumkan jenjang di nama, contoh: Teknik Sipil (S2).',
            'jenjang.in'     => 'Jenjang tidak valid.',
        ];
    }
}