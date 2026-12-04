<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE jadwal_konser ALTER COLUMN lokasi TYPE VARCHAR(150)");
        DB::statement("ALTER TABLE jadwal_konser ADD COLUMN IF NOT EXISTS alamat TEXT NOT NULL DEFAULT ''");

        DB::statement("ALTER TABLE konser ADD COLUMN IF NOT EXISTS genre VARCHAR(60)");
        DB::statement("ALTER TABLE konser ADD COLUMN IF NOT EXISTS lineup TEXT");
        DB::statement("ALTER TABLE konser ADD COLUMN IF NOT EXISTS batas_usia VARCHAR(30) NOT NULL DEFAULT 'Semua Umur'");
        DB::statement("ALTER TABLE konser ADD COLUMN IF NOT EXISTS syarat_ketentuan TEXT");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE konser DROP COLUMN IF EXISTS syarat_ketentuan");
        DB::statement("ALTER TABLE konser DROP COLUMN IF EXISTS batas_usia");
        DB::statement("ALTER TABLE konser DROP COLUMN IF EXISTS lineup");
        DB::statement("ALTER TABLE konser DROP COLUMN IF EXISTS genre");

        DB::statement("ALTER TABLE jadwal_konser DROP COLUMN IF EXISTS alamat");
        DB::statement("ALTER TABLE jadwal_konser ALTER COLUMN lokasi TYPE TEXT");
    }
};
