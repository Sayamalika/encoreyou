<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE pesanan ADD COLUMN batas_pembayaran TIMESTAMP NULL');
        DB::statement("UPDATE pesanan SET batas_pembayaran = tgl_pesanan + INTERVAL '15 minutes'");
        DB::statement('ALTER TABLE pesanan ALTER COLUMN batas_pembayaran SET NOT NULL');
        DB::statement("ALTER TABLE pesanan ALTER COLUMN batas_pembayaran SET DEFAULT (CURRENT_TIMESTAMP + INTERVAL '15 minutes')");
        DB::statement('CREATE INDEX idx_pesanan_status_expiry ON pesanan(status, batas_pembayaran)');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS idx_pesanan_status_expiry');
        DB::statement('ALTER TABLE pesanan DROP COLUMN batas_pembayaran');
    }
};
