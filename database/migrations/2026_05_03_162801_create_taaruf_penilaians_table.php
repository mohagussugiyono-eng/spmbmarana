<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_penilaians', function (Blueprint $table) {
            $table->id();

            // Kelompok peserta saat penilaian dilakukan
            $table->foreignId('taaruf_kelompok_id')
                ->constrained('taaruf_kelompoks')
                ->cascadeOnDelete();

            // Peserta yang dinilai
            $table->foreignId('pendaftar_id')
                ->constrained('pendaftars')
                ->cascadeOnDelete();

            // Aspek penilaian, contoh: Materi 1, Resume Materi 1, Kedisiplinan
            $table->foreignId('taaruf_penilaian_aspek_id')
                ->constrained('taaruf_penilaian_aspeks')
                ->cascadeOnDelete();

            // User/panitia yang input nilai terakhir
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Nilai boleh kosong pada form, tapi kalau disimpan nilainya numeric
            $table->decimal('nilai', 5, 2)->nullable();

            // Catatan opsional per peserta
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Satu peserta hanya punya satu nilai untuk satu aspek
            $table->unique(
                ['pendaftar_id', 'taaruf_penilaian_aspek_id'],
                'taaruf_individu_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_penilaians');
    }
};
