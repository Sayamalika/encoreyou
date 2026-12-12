<div align="center">

EncoreYou

Temukan konser. Ciptakan cerita.

Platform pemesanan tiket konser dan pertunjukan langsung di Indonesia.





</div>

Tentang EncoreYou

EncoreYou adalah aplikasi web pemesanan tiket konser yang diselenggarakan di Indonesia. Melalui EncoreYou, pelanggan (customer) dapat menemukan berbagai konser, melihat informasi konser, memilih kategori tiket yang diinginkan, dan melakukan pemesanan tiket secara online.

Setelah melakukan pemesanan, pelanggan dapat menggunakan e-tiket untuk melakukan penukaran tiket di gerbang konser dengan bantuan petugas gate yang bertugas di area acara.

Selain itu, EncoreYou menyediakan fasilitas bagi penyelenggara (organizer) untuk mengajukan konser beserta kategori tiket kepada admin. Setelah pengajuan disetujui oleh admin, organizer dapat mengelola konser yang telah disetujui dan memperoleh laporan penjualan tiket.

Dengan demikian, EncoreYou menjadi platform yang menghubungkan pelanggan, penyelenggara konser, admin, dan petugas gate dalam satu sistem pemesanan tiket konser.

Tujuan Proyek

Proyek EncoreYou dibuat untuk memenuhi kegiatan Ujian Akhir Semester (UAS) mata kuliah Pemrograman Perangkat Lunak Web (Framework) Praktikum.

Aplikasi ini dikembangkan menggunakan Laravel 13 sebagai framework backend dan PostgreSQL 17 sebagai sistem manajemen basis data.

Fitur

Pelanggan (Customer): menjelajahi konser, melihat informasi dan jadwal konser, memilih kategori tiket, melakukan pemesanan, melihat riwayat pesanan, serta mengakses e-tiket.

Penyelenggara (Organizer): mengajukan konser dan kategori tiket kepada admin, mengelola konser yang telah disetujui, serta melihat laporan penjualan tiket.

Admin: mengelola pengguna, memverifikasi pengajuan konser dan kategori tiket, serta mengelola data dan operasional aplikasi.

Petugas Gate: melakukan validasi dan check-in pelanggan melalui e-tiket menggunakan QR Code di area konser.

Teknologi

PHP 8.3+

Laravel 13

PostgreSQL 17

Blade

Tailwind CSS 4

Vite

Persyaratan

Pastikan perangkat Anda memiliki:

PHP 8.3 atau lebih baru beserta ekstensi PHP yang dibutuhkan Laravel.

Composer.

Node.js dan npm.

PostgreSQL 17.

Instalasi dan Menjalankan Aplikasi

Clone repositori dan masuk ke direktorinya:

git clone https://github.com/Sayamalika/encoreyou.git
cd encoreyou

Salin .env.example menjadi .env, lalu sesuaikan konfigurasi database PostgreSQL, terutama DB_DATABASE, DB_USERNAME, dan DB_PASSWORD. Buat database tersebut terlebih dahulu.

Di PowerShell:

Copy-Item .env.example .env

Jalankan skrip setup proyek:

composer run setup

Skrip ini memasang dependency, membuat application key, menjalankan migrasi, memasang dependency frontend, dan membangun aset.

(Opsional) Isi data awal seperti role, metode pembayaran, genre, dan kota:

php artisan db:seed

Jalankan aplikasi dalam mode pengembangan:

composer run dev

Pengujian

Jalankan test suite dengan perintah:

php artisan test

Struktur Proyek

app/
  Http/Controllers/   Controller admin, customer, organizer, dan petugas gate
  Models/             Model data aplikasi

database/
  migrations/         Skema database
  seeders/            Data awal aplikasi

resources/
  css/ js/ views/     Aset frontend dan template Blade

routes/
  web.php             Route aplikasi

tests/
  Feature/ Unit/      Pengujian aplikasi

Identitas Kelompok

Mata Kuliah: Pemrograman Perangkat Lunak Web (Framework) Praktikum

Proyek: EncoreYou – Aplikasi Pemesanan Tiket Konser

Anggota Kelompok:

Aurel Sasono Jati (434251053)

Fitra Ramadhan Rachmansyah (434251059)

Christiano Thedo Gwantoro (434251038)

Repository GitHub:

https://github.com/Sayamalika/encoreyou

Table of Contribution

## Laporan

https://docs.google.com/document/d/1ZPrx3KWwp53qRpWof6n5ANJpuZMLgDT_rEfv60lSf-8/edit?usp=sharing
.
