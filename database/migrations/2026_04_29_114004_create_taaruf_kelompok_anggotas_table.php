<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_kelompok_anggotas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('taaruf_kelompok_id')
                ->constrained('taaruf_kelompoks')
                ->cascadeOnDelete();

            $table->foreignId('pendaftar_id')
                ->constrained('pendaftars')
                ->cascadeOnDelete();

            $table->unsignedInteger('nomor_urut');
            $table->boolean('is_ketua')->default(false);

            $table->timestamps();

            $table->unique('pendaftar_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_kelompok_anggotas');
    }
};
