-- =====================================================================
-- POS PAW CATS CAFÉ - SCHEMA FINAL (VERSI 1.0 SINKRON)
-- Dibuat: 2026-02-11
-- Tujuan: Instalasi Database Fresh untuk Program POS Paw Cats
-- Status: SUDAH SESUAI 100% DENGAN PROGRAM
-- Username	Password	Role
-- admin	password	Admin
-- kasir1	password	Kasir
-- gudang1	password	Gudang
-- luna_gr	password	Groomer
-- =====================================================================

-- 1. INISIASI DATABASE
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

-- Tabel Produk (Menu Café, Snack Kucing, Merchandise, Layanan)
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) UNIQUE NOT NULL,
    nama_produk VARCHAR(200) NOT NULL,
    kategori_id INT,
    satuan VARCHAR(20) NOT NULL,
    is_layanan BOOLEAN DEFAULT FALSE,
    harga_beli DECIMAL(10,2) NOT NULL,
    harga_jual DECIMAL(10,2) NOT NULL,
    diskon_persen DECIMAL(5,2) DEFAULT 0.00,
    stok INT DEFAULT 0,
    stok_minimum INT DEFAULT 0,
    deskripsi TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_produk(id) ON DELETE SET NULL
);

-- ==============================
-- 3. MANAJEMEN KUCING & MEMBER
-- ==============================

-- Tabel Kucing (Data Master Kucing di Café)
CREATE TABLE kucing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    ras VARCHAR(100),
    umur INT,
    kesehatan_status TEXT,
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

-- Tabel Loyalty Member (Customer)
CREATE TABLE member (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_member VARCHAR(20) UNIQUE,
    nama_member VARCHAR(200) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    riwayat_kunjungan INT DEFAULT 0,
    diskon_default DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- 4. MANAJEMEN PEMBELIAN (SUPPLIER)
-- ==============================

-- Tabel Vendor (Supplier/Pemasok)
CREATE TABLE vendor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_vendor VARCHAR(200) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pembelian (Dari Gudang/Supplier)
CREATE TABLE pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_faktur VARCHAR(50) UNIQUE NOT NULL,
    vendor_id INT,
    user_id INT,
    total_harga DECIMAL(12,2) NOT NULL,
    tanggal_pembelian DATE NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendor(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Detail Pembelian
CREATE TABLE detail_pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pembelian_id INT,
    produk_id INT,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (pembelian_id) REFERENCES pembelian(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- ==============================
-- 5. TRANSAKSI & BOOKING LAYANAN
-- ==============================

-- Tabel Master Ruangan (Ruang Bermain Kucing)
CREATE TABLE ruangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruangan VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL,
    status ENUM('tersedia', 'digunakan', 'maintenance') NOT NULL DEFAULT 'tersedia',
    deskripsi TEXT,
    harga_per_jam DECIMAL(10,2) NOT NULL DEFAULT 30000.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Booking Ruang Bermain
CREATE TABLE booking_ruangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ruangan_id INT NOT NULL,
    member_id INT,
    user_id INT,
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

-- Tabel Penjualan (Transaksi Kasir)
CREATE TABLE penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    member_id INT,
    booking_id INT,
    diskon_transaksi DECIMAL(12,2) DEFAULT 0.00,
    ppn DECIMAL(12,2) DEFAULT 0.00,
    total_harga DECIMAL(12,2) NOT NULL,
    total_bayar DECIMAL(12,2) NOT NULL,
    kembalian DECIMAL(12,2) NOT NULL,
    metode_bayar ENUM('tunai', 'qr', 'e_wallet', 'debit') NOT NULL,
    note TEXT,
    tanggal_penjualan TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
    diskon_persen DECIMAL(5,2) DEFAULT 0.00,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (penjualan_id) REFERENCES penjualan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Tabel Pengaturan (Konfigurasi Aplikasi)
CREATE TABLE pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kunci VARCHAR(100) UNIQUE NOT NULL,
    nilai TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ===================================================
-- 6. INITIAL DATA
-- ===================================================

-- Data USERS
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pimpinan Kafe', 'admin@pawcats.com', 'admin'),
('kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir Depan', 'kasir@pawcats.com', 'kasir'),
('gudang1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Dapur & Stok', 'gudang@pawcats.com', 'gudang'),
('luna_gr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Luna Groomer', 'luna@pawcats.com', 'groomer');

-- Data KATEGORI PRODUK
INSERT INTO kategori_produk (nama_kategori, jenis, deskripsi) VALUES
('Minuman Kopi', 'cafe', 'Semua minuman berbahan dasar kopi.'),
('Minuman Non-Kopi', 'cafe', 'Teh, Coklat, dan Minuman Dingin lainnya.'),
('Makanan Ringan', 'cafe', 'Camilan dan makanan siap saji.'),
('Snack Kucing', 'produk_kucing', 'Makanan ringan dan treats untuk kucing.'),
('Aksesoris Kucing', 'produk_kucing', 'Kalung, Mainan, dan Peralatan grooming.'),
('Layanan Bermain', 'layanan', 'Akses ke ruang bermain kucing.'),
('Paket Khusus', 'layanan', 'Paket gabungan minuman dan waktu bermain.'),
('Perawatan Kucing', 'layanan', 'Jasa Grooming dan check-up.');

-- Data VENDOR
INSERT INTO vendor (nama_vendor, alamat, telepon, email) VALUES
('PT. Biji Kopi Nusantara', 'Jl. Kopi Pahit No. 12', '021-9000123', 'order@kopinusantara.com'),
('CV. Pakan Sehat', 'Jl. Hewan Lucu No. 5', '021-9000456', 'pakan@sehat.com'),
('Toko Bahan Dapur', 'Jl. Pasar Segar No. 88', '021-9000789', 'dapur@supplier.com');

-- Data MEMBER
INSERT INTO member (kode_member, nama_member, alamat, telepon, email, riwayat_kunjungan, diskon_default) VALUES
('M0001', 'Budi Santoso', 'Jl. Melati No. 1', '08123456789', 'budi@gmail.com', 0, 5.00),
('M0002', 'Citra Dewi', 'Jl. Anggrek No. 2', '08567890123', 'citra@yahoo.com', 0, 0.00);

-- Data KUCING
INSERT INTO kucing (nama, ras, umur, kesehatan_status, status, tanggal_adopsi) VALUES
('Milo', 'Scottish Fold', 36, 'Sehat, Vaksinasi lengkap', 'tersedia', '2023-01-15'),
('Oreo', 'Persia', 24, 'Perlu check-up gigi', 'tersedia', '2023-05-20'),
('Si Putih', 'Anggora', 12, 'Sehat, baru di-grooming', 'tersedia', '2024-02-10'),
('Garfield', 'British Short Hair', 60, 'Sedang pemulihan pasca sakit', 'tersedia', '2022-11-01');

-- Data RUANGAN
INSERT INTO ruangan (nama_ruangan, kapasitas, status, deskripsi, harga_per_jam) VALUES
('Ruang Meeting A', 10, 'tersedia', 'Ruang meeting kecil dengan AC dan proyektor', 50000.00),
('Ruang Meeting B', 20, 'tersedia', 'Ruang meeting sedang dengan TV dan whiteboard', 75000.00),
('Ruang Seminar', 100, 'tersedia', 'Ruang besar untuk seminar dan workshop', 200000.00),
('Ruang Kelas 1', 30, 'tersedia', 'Ruang kelas dengan meja dan kursi belajar', 60000.00),
('Ruang Kelas 2', 25, 'tersedia', 'Ruang kelas standar untuk pelatihan', 55000.00),
('Ruang Diskusi', 8, 'tersedia', 'Ruang diskusi kecil sedang dalam perbaikan', 40000.00),
('Aula Utama', 200, 'tersedia', 'Aula utama untuk acara besar dan pertemuan umum', 300000.00);

-- Data PENGATURAN
INSERT INTO pengaturan (kunci, nilai) VALUES
('nama_toko', 'Sistem POS PawCats'),
('alamat_toko', ''),
('telepon_toko', ''),
('email_toko', ''),
('ppn_persen', '10'),
('footer_struk', 'Terima kasih atas kunjungan Anda!'),
('warna_primary', '#a6765a'),
('warna_secondary', '#ffc3e2'),
('warna_sidebar', '#f3e8d7'),
('warna_sidebar_header', '#a6765a'),
('warna_success', '#27ae60'),
('warna_danger', '#ed3f2c'),
('warna_warning', '#f39c12'),
('warna_info', '#ffc3e2');

-- ===================================================
-- 7. INDEXES & CONSTRAINTS
-- ===================================================

-- Indexes untuk Kategori Produk
ALTER TABLE kategori_produk ADD PRIMARY KEY (id);

-- Indexes untuk Produk
ALTER TABLE produk ADD UNIQUE KEY kode_produk (kode_produk);
ALTER TABLE produk ADD KEY kategori_id (kategori_id);

-- Indexes untuk Kucing
ALTER TABLE kucing ADD PRIMARY KEY (id);

-- Indexes untuk Jadwal Kucing
ALTER TABLE jadwal_kucing ADD KEY kucing_id (kucing_id);

-- Indexes untuk Member
ALTER TABLE member ADD UNIQUE KEY kode_member (kode_member);

-- Indexes untuk Vendor
ALTER TABLE vendor ADD PRIMARY KEY (id);

-- Indexes untuk Pembelian
ALTER TABLE pembelian ADD UNIQUE KEY no_faktur (no_faktur);
ALTER TABLE pembelian ADD KEY vendor_id (vendor_id);
ALTER TABLE pembelian ADD KEY user_id (user_id);

-- Indexes untuk Detail Pembelian
ALTER TABLE detail_pembelian ADD KEY pembelian_id (pembelian_id);
ALTER TABLE detail_pembelian ADD KEY produk_id (produk_id);

-- Indexes untuk Ruangan
ALTER TABLE ruangan ADD PRIMARY KEY (id);

-- Indexes untuk Booking Ruangan
ALTER TABLE booking_ruangan ADD KEY ruangan_id (ruangan_id);
ALTER TABLE booking_ruangan ADD KEY member_id (member_id);
ALTER TABLE booking_ruangan ADD KEY user_id (user_id);

-- Indexes untuk Penjualan
ALTER TABLE penjualan ADD UNIQUE KEY no_transaksi (no_transaksi);
ALTER TABLE penjualan ADD KEY user_id (user_id);
ALTER TABLE penjualan ADD KEY member_id (member_id);
ALTER TABLE penjualan ADD KEY booking_id (booking_id);

-- Indexes untuk Detail Penjualan
ALTER TABLE detail_penjualan ADD KEY penjualan_id (penjualan_id);
ALTER TABLE detail_penjualan ADD KEY produk_id (produk_id);

-- Indexes untuk Pengaturan
ALTER TABLE pengaturan ADD UNIQUE KEY kunci (kunci);
