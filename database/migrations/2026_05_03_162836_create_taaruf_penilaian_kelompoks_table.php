<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_penilaian_kelompoks', function (Blueprint $table) {
            $table->id();

            // Kelompok yang dinilai
            $table->foreignId('taaruf_kelompok_id')
                ->constrained('taaruf_kelompoks')
                ->cascadeOnDelete();

            // Aspek penilaian kelompok, contoh: Harian Kelompok, General Review Per Kelompok
            $table->foreignId('taaruf_penilaian_aspek_id')
                ->constrained('taaruf_penilaian_aspeks')
                ->cascadeOnDelete();

            // User/panitia yang input nilai terakhir
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('nilai', 5, 2)->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Satu kelompok hanya punya satu nilai untuk satu aspek
            $table->unique(
                ['taaruf_kelompok_id', 'taaruf_penilaian_aspek_id'],
                'taaruf_kelompok_nilai_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_penilaian_kelompoks');
    }
};
