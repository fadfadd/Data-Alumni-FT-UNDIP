<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiAlumni extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'program_studi',
        'angkatan',
        'tahun_lulus',
        'email',
        'no_telepon',
        'alamat',
        'sumber_file',
        'status',
        'catatan_error',
    ];
}