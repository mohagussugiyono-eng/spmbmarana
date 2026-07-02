<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_penilaian_aspeks', function (Blueprint $table) {
            $table->id();

            // Hari kegiatan ta'aruf: 1, 2, 3, atau 4
            $table->unsignedTinyInteger('hari');

            // Kode unik aspek, contoh: materi_1, kedisiplinan, nilai_tambahan
            $table->string('kode');

            // Nama yang tampil di halaman admin/panitia
            $table->string('nama_aspek');

            // Tipe penilaian:
            // individu = nilai per peserta
            // kelompok = nilai per kelompok
            $table->enum('tipe_penilaian', ['individu', 'kelompok'])->default('individu');

            // Urutan tampil dalam menu hari
            $table->unsignedInteger('urutan')->default(1);

            // Untuk nanti kalau ada aspek yang ingin disembunyikan tanpa hapus data
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['hari', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_penilaian_aspeks');
    }
};
