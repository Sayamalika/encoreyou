<div align="center">

# encoreyou

### Temukan konser. Ciptakan cerita.

Platform pemesanan tiket konser dan pertunjukan langsung.

[![Stars](https://img.shields.io/github/stars/Sayamalika/encoreyou?style=for-the-badge&color=7C3AED)](https://github.com/Sayamalika/encoreyou/stargazers)
[![Forks](https://img.shields.io/github/forks/Sayamalika/encoreyou?style=for-the-badge&color=3B82F6)](https://github.com/Sayamalika/encoreyou/forks)
[![Issues](https://img.shields.io/github/issues/Sayamalika/encoreyou?style=for-the-badge&color=F59E0B)](https://github.com/Sayamalika/encoreyou/issues)

</div>

---

## Tentang EncoreYou

EncoreYou adalah aplikasi web untuk menemukan konser mendatang dan mengelola proses pemesanan tiket dalam satu tempat. Pengunjung dapat menjelajahi konser, melihat jadwal dan pilihan tiket, lalu melakukan pemesanan. Aplikasi ini juga menyediakan fitur pengelolaan konser, transaksi, tiket, dan check-in sesuai peran pengguna.

## Fitur

- **Pelanggan:** mencari dan menjelajahi konser, memilih kategori tiket atau paket, mengelola keranjang, checkout, melihat pesanan dan e-tiket, serta mengajukan refund.
- **Penyelenggara:** mengelola konser, jadwal, kategori tiket dan paket, menugaskan petugas gate, serta melihat profil dan laporan.
- **Admin:** memverifikasi penyelenggara dan konser, mengelola pengguna dan data master, serta memproses transaksi dan refund.
- **Petugas gate:** memindai QR e-tiket untuk check-in.

## Teknologi

- PHP 8.3+
- Laravel 13
- PostgreSQL
- Blade dan Tailwind CSS 4
- Vite

## Persyaratan

Pastikan perangkat Anda memiliki:

- PHP 8.3 atau lebih baru beserta ekstensi PHP yang dibutuhkan Laravel
- Composer
- Node.js dan npm
- PostgreSQL

## Instalasi dan Menjalankan Aplikasi

1. Clone repositori dan masuk ke direktorinya:

   ```bash
   git clone https://github.com/Sayamalika/encoreyou.git
   cd encoreyou
   ```

2. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database PostgreSQL, terutama `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Buat database tersebut terlebih dahulu.

   Di PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Jalankan skrip setup proyek. Skrip ini memasang dependency, membuat application key, menjalankan migrasi, memasang dependency frontend, dan membangun aset:

   ```bash
   composer run setup
   ```

4. (Opsional) Isi data awal seperti role, metode pembayaran, genre, dan kota:

   ```bash
   php artisan db:seed
   ```

5. Jalankan aplikasi dalam mode pengembangan:

   ```bash
   composer run dev
   ```

## Pengujian

Jalankan test suite dengan:

```bash
php artisan test
```

## Struktur Proyek

```text
app/
  Http/Controllers/   Controller admin, pelanggan, penyelenggara, dan petugas gate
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
```

## Tim

Proyek ini dibuat sebagai tugas UAS Pemrograman Perangkat Lunak Web (Praktikum).

1. Aurel Sasono Jati (434251053)
2. Fitra Ramadhan Rachmansyah (434251059)
3. chritiano Thedo Gwantoro (434251038)

## Kontribusi

Kontribusi dipersilakan. Silakan buat issue untuk melaporkan masalah atau ajukan pull request untuk perubahan.

## Laporan

https://docs.google.com/document/d/1ZPrx3KWwp53qRpWof6n5ANJpuZMLgDT_rEfv60lSf-8/edit?usp=sharing

## Lisensi

Metadata `composer.json` menyatakan lisensi MIT. File lisensi terpisah belum tersedia di repositori ini.
