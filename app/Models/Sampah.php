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
}