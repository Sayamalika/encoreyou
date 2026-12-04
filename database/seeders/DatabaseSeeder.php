<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('role')->insertOrIgnore([
            ['nama_role' => 'admin', 'deskripsi' => 'Mengelola platform: verifikasi organizer dan konser, pengguna, master data, serta refund'],
            ['nama_role' => 'organizer', 'deskripsi' => 'Mengajukan konser, mengatur jadwal, kategori tiket, paket, dan penugasan gate'],
            ['nama_role' => 'petugas_gate', 'deskripsi' => 'Memindai QR e-ticket untuk check-in'],
            ['nama_role' => 'customer', 'deskripsi' => 'Memesan, membayar, mengelola tiket, dan mengajukan refund'],
        ]);

        foreach ([
            ['nama_metode' => 'Transfer Bank', 'jenis' => 'transfer', 'status' => 'aktif'],
            ['nama_metode' => 'E-Wallet', 'jenis' => 'e_wallet', 'status' => 'aktif'],
            ['nama_metode' => 'Virtual Account', 'jenis' => 'va', 'status' => 'aktif'],
        ] as $metode) {
            $exists = DB::table('metode_pembayaran')->where('nama_metode', $metode['nama_metode'])->exists();
            if (! $exists) {
                DB::table('metode_pembayaran')->insert($metode);
            }
        }

        foreach (['Pop', 'Rock', 'Indie', 'Jazz', 'K-Pop', 'EDM', 'Dangdut', 'Orkestra', 'Festival'] as $genre) {
            DB::table('genre')->insertOrIgnore(['nama_genre' => $genre, 'status' => 'aktif']);
        }

        foreach ([
            ['Jakarta', 'DKI Jakarta'],
            ['Bandung', 'Jawa Barat'],
            ['Surabaya', 'Jawa Timur'],
            ['Yogyakarta', 'DI Yogyakarta'],
            ['Denpasar', 'Bali'],
            ['Malang', 'Jawa Timur'],
        ] as [$kota, $provinsi]) {
            DB::table('kota')->insertOrIgnore(['nama_kota' => $kota, 'provinsi' => $provinsi, 'status' => 'aktif']);
        }
    }
}
