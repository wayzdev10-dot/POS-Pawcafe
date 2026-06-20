<?php
// laporan_layanan.php (Controller & View Laporan Layanan)

require_once 'config/config.php';
requireRole(['admin', 'groomer', 'kasir']); // Admin, Groomer, Kasir bisa melihat laporan

require_once 'models/BookingRuangan.php'; 

// --- KONEKSI DATABASE & INSTANSIASI MODEL ---
global $db;
if (!isset($db)) {
    $database = new Database(); 
    $db = $database->getConnection();
}

$booking_model = new BookingRuangan($db);

// --- INISIALISASI VARIABEL FILTER ---
$today = date('Y-m-d');
$start_date = sanitizeInput($_GET['start_date'] ?? $today);
$end_date = sanitizeInput($_GET['end_date'] ?? $today);

$total_pendapatan = 0;
$total_durasi_menit = 0;
$laporan_rows = [];
$laporan_stmt = null;

// --- LOGIKA PENGAMBILAN DATA LAPORAN ---
try {
    // Pastikan tanggal diformat YYYY-MM-DD
    if ($start_date && $end_date) {
        $laporan_stmt = $booking_model->readLaporanByDateRange($start_date, $end_date);
        
        // Ambil semua data langsung dan simpan ke array
        $laporan_rows = $laporan_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hitung total durasi dan pendapatan
        foreach ($laporan_rows as $row) {
            $total_pendapatan += $row['total_biaya'];
            $total_durasi_menit += $row['durasi_menit'];
        }
        
        // Debug: Hitung jumlah row
        if (count($laporan_rows) == 0) {
            $message = "Tidak ada data layanan yang selesai pada rentang tanggal " . $start_date . " s/d " . $end_date . ".";
            $message_type = 'info';
        }
    } else {
        // Jika tanggal tidak lengkap, ambil semua data untuk hari ini
        $laporan_stmt = $booking_model->readLaporanByDateRange($today, $today);
        $laporan_rows = $laporan_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hitung total durasi dan pendapatan
        foreach ($laporan_rows as $row) {
            $total_pendapatan += $row['total_biaya'];
            $total_durasi_menit += $row['durasi_menit'];
        }
    }
} catch (Exception $e) {
    // Handling error jika ada masalah query
    $message = "Terjadi kesalahan saat mengambil data laporan: " . $e->getMessage();
    $message_type = 'error';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Layanan Booking - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/dynamic.php?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="main-container">
        <?php 
        $role = $_SESSION['user_role'] ?? 'guest'; 
        require_once 'sidebar.php'; ?>

        <main class="main-content">
            <!-- Page Header Banner -->
            <div class="page-header-banner">
                <img src="assets/img/iconlaporanlayanankucing.png" alt="Icon"> 
                <h1>Laporan Layanan Booking</h1>
            </div>

            <div class="content">
                <?php if (isset($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <h3>Filter Rentang Waktu</h3>
                    <form method="GET" style="display: flex; gap: 15px; align-items: end;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="start_date">Tanggal Mulai:</label>
                            <input type="date" id="start_date" name="start_date" 
                                   value="<?php echo htmlspecialchars($start_date); ?>" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="end_date">Tanggal Selesai:</label>
                            <input type="date" id="end_date" name="end_date" 
                                   value="<?php echo htmlspecialchars($end_date); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
                    </form>
                </div>

                <?php if (!empty($laporan_rows)): ?>
                <div class="table-container mt-4">
                    <div class="summary-box" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="summary-item" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #3498db;">
                            <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #666;">Total Transaksi Layanan</h4>
                            <p style="margin: 0; font-size: 24px; font-weight: bold; color: #3498db;"><?php echo count($laporan_rows); ?></p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">Transaksi Selesai</p>
                        </div>
                        <div class="summary-item" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #27ae60;">
                            <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #666;">Total Durasi</h4>
                            <p style="margin: 0; font-size: 24px; font-weight: bold; color: #27ae60;" id="total_durasi"><?php echo round($total_durasi_menit / 60, 1); ?></p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">Jam</p>
                        </div>
                        <div class="summary-item" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #e74c3c;">
                            <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #666;">Total Pendapatan</h4>
                            <p style="margin: 0; font-size: 24px; font-weight: bold; color: #e74c3c;" id="total_pendapatan"><?php echo formatCurrency($total_pendapatan); ?></p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">Periode ini</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="table-container mt-4">
                    <h3>Detail Transaksi Layanan</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th>Ruangan</th>
                                <th>Member</th>
                                <th>Staf (Kasir)</th>
                                <th>Durasi</th>
                                <th>Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (!empty($laporan_rows)):
                                foreach ($laporan_rows as $row):
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($row['waktu_mulai'])); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($row['waktu_selesai'])); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_ruangan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_member']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo $row['durasi_menit'] . ' Menit'; ?></td>
                                <td><?php echo formatCurrency($row['total_biaya']); ?></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">Tidak ada data layanan yang selesai dalam rentang tanggal ini.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Total pendapatan dan durasi sudah dihitung di PHP
            // JavaScript hanya untuk formatting display jika diperlukan
            // (opsional jika ada perubahan dinamis di client-side)
        });
        
        function formatCurrency(number) {
            if (!number) return 'Rp 0';
            return 'Rp ' + parseFloat(number).toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</body>
</html>