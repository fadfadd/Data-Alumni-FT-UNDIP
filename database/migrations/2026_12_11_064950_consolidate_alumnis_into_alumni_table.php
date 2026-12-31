<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni', function (Blueprint $table) {
            $table->unsignedSmallInteger('angkatan')->nullable()->change();
        });
        
        // Tambahkan kolom tambahan ke tabel alumni jika belum tersedia.
        $columns = [
            'tanggal_lulus' => fn ($table) => $table->date('tanggal_lulus')->nullable(),
            'jenis_kelamin' => fn ($table) => $table->string('jenis_kelamin', 20)->nullable(),
            'tempat_lahir' => fn ($table) => $table->string('tempat_lahir')->nullable(),
            'tanggal_lahir' => fn ($table) => $table->date('tanggal_lahir')->nullable(),
            'kota' => fn ($table) => $table->string('kota')->nullable(),
            'pulau' => fn ($table) => $table->string('pulau')->default('Jawa'),
            'judul_ta' => fn ($table) => $table->text('judul_ta')->nullable(),
            'diinput_oleh' => fn ($table) => $table->string('diinput_oleh')->default('Admin Fakultas'),
            'metode_input' => fn ($table) => $table->string('metode_input', 20)->default('Manual'),
            'is_verified' => fn ($table) => $table->boolean('is_verified')->default(true),
        ];

        foreach ($columns as $name => $definition) {
            if (! Schema::hasColumn('alumni', $name)) {
                Schema::table('alumni', function (Blueprint $table) use ($definition) {
                    $definition($table);
                });
            }
        }

        // Pindahkan data dari alumnis tanpa menimpa data alumni yang sudah ada.
        if (Schema::hasTable('alumnis')) {
            DB::table('alumnis')
                ->orderBy('id')
                ->chunk(500, function ($rows) {
                    foreach ($rows as $row) {
                        $data = [
                            'nim' => $row->nim,
                            'nama' => $row->nama,
                            'program_studi' => $row->program_studi,
                            'tahun_lulus' => $row->tahun_lulus,
                            'alamat' => $row->alamat,
                            'no_telepon' => $row->no_telp,
                            'tanggal_lulus' => $row->tanggal_lulus,
                            'jenis_kelamin' => $row->jenis_kelamin,
                            'tempat_lahir' => $row->tempat_lahir,
                            'tanggal_lahir' => $row->tanggal_lahir,
                            'kota' => $row->kota,
                            'pulau' => $row->pulau,
                            'judul_ta' => $row->judul_ta,
                            'diinput_oleh' => $row->diinput_oleh,
                            'metode_input' => $row->metode_input,
                            'is_verified' => $row->is_verified,
                            'created_at' => $row->created_at,
                            'updated_at' => $row->updated_at,
                        ];

                        // Hanya masukkan NIM yang belum ada.
                        if (! DB::table('alumni')->where('nim', $row->nim)->exists()) {
                            DB::table('alumni')->insert($data);
                        }
                    }
                });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom atau data agar informasi alumni tetap aman.
    }
};