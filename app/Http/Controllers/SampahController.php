<?php

namespace App\Http\Controllers;

use App\Models\Sampah;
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
        foreach (Sampah::whereIn('id', $request->input('keys', []))->get() as $s) {
            $this->kembalikan($s);
            $s->delete();
        }
        return response()->json(['ok' => true]);
    }

    // Pulihkan semua
    public function pulihkanSemua()
    {
        foreach (Sampah::all() as $s) {
            $this->kembalikan($s);
            $s->delete();
        }
        return response()->json(['ok' => true]);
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

    private function kelasModel(Sampah $s): string
    {
        return $s->tipe === 'alumni' ? 'App\\Models\\Alumni' : 'App\\Models\\ProgramStudi';
    }

    // Kembalikan data ke tabel aslinya
    private function kembalikan(Sampah $s): void
    {
        $kelas = $this->kelasModel($s);
        if (!class_exists($kelas)) return;

        $asli = method_exists($kelas, 'withTrashed')
            ? $kelas::withTrashed()->find($s->item_id)
            : $kelas::find($s->item_id);

        if ($asli) {
            if (method_exists($asli, 'restore')) $asli->restore();
            return;
        }

        (new $kelas)->forceFill($s->data ?? [])->save();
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