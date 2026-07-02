<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilai_seleksis', function (Blueprint $table) {
            // Kolom pilihan ganda
            $table->decimal('nilai_bahasa', 5, 2)->default(0)->after('nilai_pengetahuan_agama');

            // Kolom baca tulis (sub-komponen)
            $table->decimal('nilai_tulis_alquran', 5, 2)->default(0)->after('nilai_bahasa');
            $table->decimal('nilai_baca_alquran', 5, 2)->default(0)->after('nilai_tulis_alquran');
            $table->decimal('nilai_baca_tulis', 5, 2)->default(0)->after('nilai_baca_alquran');

            // Hapus kolom lama yang tidak dipakai
            $table->dropColumn(['nilai_lisan', 'total_nilai_tes_tulis', 'rata_rata_tes_tulis']);
        });
    }

    public function down(): void
    {
        Schema::table('nilai_seleksis', function (Blueprint $table) {
            $table->dropColumn(['nilai_bahasa', 'nilai_tulis_alquran', 'nilai_baca_alquran', 'nilai_baca_tulis']);
            $table->decimal('nilai_lisan', 5, 2)->default(0);
            $table->decimal('total_nilai_tes_tulis', 6, 2)->default(0);
            $table->decimal('rata_rata_tes_tulis', 5, 2)->default(0);
        });
    }
};
