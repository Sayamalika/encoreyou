<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE jadwal_konser DROP COLUMN IF EXISTS nama_venue");
        DB::statement("ALTER TABLE jadwal_konser DROP COLUMN IF EXISTS alamat_venue");
        DB::statement("ALTER TABLE jadwal_konser ADD COLUMN IF NOT EXISTS lokasi TEXT NOT NULL DEFAULT ''");
        DB::statement("ALTER TABLE jadwal_konser ADD COLUMN IF NOT EXISTS kota VARCHAR(60) NOT NULL DEFAULT ''");
        DB::statement("ALTER TABLE konser ADD COLUMN IF NOT EXISTS nominal_sponsor NUMERIC(12,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE konser DROP CONSTRAINT IF EXISTS ck_konser_sponsor");
        DB::statement("ALTER TABLE konser ADD CONSTRAINT ck_konser_sponsor CHECK (nominal_sponsor >= 0)");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE konser DROP CONSTRAINT IF EXISTS ck_konser_sponsor");
        DB::statement("ALTER TABLE konser DROP COLUMN IF EXISTS nominal_sponsor");
        DB::statement("ALTER TABLE jadwal_konser DROP COLUMN IF EXISTS kota");
        DB::statement("ALTER TABLE jadwal_konser DROP COLUMN IF EXISTS lokasi");
    }
};
