<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_seleksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pendaftar_id')
                ->constrained('pendaftars')
                ->cascadeOnDelete();

            $table->decimal('nilai_pengetahuan_umum', 5, 2)->default(0);
            $table->decimal('nilai_pengetahuan_agama', 5, 2)->default(0);
            $table->decimal('total_nilai_tes_tulis', 5, 2)->default(0);
            $table->decimal('rata_rata_tes_tulis', 5, 2)->default(0);

            $table->decimal('nilai_lisan', 5, 2)->default(0);
            $table->decimal('nilai_psikotes', 5, 2)->default(0);

            $table->decimal('total_nilai_keseluruhan', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);

            $table->enum('status_seleksi', [
                'Belum Tes',
                'Lulus',
                'Tidak Lulus (Pembinaan)'
            ])->default('Belum Tes');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_seleksis');
    }
};
