<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan dulu enum baru yang masih mengandung "diterima"
        DB::statement("
            ALTER TABLE waste_reports
            MODIFY COLUMN status
            ENUM('diterima','menunggu','diproses','selesai','ditolak')
            NOT NULL DEFAULT 'diterima'
        ");

        // Ubah data lama
        DB::statement("
            UPDATE waste_reports
            SET status = 'menunggu'
            WHERE status = 'diterima'
        ");

        // Baru hapus enum diterima
        DB::statement("
            ALTER TABLE waste_reports
            MODIFY COLUMN status
            ENUM('menunggu','diproses','selesai','ditolak')
            NOT NULL DEFAULT 'menunggu'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE waste_reports
            MODIFY COLUMN status
            ENUM('diterima','menunggu','diproses','selesai','ditolak')
            NOT NULL DEFAULT 'diterima'
        ");

        DB::statement("
            UPDATE waste_reports
            SET status = 'diterima'
            WHERE status = 'menunggu'
        ");

        DB::statement("
            ALTER TABLE waste_reports
            MODIFY COLUMN status
            ENUM('diterima','diproses','selesai')
            NOT NULL DEFAULT 'diterima'
        ");
    }
};