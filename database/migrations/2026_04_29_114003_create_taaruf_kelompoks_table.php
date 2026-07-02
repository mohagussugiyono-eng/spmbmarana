<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_kelompoks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->unsignedInteger('urutan_kelompok');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_kelompoks');
    }
};
