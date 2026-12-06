<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 30);
            $table->string('nama');
            $table->string('program_studi');
            $table->integer('angkatan')->nullable();
            $table->integer('tahun_lulus')->nullable();
            $table->string('email')->nullable();
            $table->string('no_telepon', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('sumber_file')->default('Import_Alumni_2026.xlsx');
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan_error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_alumnis');
    }
};