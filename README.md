# POS PawCafe

Sistem Point of Sale dan manajemen operasional kafe kucing berbasis PHP native dan MySQL/MariaDB. Aplikasi menggabungkan transaksi kasir, inventori, member, booking ruangan, serta pengelolaan dan jadwal layanan kucing dalam satu sistem dengan akses berbasis role.

![Halaman login POS PawCafe](assets/img/login.png)

## Fitur utama

- Dashboard operasional berdasarkan role pengguna.
- Transaksi penjualan, diskon produk/member, PPN, dan cetak struk.
- Pembayaran tunai, QR, e-wallet, dan debit.
- Manajemen produk, kategori, stok, pembelian, dan vendor.
- Manajemen member dan riwayat transaksi.
- Booking ruangan dengan durasi, check-in/check-out, dan perhitungan biaya.
- Data kucing serta jadwal grooming, check-up, dan vaksin.
- Laporan penjualan, pembelian, dan layanan berdasarkan periode.
- Pengaturan profil toko, warna antarmuka, PPN, dan footer struk.
- Hak akses untuk Admin, Kasir, Gudang, dan Groomer.

## Teknologi

- PHP 7.4+ (disarankan PHP 8.1+)
- MySQL 5.7+ atau MariaDB
- PDO MySQL
- HTML, CSS, dan JavaScript tanpa framework
- Apache atau Nginx

Tidak ada dependency Composer atau npm yang perlu diinstal.

## Instalasi lokal

### 1. Salin proyek

Clone repository ke document root web server. Contoh untuk Laragon:

```bash
cd C:\laragon\www
git clone https://github.com/wayzdev10-dot/POS-Pawcafe.git pos_pawcats
```

Nama folder `pos_pawcats` sesuai dengan nilai `BASE_URL` bawaan. Jika memakai nama folder atau virtual host lain, sesuaikan `BASE_URL` di `config/config.php`.

### 2. Buat database

Buat database dan data awal dengan mengimpor:

```text
database/schema_pawcats_final.sql
```

File tersebut membuat database `pos_pawcats`, tabel, akun awal, serta data master contoh. Import dapat dilakukan melalui phpMyAdmin, HeidiSQL, atau CLI:

```bash
mysql -u root -p < database/schema_pawcats_final.sql
```

> `database/pos_pawcats.sql` adalah dump data pengembangan. Gunakan hanya jika membutuhkan snapshot data contoh yang lebih lengkap. File `schema.sql` dan `pos_minimart.sql` merupakan skema proyek lama dan bukan sumber instalasi utama PawCafe.

### 3. Atur koneksi database

Sesuaikan properti koneksi di `config/database.php`:

```php
private $host = 'localhost';
private $db_name = 'pos_pawcats';
private $username = 'root';
private $password = '';
```

Untuk penggunaan di luar lingkungan lokal, jangan commit kredensial database produksi ke repository.

### 4. Atur URL aplikasi

Sesuaikan `BASE_URL` di `config/config.php`, terutama agar QR pada struk mengarah ke URL yang benar:

```php
define('BASE_URL', 'http://localhost/pos_pawcats/');
```

Pastikan ekstensi PDO MySQL aktif dan folder `assets/uploads/produk/` dapat ditulis oleh web server.

### 5. Jalankan aplikasi

Aktifkan Apache dan MySQL, lalu buka:

```text
http://localhost/pos_pawcats/
```

## Akun awal

| Role | Username | Password | Akses utama |
| --- | --- | --- | --- |
| Admin | `admin` | `password` | Seluruh modul dan pengaturan |
| Kasir | `kasir1` | `password` | Penjualan, pembelian, booking, dan laporan terkait |
| Gudang | `gudang1` | `password` | Produk, kategori, stok, vendor, dan pembelian |
| Groomer | `luna_gr` | `password` | Data kucing, jadwal, booking, dan laporan layanan |

> Akun di atas hanya untuk instalasi lokal/demo. Ganti seluruh password default sebelum aplikasi digunakan bersama data nyata atau dapat diakses dari jaringan publik.

## Struktur proyek

```text
POS-Pawcafe/
|-- assets/
|   |-- css/                 # Stylesheet aplikasi
|   |-- img/                 # Ikon dan aset antarmuka
|   `-- uploads/produk/      # Gambar produk yang diunggah
|-- config/
|   |-- config.php           # URL, session, autoload, dan helper
|   `-- database.php         # Koneksi PDO MySQL
|-- database/
|   `-- schema_pawcats_final.sql
|-- models/                  # Model dan query database
|-- dashboard.php
|-- penjualan.php
|-- pembelian.php
|-- booking_ruangan.php
|-- jadwal_kucing.php
`-- index.php
```

## Catatan pengembangan

- Jalankan pemeriksaan sintaks sebelum commit:

  ```powershell
  Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
  ```

- Aplikasi memakai Google Fonts pada landing page dan layanan `api.qrserver.com` untuk QR struk, sehingga kedua fitur tersebut memerlukan koneksi internet.
- Gambar QRIS statis berada di `assets/img/qris.png`; ganti dengan QRIS milik toko sebelum penggunaan operasional.
- Jangan memasukkan dump database produksi, kredensial, log, atau file sementara ke repository.

## Status proyek

Proyek ini masih dalam tahap pengembangan. Sebelum deployment publik, lakukan pengujian alur transaksi dan hardening keamanan untuk konfigurasi produksi.

## Repository

Issue dan kontribusi dapat diajukan melalui [GitHub repository POS PawCafe](https://github.com/wayzdev10-dot/POS-Pawcafe).
