<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\Sampah;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SampahController extends Controller
{
    public function index()
    {
        $items = Sampah::with('penghapus')->latest('dihapus_pada')->get()->map(fn ($s) => [
            'id'         => $s->id,
            'initials'   => $this->inisial($s->nama),
            'name'       => $s->nama,
            'nim'        => $s->nim ?? '-',
            'prodi'      => $s->prodi ?? '-',
            'angkatan'   => $s->data['angkatan'] ?? '-',
            'tahunLulus' => $s->data['tahun_lulus'] ?? '-',
            'category'   => $s->tipe === 'alumni' ? 'Alumni' : 'Program Studi',
            'deletedBy'  => $s->penghapus->name ?? '-',
            'reason'     => $s->alasan ?? '-',
            'deletedAt'  => $s->dihapus_pada->locale('id')->translatedFormat('j M Y'),
            'dateISO'    => $s->dihapus_pada->format('Y-m-d'),
            'timestamp'  => $s->dihapus_pada->getTimestamp() * 1000,
            // Sisa hari sebelum dihapus otomatis (batas 30 hari)
            'daysLeft'   => max(0, 30 - (int) floor(now()->diffInDays($s->dihapus_pada, true))),
        ]);

        return view('sampah.index', ['items' => $items]);
    }

    // Pulihkan yang dicentang
    public function pulihkan(Request $request)
    {
        $gagal = $this->pulihkanBanyak(Sampah::whereIn('id', $request->input('keys', []))->get());

        return response()->json(['ok' => true, 'gagal' => $gagal]);
    }

    // Pulihkan semua
    public function pulihkanSemua()
    {
        $gagal = $this->pulihkanBanyak(Sampah::all());

        return response()->json(['ok' => true, 'gagal' => $gagal]);
    }

    // Hapus permanen yang dicentang
    public function hapusPermanen(Request $request)
    {
        foreach (Sampah::whereIn('id', $request->input('keys', []))->get() as $s) {
            $this->buangAsli($s);
            $s->delete();
        }
        return response()->json(['ok' => true]);
    }

    // Kosongkan sampah
    public function kosongkan()
    {
        foreach (Sampah::all() as $s) {
            $this->buangAsli($s);
            $s->delete();
        }
        return response()->json(['ok' => true]);
    }

    /**
     * Pulihkan banyak data sekaligus.
     * Yang berhasil dihapus dari Sampah; yang bentrok tetap di Sampah
     * dan alasannya dikembalikan sebagai daftar pesan.
     */
    private function pulihkanBanyak($daftar): array
    {
        $gagal = [];

        foreach ($daftar as $s) {
            $pesan = $this->kembalikan($s);

            if ($pesan === null) {
                $s->delete();
            } else {
                $gagal[] = $pesan;
            }
        }

        return $gagal;
    }

    private function kelasModel(Sampah $s): string
    {
        return $s->tipe === 'alumni' ? 'App\\Models\\Alumni' : 'App\\Models\\ProgramStudi';
    }

    // Kembalikan data ke tabel aslinya. Mengembalikan null kalau berhasil,
    // atau teks alasan kalau tidak bisa dipulihkan.
    private function kembalikan(Sampah $s): ?string
    {
        $kelas = $this->kelasModel($s);
        if (!class_exists($kelas)) return null;

        $asli = method_exists($kelas, 'withTrashed')
            ? $kelas::withTrashed()->find($s->item_id)
            : $kelas::find($s->item_id);

        if ($asli) {
            if (method_exists($asli, 'restore')) $asli->restore();
            return null;
        }

        // Program studi: nama atau kode tidak boleh kembar dengan yang sudah aktif
        if ($s->tipe === 'program_studi') {
            $bentrok = $this->cekBentrokProdi($s);
            if ($bentrok !== null) return $bentrok;
        }

        try {
            $dataAsli = $s->data ?? [];
            unset($dataAsli['jenjang']);
            (new $kelas)->forceFill($dataAsli)->save();
        } catch (UniqueConstraintViolationException $e) {
            return "\"{$s->nama}\" tidak bisa dipulihkan karena sudah ada data lain dengan isi yang sama. "
                 . "Hapus atau ubah data yang baru dulu, lalu coba lagi.";
        }

        return null;
    }

    private function cekBentrokProdi(Sampah $s): ?string
    {
        $kode = $s->data['kode'] ?? null;
        $nama = $s->data['nama'] ?? $s->nama;

        $kodeBentrok = $kode && ProgramStudi::where('kode', $kode)->exists();
        $namaBentrok = ProgramStudi::where('nama', $nama)->exists();

        if (!$kodeBentrok && !$namaBentrok) return null;

        $sebab = match (true) {
            $kodeBentrok && $namaBentrok => "kode {$kode} dan nama \"{$nama}\"",
            $kodeBentrok                 => "kode {$kode}",
            default                      => "nama \"{$nama}\"",
        };

        return "Program studi \"{$nama}\" tidak bisa dipulihkan karena {$sebab} sudah dipakai program studi lain. "
             . "Hapus atau ubah yang baru dulu (misalnya tambahkan jenjang di namanya, seperti \"Teknik Sipil (S2)\", dan beri kode lain), lalu coba lagi.";
    }

    // Kalau data aslinya masih "terhapus sementara", buang juga
    private function buangAsli(Sampah $s): void
    {
        $kelas = $this->kelasModel($s);
        if (class_exists($kelas) && method_exists($kelas, 'onlyTrashed')) {
            $kelas::onlyTrashed()->find($s->item_id)?->forceDelete();
        }
    }

    private function inisial(string $nama): string
    {
        return Str::of($nama)->explode(' ')->take(2)
            ->map(fn ($k) => Str::substr($k, 0, 1))->join('');
    }
}