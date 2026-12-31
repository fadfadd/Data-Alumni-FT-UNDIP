<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    protected $table = 'sampah';

    protected $fillable = [
        'tipe', 'item_id', 'nama', 'nim', 'prodi',
        'data', 'dihapus_oleh', 'alasan', 'dihapus_pada',
    ];

    protected $casts = [
        'data' => 'array',
        'dihapus_pada' => 'datetime',
    ];

    public function penghapus()
    {
        return $this->belongsTo(User::class, 'dihapus_oleh');
    }

    /**
     * Pindahkan sebuah data ke Sampah (menyimpan salinan lengkapnya).
     * Dipanggil dari tombol hapus di halaman Data Alumni / Program Studi.
     *
     * Contoh di AlumniController@destroy:
     *   Sampah::buang('alumni', $alumni, $alumni->nama, $alumni->nim, $alumni->prodi, $request->alasan);
     *   $alumni->delete();
     */
    public static function buang(
        string $tipe,          // 'alumni' atau 'program_studi'
        Model $item,           // data aslinya
        string $nama,
        ?string $nim = null,   // NIM alumni / kode program studi
        ?string $prodi = null,
        ?string $alasan = null
    ): self {
        return static::updateOrCreate(
            ['tipe' => $tipe, 'item_id' => $item->getKey()],
            [
                'nama'         => $nama,
                'nim'          => $nim,
                'prodi'        => $prodi,
                'data'         => $item->toArray(),
                'dihapus_oleh' => auth()->id(),
                'alasan'       => $alasan,
                'dihapus_pada' => now(),
            ]
        );
    }
}