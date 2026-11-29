<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("CREATE INDEX idx_jadwal_konser_tgl ON jadwal_konser(id_konser,tanggal);");
        DB::statement("CREATE INDEX idx_jk_status ON jadwal_kursi(id_jadwal,status);");
        DB::statement("CREATE INDEX idx_pesanan_user ON pesanan(id_user,status);");
        DB::statement("CREATE INDEX idx_tiket_pemilik ON tiket(id_pemilik,status);");
        DB::statement("CREATE INDEX idx_waiting_kategori ON waiting_list(id_kategori,status,tgl_daftar);");
        DB::statement("CREATE INDEX idx_refund_status ON refund(status,tgl_pengajuan);");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS idx_refund_status');
        DB::statement('DROP INDEX IF EXISTS idx_waiting_kategori');
        DB::statement('DROP INDEX IF EXISTS idx_tiket_pemilik');
        DB::statement('DROP INDEX IF EXISTS idx_pesanan_user');
        DB::statement('DROP INDEX IF EXISTS idx_jk_status');
        DB::statement('DROP INDEX IF EXISTS idx_jadwal_konser_tgl');
    }
};
