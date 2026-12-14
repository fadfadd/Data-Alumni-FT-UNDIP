<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('program_studis', 'jenjang')) {
            Schema::table('program_studis', function (Blueprint $table) {
                $table->dropColumn('jenjang');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('program_studis', 'jenjang')) {
            Schema::table('program_studis', function (Blueprint $table) {
                $table->string('jenjang', 2)->default('S1')->after('nama');
            });
        }
    }
};