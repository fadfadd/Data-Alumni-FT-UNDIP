<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampah', function (Blueprint $table) {
            $table->id();
            $table->string('tipe', 20);                 // 'alumni' atau 'program_studi'
            $table->unsignedBigInteger('item_id');      // id data aslinya
            $table->string('nama');
            $table->string('nim')->nullable();          // NIM alumni / kode program studi
            $table->string('prodi')->nullable();
            $table->json('data')->nullable();           // salinan lengkap data asli
            $table->foreignId('dihapus_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('alasan')->nullable();
            $table->timestamp('dihapus_pada')->useCurrent();
            $table->timestamps();

            $table->unique(['tipe', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampah');
    }
};