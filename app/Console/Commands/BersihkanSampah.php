<?php

namespace App\Console\Commands;

use App\Models\Sampah;
use Illuminate\Console\Command;

class BersihkanSampah extends Command
{
    protected $signature = 'sampah:bersihkan {--uji : Hanya tampilkan yang akan dihapus, tanpa menghapus}';

    protected $description = 'Hapus permanen isi Sampah yang sudah lebih dari 30 hari';

    // Sama dengan hitungan "X hari lagi" di halaman Sampah
    private const BATAS_HARI = 30;

    public function handle(): int
    {
        $batas = now()->subDays(self::BATAS_HARI);

        $kedaluwarsa = Sampah::where('dihapus_pada', '<=', $batas)->get();

        if ($kedaluwarsa->isEmpty()) {
            $this->info('Tidak ada data Sampah yang sudah lewat ' . self::BATAS_HARI . ' hari.');
            return self::SUCCESS;
        }

        foreach ($kedaluwarsa as $s) {
            $this->line("- [{$s->tipe}] {$s->nama} (dihapus {$s->dihapus_pada->format('Y-m-d')})");
        }

        if ($this->option('uji')) {
            $this->warn($kedaluwarsa->count() . ' data akan dihapus permanen (mode uji, belum ada yang dihapus).');
            return self::SUCCESS;
        }

        // Data aslinya sudah dihapus saat masuk Sampah, jadi cukup buang catatan Sampah-nya.
        Sampah::whereIn('id', $kedaluwarsa->pluck('id'))->delete();

        $this->info($kedaluwarsa->count() . ' data Sampah dihapus permanen.');

        return self::SUCCESS;
    }
}