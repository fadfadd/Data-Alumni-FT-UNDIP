<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 4)->unique();      // contoh: SIP
            $table->string('nama')->unique();         // contoh: Teknik Sipil
            $table->string('jenjang', 2);             // S1 / S2 / S3 / D4
            $table->string('kaprodi')->nullable();    // ketua program studi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_studis');
    }
};