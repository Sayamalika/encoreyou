# EncoreYou

EncoreYou adalah aplikasi web marketplace pemesanan tiket konser di Indonesia berbasis Laravel dan PostgreSQL. Pengguna dapat menjelajahi konser, memilih kategori tiket atau paket, melakukan pemesanan, serta mengakses e-tiket untuk digunakan saat memasuki lokasi konser.

Platform ini mendukung banyak organizer. Organizer dapat mengajukan dan mengelola konser, jadwal, kategori tiket, serta paket tiket. Admin bertugas memverifikasi organizer dan konser serta mengelola transaksi, sedangkan petugas gate melakukan pemindaian QR Code untuk proses check-in pengunjung.

Project UAS mata kuliah Pengembangan Perangkat Lunak Web (Framework).

## Daftar Isi

1. [Teknologi](#teknologi)
2. [Anggota Kelompok](#anggota-kelompok)
3. [Hak Akses (RBAC)](#hak-akses-rbac)
4. [Data Master, Transaksi, dan Laporan](#data-master-transaksi-dan-laporan)
5. [Alur Singkat dan Aturan Bisnis](#alur-singkat-dan-aturan-bisnis)
6. [ERD](#erd)
7. [Cara Instalasi dan Menjalankan](#cara-instalasi-dan-menjalankan)
8. [Seeder](#seeder)
9. [Pengujian Otomatis](#pengujian-otomatis)
10. [Struktur Folder Utama](#struktur-folder-utama)

## Teknologi

- PHP 8.3+
- Laravel 13
- Blade
- Tailwind CSS 4
- PostgreSQL 17
- Vite
- PHPUnit

## Anggota Kelompok

| **No.** | **Nama Lengkap** | **NIM** | **Jobdesk** | **Master** | **Transaksi** | **Tanggung Jawab** |
|---|---|---|---|---|---|---|
| 1 | Fitra Ramadhan Rachmansyah | 434251059 | Berfokus pada tab admin dan tab event organizer | M1 (konser), M2 (tiket), M4 (user) | T1 (pengajuan event), T2 (penyetujuan event) | Membuat alur untuk pengguna admin dan organizer |
| 2 | Aurel Sasono Jati | 434251053 | Perancangan desain serta fokus pada role guest | M2 (tiket_tier), M4 (user) | T3 (membuat pesanan), T4 (pembatalan pesanan) | Membuat layout aplikasi, alur pembayaran, inisiasi proyek, dan alur untuk pengguna guest |
| 3 | Christiano Thedo Gwantoro | 434251038 | Berfokus pada tab user dan staff gate | M2 (tiket_tier), M3 (issued_ticket) | T5 (pembayaran), T6 (check tiket) | Membuat alur untuk pengguna staff gate |

## Hak Akses (RBAC)

EncoreYou menerapkan Role-Based Access Control (RBAC) untuk membatasi akses pengguna berdasarkan perannya. Role pengguna disimpan dalam basis data dan digunakan untuk menentukan fitur serta halaman yang dapat diakses.

| **Peran** | **Keterangan** |
|---|---|
| Guest | Pengunjung yang belum login. Dapat melihat halaman publik dan katalog konser, serta melakukan login atau registrasi. |
| Customer | Melihat konser, memilih kategori tiket atau paket, melakukan pemesanan dan pembayaran, mengakses e-tiket, mengajukan refund, serta melakukan transfer tiket jika fitur tersedia. |
| Organizer | Mengelola profil organizer, mengajukan dan mengelola konser, jadwal, kategori tiket, paket, serta petugas gate. Dapat melihat laporan terkait konser yang dikelola. |
| Admin | Mengelola pengguna dan data master, memverifikasi organizer dan pengajuan konser, serta mengelola transaksi dan refund. |
| Petugas Gate | Melakukan pemindaian QR Code e-tiket dan mencatat check-in pengunjung sesuai penugasan konser. |

### Matriks Hak Akses

| **Fitur** | **Guest** | **Customer** | **Organizer** | **Admin** | **Petugas Gate** |
|---|---|---|---|---|---|
| Melihat katalog konser | R | R | R | R | - |
| Mengelola pesanan | - | C R | - | R U | - |
| Pembayaran | - | C R | - | R U | - |
| Mengakses e-tiket | - | R | - | R | - |
| Refund | - | C R | - | R U | - |
| Transfer tiket | - | C R | - | - | - |
| Check-in tiket | - | - | - | R | C R |
| Mengelola konser dan jadwal | - | - | C R U D | R U | - |
| Mengelola kategori tiket dan paket | - | R | C R U D | R | - |
| Mengelola petugas gate | - | - | C R U D | R | - |
| Verifikasi organizer dan konser | - | - | - | C R U | - |
| Mengelola pengguna dan data master | - | - | - | C R U D | - |
| Melihat laporan konser | - | - | R | R | - |

Keterangan: `C` = Create, `R` = Read, `U` = Update, `D` = Delete, `-` = tidak memiliki akses.

## Data Master, Transaksi, dan Laporan

- **Data master:** Role, pengguna, organizer, venue, genre, kota, dan metode pembayaran.
- **Data konser:** Konser, jadwal konser, kategori tiket, paket, detail paket, dan penugasan gate.
- **Transaksi:** Pesanan, pembayaran, tiket, transfer tiket, check-in, refund, dan detail refund.
- **Laporan:** Informasi transaksi dan laporan konser yang dikelola organizer maupun admin.

## Alur Singkat dan Aturan Bisnis

1. Pengunjung membuka halaman utama dan melihat katalog konser tanpa harus login.
2. Customer melakukan registrasi atau login ketika ingin melanjutkan proses pemesanan tiket.
3. Customer memilih konser, jadwal, kategori tiket atau paket, kemudian melanjutkan ke proses checkout.
4. Sistem mencatat pesanan dan customer melakukan pembayaran melalui metode pembayaran yang tersedia.
5. Admin memverifikasi pengajuan konser dan transaksi sesuai proses yang berlaku.
6. Setelah pembayaran berhasil, sistem menyediakan e-tiket yang dapat diakses oleh customer.
7. Saat hari konser, petugas gate memindai QR Code pada e-tiket untuk mencatat check-in pengunjung.
8. Customer dapat mengajukan refund atau melakukan transfer tiket sesuai ketentuan sistem.

**Aturan penting:**

- **Akses Guest:** Pengunjung dapat melihat halaman publik dan katalog konser tanpa login. Login atau registrasi diperlukan ketika pengguna akan melakukan pemesanan.
- **Organizer:** Organizer hanya dapat mengelola konser dan data yang menjadi tanggung jawabnya.
- **Verifikasi konser:** Konser yang diajukan organizer perlu melalui proses verifikasi admin sebelum dapat dipublikasikan.
- **Pemesanan tiket:** Pemesanan dilakukan berdasarkan kategori tiket atau paket yang tersedia pada konser.
- **E-tiket:** E-tiket digunakan sebagai bukti pemesanan dan memiliki QR Code untuk proses check-in.
- **Check-in:** Petugas gate melakukan pemindaian QR Code untuk mencatat tiket yang telah digunakan.
- **Transfer tiket:** Transfer tiket melibatkan pengguna asal dan pengguna tujuan serta dicatat dalam riwayat transfer.
- **Refund:** Pengajuan dan pemrosesan refund dicatat sebagai transaksi tersendiri agar riwayat pesanan tetap tersimpan.

## ERD

ERD menggambarkan hubungan antarentitas dalam basis data EncoreYou, termasuk pengguna, organizer, konser, jadwal, kategori tiket, paket, pesanan, pembayaran, tiket, check-in, transfer tiket, dan refund.

[ERD](docs/encoreyou_erd.mmd)

## Cara Instalasi dan Menjalankan

**Prasyarat:**

- PHP 8.3 atau lebih baru
- Composer
- PostgreSQL 17
- Node.js dan NPM

### 1. Clone repository

```bash
git clone https://github.com/Sayamalika/encoreyou
cd encoreyou
```

### 2. Install dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi environment


Buat database kosong di PostgreSQL, kemudian sesuaikan konfigurasi pada file `.env`:

```env
APP_ENV=local
APP_KEY=

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=encoreyou
DB_USERNAME=postgres
DB_PASSWORD=password_postgres
```

Sesuaikan nama database, username, dan password dengan konfigurasi PostgreSQL masing-masing.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

Perintah tersebut digunakan untuk membuat tabel dan mengisi data awal yang disediakan oleh seeder.

### 6. Jalankan aplikasi

```bash
composer run dev
```

Buka alamat aplikasi yang ditampilkan pada terminal di browser.

## Seeder

Seeder digunakan untuk mengisi data awal yang diperlukan aplikasi, seperti data role dan metode pembayaran.

Untuk menjalankan seluruh seeder:

```bash
php artisan db:seed
```

Untuk mengulang migrasi sekaligus mengisi ulang data seeder:

```bash
php artisan migrate:fresh --seed
```

## Pengujian Otomatis

Pengujian otomatis dilakukan menggunakan PHPUnit melalui fitur testing Laravel.

Jalankan seluruh pengujian dengan perintah:

```bash
php artisan test
```

Pengujian digunakan untuk memeriksa fungsionalitas aplikasi, termasuk proses autentikasi, pembatasan hak akses, pengelolaan data, dan transaksi.

## Struktur Folder Utama

```text
EncoreYou/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── composer.json
└── package.json
```

