-- =====================================================================
-- POS PAW CATS CAFÉ SCHEMA & INITIAL DATA (VERSI 3.0)
-- Dibuat: 2025-12-01
-- Tujuan: Instalasi Database Awal untuk Coffee Shop & Cat Lounge
-- =====================================================================

-- 1. DATABASE INITIATION
CREATE DATABASE IF NOT EXISTS pos_pawcats;
USE pos_pawcats;

-- ==============================
-- 2. MANAJEMEN PENGGUNA & DASAR
-- ==============================

-- Tabel Users (Admin, Kasir, Gudang/Groomer)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'kasir', 'gudang', 'groomer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Kategori Produk (Minuman, Makanan, Snack Kucing, Layanan, Merchandise)
CREATE TABLE kategori_produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    jenis ENUM('cafe', 'produk_kucing', 'layanan') NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Produk (Menu Café, Snack Kucing, Merchandise)
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) UNIQUE NOT NULL,
    nama_produk VARCHAR(200) NOT NULL,
    kategori_id INT,
    satuan VARCHAR(20) NOT NULL, -- Contoh: 'cup', 'porsi', 'bungkus', 'jam'
    is_layanan BOOLEAN DEFAULT FALSE, -- Untuk membedakan produk fisik (kopi) dan layanan (booking)
    harga_beli DECIMAL(10,2) NOT NULL,
    harga_jual DECIMAL(10,2) NOT NULL,
    diskon_persen DECIMAL(5,2) DEFAULT 0.00,
    stok INT DEFAULT 0, -- Digunakan untuk produk fisik & snack
    stok_minimum INT DEFAULT 0,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_produk(id) ON DELETE SET NULL
);

-- ==============================
-- 3. MANAJEMEN KUCING & MEMBER
-- ==============================

-- Tabel Kucing
CREATE TABLE kucing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    ras VARCHAR(100),
    umur INT, -- Dalam bulan atau tahun
    kesehatan_status TEXT, -- Catatan kesehatan terakhir
    status ENUM('istirahat', 'bermain', 'sakit', 'tersedia') NOT NULL DEFAULT 'tersedia',
    tanggal_adopsi DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Jadwal Layanan Kucing (Grooming & Check-up)
CREATE TABLE jadwal_kucing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kucing_id INT,
    jenis_layanan ENUM('grooming', 'check_up', 'vaksin') NOT NULL,
    tanggal_waktu DATETIME NOT NULL,
    keterangan TEXT,
    status ENUM('scheduled', 'completed', 'canceled') DEFAULT 'scheduled',
    FOREIGN KEY (kucing_id) REFERENCES kucing(id) ON DELETE CASCADE
);

-- Tabel Loyalty Member
CREATE TABLE member (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_member VARCHAR(20) UNIQUE,
    nama_member VARCHAR(200) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    riwayat_kunjungan INT DEFAULT 0,
    diskon_default DECIMAL(5,2) DEFAULT 0.00, -- Diskon per member
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- 4. MANAJEMEN PEMBELIAN (SUPPLIER)
-- ==============================

-- Tabel Vendor (Supplier)
CREATE TABLE vendor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_vendor VARCHAR(200) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pembelian (Bahan Baku & Produk Kucing)
CREATE TABLE pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_faktur VARCHAR(50) UNIQUE NOT NULL,
    vendor_id INT,
    user_id INT,
    total_harga DECIMAL(12,2) NOT NULL,
    tanggal_pembelian DATE NOT NULL,
    status ENUM('pending','completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendor(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Detail Pembelian
CREATE TABLE detail_pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pembelian_id INT,
    produk_id INT, -- Referensi ke tabel produk (bahan baku/snack)
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (pembelian_id) REFERENCES pembelian(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);


-- ==============================
-- 5. TRANSAKSI & BOOKING LAYANAN
-- ==============================

-- Tabel Master Ruangan
CREATE TABLE ruangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruangan VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL,
    status ENUM('tersedia', 'digunakan', 'maintenance') NOT NULL DEFAULT 'tersedia',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Booking Ruang Bermain
CREATE TABLE booking_ruangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ruangan_id INT NOT NULL,
    member_id INT, -- Bisa NULL jika bukan member
    user_id INT, -- Kasir yang melayani
    waktu_mulai DATETIME NOT NULL,
    waktu_selesai DATETIME,
    durasi_menit INT,
    harga_per_jam DECIMAL(10,2) NOT NULL,
    status ENUM('active', 'completed', 'canceled') NOT NULL DEFAULT 'active',
    total_biaya DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ruangan_id) REFERENCES ruangan(id) ON DELETE RESTRICT,
    FOREIGN KEY (member_id) REFERENCES member(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Penjualan (Produk & Layanan)
CREATE TABLE penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    member_id INT, -- Customer diubah menjadi member (bisa NULL)
    booking_id INT, -- Kunci ke Booking Ruangan (bisa NULL)
    diskon_transaksi DECIMAL(12,2) DEFAULT 0.00, -- Diskon total
    ppn DECIMAL(12,2) DEFAULT 0.00,
    total_harga DECIMAL(12,2) NOT NULL,
    total_bayar DECIMAL(12,2) NOT NULL,
    kembalian DECIMAL(12,2) NOT NULL,
    metode_bayar ENUM('tunai', 'qr', 'e_wallet', 'debit') NOT NULL,
    note TEXT,
    tanggal_penjualan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (member_id) REFERENCES member(id) ON DELETE SET NULL,
    FOREIGN KEY (booking_id) REFERENCES booking_ruangan(id) ON DELETE SET NULL
);

-- Tabel Detail Penjualan
CREATE TABLE detail_penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penjualan_id INT,
    produk_id INT,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    diskon_persen DECIMAL(5,2) DEFAULT 0.00, -- Diskon per item
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (penjualan_id) REFERENCES penjualan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Tabel Pengaturan (Dashboard, PPN, Warna)
CREATE TABLE pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kunci VARCHAR(100) UNIQUE NOT NULL,
    nilai TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


-- =====================================================================
-- 6. INITIAL DUMMY DATA INSERTS
-- =====================================================================

-- Dummy Data untuk USERS
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pimpinan Kafe', 'admin@pawcats.com', 'admin'),    /*Admin: username: admin, password: password*/
('kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir Depan', 'kasir@pawcats.com', 'kasir'), /*Kasir: username: kasir1, password: password*/
('gudang1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Dapur & Stok', 'gudang@pawcats.com', 'gudang'), /*Gudang: username: gudang1, password: password*/
('luna_gr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Luna Groomer', 'luna@pawcats.com', 'groomer'); /*Groomer: username: luna_gr, password: password*/

-- Dummy Data untuk KATEGORI PRODUK
INSERT INTO kategori_produk (nama_kategori, jenis, deskripsi) VALUES
( 'Minuman Kopi',      'Cafe',          'Semua minuman berbahan dasar kopi.' ),    -- ID 1
( 'Minuman Non-Kopi',  'Cafe',          'Teh, Coklat, dan Minuman Dingin lainnya.' ), -- ID 2
( 'Makanan Ringan',    'Cafe',          'Camilan dan makanan siap saji.' ),       -- ID 3
( 'Snack Kucing',      'Produk_Kucing', 'Makanan ringan dan treats untuk kucing.' ),  -- ID 4
( 'Aksesoris Kucing',  'Produk_Kucing', 'Kalung, Mainan, dan Peralatan grooming.' ),-- ID 5
( 'Layanan Bermain',   'Layanan',       'Akses ke ruang bermain kucing.' ),       -- ID 6
( 'Paket Khusus',      'Layanan',       'Paket gabungan minuman dan waktu bermain.' ),-- ID 7
( 'Perawatan Kucing',  'Layanan',       'Jasa Grooming dan check-up.' );          -- ID 8

-- Dummy Data untuk VENDOR
INSERT INTO vendor (nama_vendor, alamat, telepon, email) VALUES
('PT. Biji Kopi Nusantara', 'Jl. Kopi Pahit No. 12', '021-9000123', 'order@kopinusantara.com'),
('CV. Pakan Sehat', 'Jl. Hewan Lucu No. 5', '021-9000456', 'pakan@sehat.com'),
('Toko Bahan Dapur', 'Jl. Pasar Segar No. 88', '021-9000789', 'dapur@supplier.com');

-- Dummy Data untuk MEMBER
INSERT INTO member (kode_member, nama_member, alamat, telepon, email, riwayat_kunjungan, diskon_default) VALUES
('M0001', 'Budi Santoso', 'Jl. Melati No. 1', '08123456789', 'budi@gmail.com', 5, 5.00),
('M0002', 'Citra Dewi', 'Jl. Anggrek No. 2', '08567890123', 'citra@yahoo.com', 1, 0.00);

-- Dummy Data untuk KUCING
INSERT INTO kucing (nama, ras, umur, kesehatan_status, status, tanggal_adopsi) VALUES
('Milo', 'Scottish Fold', 36, 'Sehat, Vaksinasi lengkap', 'bermain', '2023-01-15'),
('Oreo', 'Persia', 24, 'Perlu check-up gigi', 'tersedia', '2023-05-20'),
('Si Putih', 'Anggora', 12, 'Sehat, baru di-grooming', 'istirahat', '2024-02-10'),
('Garfield', 'British Short Hair', 60, 'Sedang pemulihan pasca sakit', 'sakit', '2022-11-01');

-- Dummy Data untuk RUANGAN
INSERT INTO ruangan (nama_ruangan, kapasitas, status, deskripsi, harga_per_jam) VALUES
('Ruangan Santai (Meong)', 5, 'tersedia', 'Ruangan standar untuk bermain dan bersantai dengan beberapa kucing. Harga per jam terjangkau.', 30000.00),
('Ruangan VIP (Paws)', 8, 'tersedia', 'Ruangan yang lebih besar dan eksklusif, dilengkapi tempat duduk premium dan lebih banyak kucing.', 45000.00),
('Ruangan Meeting (Whiskers)', 4, 'tersedia', 'Ruangan kecil dengan suasana tenang, ideal untuk pertemuan santai.', 35000.00);

-- Dummy Data untuk PRODUK
INSERT INTO produk (kode_produk, nama_produk, kategori_id, satuan, is_layanan, harga_beli, harga_jual, stok, stok_minimum) VALUES
-- Produk Café
('KP001', 'Cappuccino Hangat', 1, 'cup', FALSE, 10000.00, 25000.00, 50, 10),
('NK002', 'Es Coklat Paw', 2, 'cup', FALSE, 8000.00, 20000.00, 75, 15),
-- Snack Kucing
('SK001', 'Snack Tuna Delight', 4, 'bungkus', FALSE, 15000.00, 25000.00, 100, 20),
-- Layanan
('LB001', 'Akses Ruang 1 Jam', 6, 'jam', TRUE, 0.00, 45000.00, 999, 0),
('PK001', 'Paket Kopi + Kucing (1.5 Jam)', 7, 'paket', TRUE, 15000.00, 65000.00, 999, 0),
('PW001', 'Jasa Grooming Lengkap', 8, 'layanan', TRUE, 100000.00, 150000.00, 999, 0);

-- Dummy Data untuk PENGATURAN
INSERT INTO pengaturan (kunci, nilai) VALUES
('nama_toko', 'POS Paw Cats Café'),
('alamat_toko', 'Jl. Kucing Bahagia No. 45'),
('telepon_toko', '08119992025'),
('email_toko', 'info@pawcats.com'),
('ppn_persen', '11'),
('footer_struk', 'Terima kasih telah bermain bersama kami! Cintai kucing.'),
('harga_layanan_per_jam', '45000.00'),
('warna_primary', '#6c5ce7'),
('warna_secondary', '#a29bfe'),
('warna_sidebar', '#2d3436'),
('warna_sidebar_header', '#636e72'),
('warna_success', '#00b894'),
('warna_danger', '#d63031'),
('warna_warning', '#ffeaa7'),
('warna_info', '#0984e3');