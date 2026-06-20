-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Des 2025 pada 10.05
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos_pawcats`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking_ruangan`
--

CREATE TABLE `booking_ruangan` (
  `id` int(11) NOT NULL,
  `ruangan_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `durasi_menit` int(11) DEFAULT NULL,
  `harga_per_jam` decimal(10,2) NOT NULL,
  `status` enum('active','completed','canceled') NOT NULL DEFAULT 'active',
  `total_biaya` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking_ruangan`
--

INSERT INTO `booking_ruangan` (`id`, `ruangan_id`, `member_id`, `user_id`, `waktu_mulai`, `waktu_selesai`, `durasi_menit`, `harga_per_jam`, `status`, `total_biaya`, `created_at`, `updated_at`) VALUES
(1, 5, 2, 2, '2025-12-16 00:27:15', '2025-12-16 00:50:00', 22, 55000.00, 'completed', 55000.00, '2025-12-15 17:27:15', '2025-12-15 17:50:40'),
(3, 3, 2, 2, '2025-12-16 00:42:00', '2025-12-16 00:50:00', 8, 200000.00, 'completed', 200000.00, '2025-12-15 17:42:37', '2025-12-15 17:50:34'),
(6, 7, 2, 1, '2025-12-16 10:26:00', '2025-12-16 10:27:00', 1, 300000.00, 'completed', 300000.00, '2025-12-16 03:27:15', '2025-12-16 03:27:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id` int(11) NOT NULL,
  `pembelian_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id` int(11) NOT NULL,
  `penjualan_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `diskon_persen` decimal(5,2) DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id`, `penjualan_id`, `produk_id`, `jumlah`, `harga_satuan`, `diskon_persen`, `subtotal`) VALUES
(14, 14, 20, 1, 16000.00, 0.00, 16000.00),
(15, 14, 22, 1, 20000.00, 0.00, 20000.00),
(16, 14, 14, 2, 14000.00, 0.00, 28000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_kucing`
--

CREATE TABLE `jadwal_kucing` (
  `id` int(11) NOT NULL,
  `kucing_id` int(11) DEFAULT NULL,
  `jenis_layanan` enum('grooming','check_up','vaksin') NOT NULL,
  `tanggal_waktu` datetime NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('scheduled','completed','canceled') DEFAULT 'scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_kucing`
--

INSERT INTO `jadwal_kucing` (`id`, `kucing_id`, `jenis_layanan`, `tanggal_waktu`, `keterangan`, `status`) VALUES
(1, 1, 'grooming', '2025-12-13 15:41:00', '', 'canceled'),
(2, 4, 'grooming', '2025-12-16 10:27:00', '', 'completed');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `jenis` enum('cafe','produk_kucing','layanan') NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_produk`
--

INSERT INTO `kategori_produk` (`id`, `nama_kategori`, `jenis`, `deskripsi`, `created_at`) VALUES
(1, 'Minuman Kopi', 'cafe', 'Semua minuman berbahan dasar kopi.', '2025-12-13 14:17:18'),
(2, 'Minuman Non-Kopi', 'cafe', 'Teh, Coklat, dan Minuman Dingin lainnya.', '2025-12-13 14:17:18'),
(3, 'Makanan Ringan', 'cafe', 'Camilan dan makanan siap saji.', '2025-12-13 14:17:18'),
(4, 'Snack Kucing', 'produk_kucing', 'Makanan ringan dan treats untuk kucing.', '2025-12-13 14:17:18'),
(5, 'Aksesoris Kucing', 'produk_kucing', 'Kalung, Mainan, dan Peralatan grooming.', '2025-12-13 14:17:18'),
(6, 'Layanan Bermain', 'layanan', 'Akses ke ruang bermain kucing.', '2025-12-13 14:17:18'),
(7, 'Paket Khusus', 'layanan', 'Paket gabungan minuman dan waktu bermain.', '2025-12-13 14:17:18'),
(8, 'Perawatan Kucing', 'layanan', 'Jasa Grooming dan check-up.', '2025-12-13 14:17:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kucing`
--

CREATE TABLE `kucing` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `ras` varchar(100) DEFAULT NULL,
  `umur` int(11) DEFAULT NULL,
  `kesehatan_status` text DEFAULT NULL,
  `status` enum('istirahat','bermain','sakit','tersedia') NOT NULL DEFAULT 'tersedia',
  `tanggal_adopsi` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kucing`
--

INSERT INTO `kucing` (`id`, `nama`, `ras`, `umur`, `kesehatan_status`, `status`, `tanggal_adopsi`, `created_at`) VALUES
(1, 'Milo', 'Scottish Fold', 36, 'Sehat, Vaksinasi lengkap', 'bermain', '2023-01-15', '2025-12-13 14:17:18'),
(2, 'Oreo', 'Persia', 24, 'Perlu check-up gigi', 'tersedia', '2023-05-20', '2025-12-13 14:17:18'),
(3, 'Si Putih', 'Anggora', 12, 'Sehat, baru di-grooming', 'istirahat', '2024-02-10', '2025-12-13 14:17:18'),
(4, 'Garfield', 'British Short Hair', 60, 'Sedang pemulihan pasca sakit', 'sakit', '2022-11-01', '2025-12-13 14:17:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `member`
--

CREATE TABLE `member` (
  `id` int(11) NOT NULL,
  `kode_member` varchar(20) DEFAULT NULL,
  `nama_member` varchar(200) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `riwayat_kunjungan` int(11) DEFAULT 0,
  `diskon_default` decimal(5,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `member`
--

INSERT INTO `member` (`id`, `kode_member`, `nama_member`, `alamat`, `telepon`, `email`, `riwayat_kunjungan`, `diskon_default`, `created_at`) VALUES
(1, 'M0001', 'Budi Santoso', 'Jl. Melati No. 1', '08123456789', 'budi@gmail.com', 5, 5.00, '2025-12-13 14:17:18'),
(2, 'M0002', 'Citra Dewi', 'Jl. Anggrek No. 2', '08567890123', 'citra@yahoo.com', 1, 0.00, '2025-12-13 14:17:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id` int(11) NOT NULL,
  `no_faktur` varchar(50) NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id`, `no_faktur`, `vendor_id`, `user_id`, `total_harga`, `tanggal_pembelian`, `status`, `created_at`) VALUES
(1, 'FKT20251201001', 1, 3, 200000.00, '2025-12-01', 'completed', '2025-12-13 14:22:57'),
(2, 'PBL202512160001', 1, 2, 550000.00, '2025-12-16', 'completed', '2025-12-15 17:51:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `kunci` varchar(100) NOT NULL,
  `nilai` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES
(1, 'nama_toko', 'Sistem POS PawCats', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(2, 'alamat_toko', '', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(3, 'telepon_toko', '', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(4, 'email_toko', '', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(5, 'ppn_persen', '10', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(6, 'footer_struk', 'Terima kasih atas kunjungan Anda!', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(7, 'warna_primary', '#a6765a', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(8, 'warna_secondary', '#ffc3e2', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(9, 'warna_sidebar', '#f3e8d7', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(10, 'warna_sidebar_header', '#a6765a', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(11, 'warna_success', '#27ae60', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(12, 'warna_danger', '#ed3f2c', '2025-12-13 19:52:54', '2025-12-13 19:53:20'),
(13, 'warna_warning', '#f39c12', '2025-12-13 19:52:54', '2025-12-13 19:52:54'),
(14, 'warna_info', '#ffc3e2', '2025-12-13 19:52:54', '2025-12-13 19:52:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id` int(11) NOT NULL,
  `no_transaksi` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `diskon_transaksi` decimal(12,2) DEFAULT 0.00,
  `ppn` decimal(12,2) DEFAULT 0.00,
  `total_harga` decimal(12,2) NOT NULL,
  `total_bayar` decimal(12,2) NOT NULL,
  `kembalian` decimal(12,2) NOT NULL,
  `metode_bayar` enum('tunai','qr','e_wallet','debit') NOT NULL,
  `note` text DEFAULT NULL,
  `tanggal_penjualan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`id`, `no_transaksi`, `user_id`, `member_id`, `booking_id`, `diskon_transaksi`, `ppn`, `total_harga`, `total_bayar`, `kembalian`, `metode_bayar`, `note`, `tanggal_penjualan`) VALUES
(1, 'TRX202512130001', 1, NULL, NULL, 7000.00, 0.00, 0.00, 0.00, 0.00, '', NULL, '2025-12-13 19:17:57'),
(6, 'TRX202512130002', 1, 1, NULL, 0.00, 600.00, 6600.00, 35000.00, 28400.00, '', NULL, '2025-12-13 20:58:17'),
(7, 'TRX202512130003', 1, 1, NULL, 0.00, 600.00, 6600.00, 6650.00, 50.00, 'debit', NULL, '2025-12-13 20:59:18'),
(8, 'TRX202512130004', 1, NULL, NULL, 0.00, 1200.00, 13200.00, 15000.00, 1800.00, 'tunai', NULL, '2025-12-13 20:59:54'),
(9, 'TRX202512130005', 1, 1, NULL, 0.00, 700.00, 7700.00, 8000.00, 300.00, '', NULL, '2025-12-13 21:03:48'),
(10, 'TRX202512140006', 1, 1, NULL, 0.00, 600.00, 6600.00, 7000.00, 400.00, '', NULL, '2025-12-13 21:10:29'),
(11, 'TRX202512160001', 1, 2, NULL, 0.00, 1800.00, 19800.00, 20000.00, 200.00, 'debit', NULL, '2025-12-16 03:25:43'),
(12, 'TRX202512160002', 1, NULL, NULL, 0.00, 4200.00, 46200.00, 50000.00, 3800.00, '', NULL, '2025-12-16 03:39:21'),
(13, 'TRX202512190001', 1, NULL, NULL, 0.00, 4900.00, 53900.00, 53900.00, 0.00, '', NULL, '2025-12-19 05:59:27'),
(14, 'TRX202512190002', 1, 1, NULL, 0.00, 6400.00, 70400.00, 71000.00, 600.00, 'tunai', NULL, '2025-12-19 07:22:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(200) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `satuan` varchar(20) NOT NULL,
  `is_layanan` tinyint(1) DEFAULT 0,
  `harga_beli` decimal(10,2) NOT NULL,
  `harga_jual` decimal(10,2) NOT NULL,
  `diskon_persen` decimal(5,2) DEFAULT 0.00,
  `stok` int(11) DEFAULT 0,
  `stok_minimum` int(11) DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `kode_produk`, `nama_produk`, `kategori_id`, `satuan`, `is_layanan`, `harga_beli`, `harga_jual`, `diskon_persen`, `stok`, `stok_minimum`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(9, '1', 'Iced Caramel Latte', 1, 'gelas', 0, 18000.00, 20000.00, 0.00, 24, 0, '', '6944f7b5d1a38.png', '2025-12-19 06:59:01', '2025-12-19 06:59:32'),
(10, '2', 'Iced Matcha Latte', 2, 'gelas', 0, 20000.00, 24000.00, 0.00, 25, 0, '', '6944f8094bf30.png', '2025-12-19 07:00:25', '2025-12-19 07:00:25'),
(11, '3', 'Hot Cappucino', 1, 'gelas', 0, 20000.00, 22000.00, 0.00, 34, 0, '', '6944f86c63ec1.png', '2025-12-19 07:02:04', '2025-12-19 07:02:04'),
(12, '4', 'Americano', 1, 'gelas', 0, 10000.00, 15000.00, 0.00, 24, 0, '', '6944f8e82fc57.png', '2025-12-19 07:04:08', '2025-12-19 07:04:08'),
(13, '5', 'Butter Croisant', 3, 'porsi', 0, 12000.00, 16000.00, 0.00, 25, 0, '', '6944f9551396f.png', '2025-12-19 07:05:57', '2025-12-19 07:05:57'),
(14, '6', 'Chocolate Muffin', 3, 'porsi', 0, 10000.00, 14000.00, 0.00, 18, 0, '', '6944f9965fe53.png', '2025-12-19 07:07:02', '2025-12-19 07:22:25'),
(15, '7', 'Chiken Sadwich', 3, 'porsi', 0, 15000.00, 20000.00, 0.00, 27, 0, '', '6944fa0437fcc.png', '2025-12-19 07:08:52', '2025-12-19 07:08:52'),
(16, '8', 'French Fries', 3, 'gelas', 0, 14000.00, 18000.00, 0.00, 20, 0, '', '6944fa6298337.png', '2025-12-19 07:10:26', '2025-12-19 07:10:26'),
(17, '9', 'Waffle Maple', 3, 'porsi', 0, 18000.00, 22000.00, 0.00, 28, 0, '', '6944fb60cf8e7.png', '2025-12-19 07:14:40', '2025-12-19 07:14:40'),
(18, '10', 'Mini Cheese Cake', 3, 'porsi', 0, 15000.00, 18000.00, 0.00, 15, 0, '', '6944fba63bf3f.png', '2025-12-19 07:15:50', '2025-12-19 07:15:50'),
(20, '11', 'A', 4, 'pcs', 0, 13000.00, 16000.00, 0.00, 29, 0, '', '6944fc1bc4003.png', '2025-12-19 07:17:47', '2025-12-19 07:22:25'),
(21, '12', 'B', 4, 'pcs', 0, 10000.00, 14000.00, 0.00, 20, 0, '', '6944fc579e9d3.png', '2025-12-19 07:18:47', '2025-12-19 07:18:47'),
(22, '13', 'C', 4, 'pcs', 0, 18000.00, 20000.00, 0.00, 14, 0, '', '6944fc9757070.png', '2025-12-19 07:19:51', '2025-12-19 07:22:25'),
(23, '14', 'D', 4, 'pcs', 0, 15000.00, 18000.00, 0.00, 15, 0, '', '6944fcd0ec823.png', '2025-12-19 07:20:48', '2025-12-19 07:20:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruangan`
--

CREATE TABLE `ruangan` (
  `id` int(11) NOT NULL,
  `nama_ruangan` varchar(100) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `status` enum('tersedia','digunakan','maintenance') NOT NULL DEFAULT 'tersedia',
  `deskripsi` text DEFAULT NULL,
  `harga_per_jam` decimal(10,2) NOT NULL DEFAULT 30000.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ruangan`
--

INSERT INTO `ruangan` (`id`, `nama_ruangan`, `kapasitas`, `status`, `deskripsi`, `harga_per_jam`, `created_at`, `updated_at`) VALUES
(1, 'Ruang Meeting A', 10, 'tersedia', 'Ruang meeting kecil dengan AC dan proyektor', 50000.00, '2025-12-01 01:00:00', '2025-12-01 01:00:00'),
(2, 'Ruang Meeting B', 20, 'tersedia', 'Ruang meeting sedang dengan TV dan whiteboard', 75000.00, '2025-12-01 01:00:00', '2025-12-01 01:00:00'),
(3, 'Ruang Seminar', 100, 'tersedia', 'Ruang besar untuk seminar dan workshop', 200000.00, '2025-12-01 01:00:00', '2025-12-01 01:00:00'),
(4, 'Ruang Kelas 1', 30, '', 'Ruang kelas dengan meja dan kursi belajar', 60000.00, '2025-12-01 01:00:00', '2025-12-02 03:30:00'),
(5, 'Ruang Kelas 2', 25, 'tersedia', 'Ruang kelas standar untuk pelatihan', 55000.00, '2025-12-01 01:00:00', '2025-12-01 01:00:00'),
(6, 'Ruang Diskusi', 8, '', 'Ruang diskusi kecil sedang dalam perbaikan', 40000.00, '2025-12-01 01:00:00', '2025-12-03 02:00:00'),
(7, 'Aula Utama', 200, 'tersedia', 'Aula utama untuk acara besar dan pertemuan umum', 300000.00, '2025-12-01 01:00:00', '2025-12-01 01:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','kasir','gudang','groomer') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pimpinan Kafe', 'admin@pawcats.com', 'admin', '2025-12-13 14:17:18', '2025-12-13 14:17:18'),
(2, 'kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir Depan', 'kasir@pawcats.com', 'kasir', '2025-12-13 14:17:18', '2025-12-13 14:17:18'),
(3, 'gudang1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Dapur & Stok', 'gudang@pawcats.com', 'gudang', '2025-12-13 14:17:18', '2025-12-13 14:17:18'),
(4, 'luna_gr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Luna Groomer', 'luna@pawcats.com', 'groomer', '2025-12-13 14:17:18', '2025-12-13 14:17:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendor`
--

CREATE TABLE `vendor` (
  `id` int(11) NOT NULL,
  `nama_vendor` varchar(200) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `vendor`
--

INSERT INTO `vendor` (`id`, `nama_vendor`, `alamat`, `telepon`, `email`, `created_at`) VALUES
(1, 'PT. Biji Kopi Nusantara', 'Jl. Kopi Pahit No. 12', '021-9000123', 'order@kopinusantara.com', '2025-12-13 14:17:18'),
(2, 'CV. Pakan Sehat', 'Jl. Hewan Lucu No. 5', '021-9000456', 'pakan@sehat.com', '2025-12-13 14:17:18'),
(3, 'Toko Bahan Dapur', 'Jl. Pasar Segar No. 88', '021-9000789', 'dapur@supplier.com', '2025-12-13 14:17:18');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `booking_ruangan`
--
ALTER TABLE `booking_ruangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ruangan_id` (`ruangan_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembelian_id` (`pembelian_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualan_id` (`penjualan_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `jadwal_kucing`
--
ALTER TABLE `jadwal_kucing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kucing_id` (`kucing_id`);

--
-- Indeks untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kucing`
--
ALTER TABLE `kucing`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_member` (`kode_member`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_faktur` (`no_faktur`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kunci` (`kunci`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_transaksi` (`no_transaksi`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `vendor`
--
ALTER TABLE `vendor`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `booking_ruangan`
--
ALTER TABLE `booking_ruangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `jadwal_kucing`
--
ALTER TABLE `jadwal_kucing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `kucing`
--
ALTER TABLE `kucing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `member`
--
ALTER TABLE `member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `vendor`
--
ALTER TABLE `vendor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking_ruangan`
--
ALTER TABLE `booking_ruangan`
  ADD CONSTRAINT `booking_ruangan_ibfk_1` FOREIGN KEY (`ruangan_id`) REFERENCES `ruangan` (`id`),
  ADD CONSTRAINT `booking_ruangan_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `booking_ruangan_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `detail_pembelian_ibfk_1` FOREIGN KEY (`pembelian_id`) REFERENCES `pembelian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pembelian_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal_kucing`
--
ALTER TABLE `jadwal_kucing`
  ADD CONSTRAINT `jadwal_kucing_ibfk_1` FOREIGN KEY (`kucing_id`) REFERENCES `kucing` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD CONSTRAINT `pembelian_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pembelian_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penjualan_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penjualan_ibfk_3` FOREIGN KEY (`booking_id`) REFERENCES `booking_ruangan` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_produk` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
