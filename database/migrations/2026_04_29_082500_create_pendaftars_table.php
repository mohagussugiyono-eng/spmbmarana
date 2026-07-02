<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftars', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_pendaftaran')->unique();

            $table->string('nisn')->nullable();
            $table->string('nik')->unique();
            $table->string('nomor_kk');
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('agama');
            $table->integer('anak_ke')->nullable();
            $table->integer('jumlah_saudara')->nullable();
            $table->string('kewarganegaraan')->default('Indonesia');

            $table->string('nomor_hp');
            $table->enum('status_zonasi', ['Bangkalan', 'Sampang', 'Sumenep', 'Pamekasan', 'Luar Madura'])->nullable();

            $table->enum('status_verifikasi', [
                'Belum Diverifikasi',
                'Lengkap',
                'Perlu Revisi',
                'Ditolak'
            ])->default('Belum Diverifikasi');

            $table->enum('status_seleksi', [
                'Belum Tes',
                'Sudah Tes',
                'Lulus',
                'Tidak Lulus',
                'Tes Ulang',
                'Cadangan'
            ])->default('Belum Tes');

            $table->boolean('persetujuan')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftars');
    }
};
