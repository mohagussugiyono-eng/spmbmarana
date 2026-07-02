<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_berkas', function (Blueprint $table) {
            $table->id();

            // User admin/panitia yang upload berkas
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Judul/nama berkas yang tampil di halaman
            $table->string('judul');

            // Keterangan tambahan, opsional
            $table->text('keterangan')->nullable();

            // Nama asli file dari komputer
            $table->string('nama_file_asli');

            // Path file di storage/app/public
            $table->string('path_file');

            // Extension file, contoh: pdf, docx, jpg, xlsx
            $table->string('ekstensi')->nullable();

            // Ukuran file dalam byte
            $table->unsignedBigInteger('ukuran_file')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_berkas');
    }
};
