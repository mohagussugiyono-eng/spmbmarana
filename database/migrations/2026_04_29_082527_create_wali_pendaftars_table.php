<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wali_pendaftars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pendaftar_id')
                ->constrained('pendaftars')
                ->cascadeOnDelete();

            $table->string('nama_wali');
            $table->enum('status_wali', ['Ayah', 'Ibu', 'Wali']);
            $table->string('nomor_hp_wali');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wali_pendaftars');
    }
};
