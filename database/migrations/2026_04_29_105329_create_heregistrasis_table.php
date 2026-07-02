<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('heregistrasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pendaftar_id')
                ->constrained('pendaftars')
                ->cascadeOnDelete();

            $table->enum('status_heregistrasi', [
                'Belum Heregistrasi',
                'Menunggu Pembayaran',
                'Berkas Kurang',
                'Sudah Heregistrasi',
                'Selesai'
            ])->default('Belum Heregistrasi');

            $table->string('bukti_pembayaran')->nullable();
            $table->text('catatan')->nullable();
            $table->date('tanggal_heregistrasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('heregistrasis');
    }
};
