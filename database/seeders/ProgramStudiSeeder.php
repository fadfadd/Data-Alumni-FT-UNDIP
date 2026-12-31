<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProgramStudi;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'ARS', 'nama' => 'Teknik Arsitektur'],
            ['kode' => 'ELK', 'nama' => 'Teknik Elektro'],
            ['kode' => 'IND', 'nama' => 'Teknik Industri'],
            ['kode' => 'KIM', 'nama' => 'Teknik Kimia'],
            ['kode' => 'LKG', 'nama' => 'Teknik Lingkungan'],
            ['kode' => 'MSN', 'nama' => 'Teknik Mesin'],
            ['kode' => 'PLN', 'nama' => 'Teknik Planologi'],
            ['kode' => 'SIP', 'nama' => 'Teknik Sipil'],
        ];

        foreach ($data as $prodi) {
            ProgramStudi::updateOrCreate(
                ['kode' => $prodi['kode']],
                [
                    'nama' => $prodi['nama'],
                    'kaprodi' => null,
                ]
            );
        }
    }
}
