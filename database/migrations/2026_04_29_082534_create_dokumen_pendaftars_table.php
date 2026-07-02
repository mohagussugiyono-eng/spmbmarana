<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pendaftars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pendaftar_id')
                ->constrained('pendaftars')
                ->cascadeOnDelete();

            $table->string('foto_kk');
            $table->string('foto_diri');
            $table->string('akta_lahir')->nullable();
            $table->string('ijazah_skl')->nullable();
            $table->string('kip_pkh')->nullable();

            $table->enum('status_kk', ['Belum Dicek', 'Valid', 'Revisi', 'Ditolak'])->default('Belum Dicek');
            $table->enum('status_foto_diri', ['Belum Dicek', 'Valid', 'Revisi', 'Ditolak'])->default('Belum Dicek');
            $table->enum('status_akta_lahir', ['Belum Dicek', 'Valid', 'Revisi', 'Ditolak'])->default('Belum Dicek');
            $table->enum('status_ijazah_skl', ['Belum Dicek', 'Valid', 'Revisi', 'Ditolak'])->default('Belum Dicek');
            $table->enum('status_kip_pkh', ['Belum Dicek', 'Valid', 'Revisi', 'Ditolak'])->default('Belum Dicek');

            $table->text('catatan_verifikasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pendaftars');
    }
};
