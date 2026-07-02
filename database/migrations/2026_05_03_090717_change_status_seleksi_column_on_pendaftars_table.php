<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pendaftars MODIFY status_seleksi VARCHAR(50) DEFAULT 'Belum Seleksi'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pendaftars MODIFY status_seleksi ENUM('Belum Seleksi', 'Lulus', 'Tidak Lulus') DEFAULT 'Belum Seleksi'");
    }
};
