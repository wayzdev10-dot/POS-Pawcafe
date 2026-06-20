<?php
require_once 'config/config.php';
requireLogin();

// Include models
require_once 'models/User.php';
require_once 'models/Produk.php';
require_once 'models/Penjualan.php';
require_once 'models/Pembelian.php';

$database = new Database();
$db = $database->getConnection();
$role = $_SESSION['user_role'];

// Pengumpulan data 
$penjualan = new Penjualan($db);
$total_penjualan_hari = ($role === 'admin' || $role === 'kasir') ? $penjualan->getTotalPenjualanHari() : 0;
$total_transaksi_hari = ($role === 'admin' || $role === 'kasir') ? $penjualan->getTotalTransaksiHari() : 0;

$produk = new Produk($db);
$total_produk = $produk->getTotalproduk();

$booking_masuk = 12; 
$grooming_hari_ini = 5; 
$stok_makanan = 1; 

// Ambil Penjualan Terbaru
$recent_penjualan = [];
if ($role === 'admin' || $role === 'kasir') {
    $stmt = $penjualan->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_penjualan[] = $row;
    }
}

// Ambil Pembelian Terbaru
$pembelian = new Pembelian($db);
$recent_pembelian = [];
if ($role === 'admin' || $role === 'gudang' || $role === 'kasir') {
    $stmt = $pembelian->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_pembelian[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Override khusus dashboard untuk kecocokan persis */
        .welcome-banner {
            background: #F3E8D7; /* Beige color */
            border-left: 5px solid #A6765A;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            color: #4A3B32;
            font-size: 16px;
        }
        
        .welcome-banner strong {
            font-weight: 700;
        }
        
        .card-value {
            font-size: 28px;
            margin-bottom: 5px;
        }

        /* Tata letak 2 kolom untuk tabel terbaru */
        .recent-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 900px) {
            .recent-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <!-- Page Header Banner -->
            <div class="page-header-banner">
                <img src="assets/img/iconpenjualan.png" alt="Icon"> 
                <h1>Dashboard</h1>
            </div>

            <!-- Content -->
            <div class="content">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    Selamat datang di <strong>Paw Cafe Management System</strong>! Anda login sebagai <strong><?php echo ucfirst($_SESSION['user_role']); ?></strong>.
                </div>

                <!-- Dashboard Cards -->
                <div class="dashboard-grid">
                    <!-- Penjualan Hari Ini -->
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <img src="assets/img/iconlaporanpenjualan.png" width="50" height="50" alt="Icon"> 
                        </div>
                        <div class="card-info">
                            <div class="card-title">Penjualan Hari Ini</div>
                            <div class="card-value"><?php echo formatCurrency($total_penjualan_hari); ?></div>
                            <div class="card-subtitle">Total pendapatan hari ini</div>
                        </div>
                    </div>


                    <!-- Transaksi Hari Ini -->
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <img src="assets/img/iconlaporanpembelian.png" width="50" height="50" alt="Icon"> 
                        </div>
                        <div class="card-info">
                            <div class="card-title">Transaksi Hari Ini</div>
                            <div class="card-value"><?php echo $total_transaksi_hari; ?></div>
                            <div class="card-subtitle">Jumlah order masuk</div>
                        </div>
                    </div>


                    <!-- Reservasi Masuk -->
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <img src="assets/img/iconbookingruangan.png" width="50" height="50" alt="Icon">
                        </div>
                        <div class="card-info">
                            <div class="card-title">Reservasi Masuk</div>
                            <div class="card-value"><?php echo $booking_masuk; ?></div>
                            <div class="card-subtitle">Booking cafe & playroom</div>
                        </div>
                    </div>


                    <!-- Grooming Hari Ini -->
                     <div class="dashboard-card">
                        <div class="card-icon">
                            <img src="assets/img/iconbookingruangan.png" width="50" height="50" alt="Icon"> 
                        </div>
                        <div class="card-info">
                            <div class="card-title">Grooming Hari Ini</div>
                            <div class="card-value"><?php echo $grooming_hari_ini; ?></div>
                            <div class="card-subtitle">Kucing yang dijawalkan</div>
                        </div>
                    </div>


                     <!-- Total Produk -->
                      <div class="dashboard-card">
                        <div class="card-icon">
                            <img src="assets/img/iconproduk.png" width="50" height="50" alt="Icon"> 
                        </div>
                        <div class="card-info">
                            <div class="card-title">Total Produk</div>
                            <div class="card-value"><?php echo $total_produk; ?></div>
                            <div class="card-subtitle">Jumlah SKU produk</div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Aktivitas Terbaru -->
                <div class="recent-grid">
                     <!-- Transaksi Terbaru -->
                     <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Transaksi Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                             <?php if (empty($recent_penjualan)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Belum ada pembelian</p>
                            <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No. Transaksi</th>
                                        <th>Total</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_penjualan as $row): ?>
                                    <tr>
                                        <td><?php echo $row['no_transaksi']; ?></td>
                                        <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Pembelian Terbaru -->
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Pembelian Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_pembelian)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Belum ada pembelian</p>
                            <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No. Faktur</th>
                                        <th>Vendor</th>
                                        <th>Total</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_pembelian as $row): ?>
                                    <tr>
                                        <td><?php echo $row['no_faktur']; ?></td>
                                        <td><?php echo $row['nama_vendor'] ?? '-'; ?></td>
                                        <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pembelian'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>
</body>
</html>
