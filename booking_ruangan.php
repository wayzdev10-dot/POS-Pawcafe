<?php

// --- MEMASTIKAN FILE PENDUKUNG DI-LOAD ---
// Role yang dibutuhkan: admin atau kasir atau groomer
require_once 'config/config.php';
require(['admin', 'kasir', 'groomer']); 

require_once 'models/BookingRuangan.php'; 
require_once 'models/Member.php'; 

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
}
if (!function_exists('formatCurrency')) {
    function formatCurrency($number) {
        if (!is_numeric($number)) return 'Rp 0';
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}
if (!function_exists('formatDuration')) {
    function formatDuration($minutes) {
        if (!is_numeric($minutes) || $minutes <= 0) return '-';
        if ($minutes < 60) return $minutes . ' menit';
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        if ($mins > 0) return $hours . ' jam ' . $mins . ' menit';
        return $hours . ' jam';
    }
}

// --- KONEKSI DATABASE ---
global $db;
if (!isset($db)) {
    $database = new Database(); 
    $db = $database->getConnection();
}

// --- INSTANSIASI MODEL ---
$booking_model = new BookingRuangan($db);
$member_model = new Member($db); 

$list_member_stmt = $member_model->readAll(); 

// Query untuk dropdown ruangan dengan harga
$ruangan_query = "SELECT id, nama_ruangan, harga_per_jam FROM ruangan WHERE status='tersedia' ORDER BY nama_ruangan ASC";
$list_ruangan_stmt = $db->prepare($ruangan_query);
$list_ruangan_stmt->execute();

$message = '';
$message_type = '';
$DEFAULT_HARGA_PER_JAM = 30000; 

// =========================================================
// 3. Logika CRUD & Checkout
// =========================================================
if ($_POST) {
    $action = $_POST['action'] ?? '';
    $booking_model->id = sanitizeInput($_POST['id'] ?? '');

    if ($action == 'checkin') {
        // Logika Check-in (Membuat Booking Baru)
        $booking_model->member_id = sanitizeInput($_POST['member_id']);
        $booking_model->user_id = $_SESSION['user_id'] ?? 1; 
        $booking_model->ruangan_id = sanitizeInput($_POST['ruangan_id']); 
        
        // Ambil waktu mulai dari input, atau default NOW jika kosong
        $input_waktu_mulai = $_POST['waktu_mulai'] ?? '';
        if (!empty($input_waktu_mulai)) {
            $booking_model->waktu_mulai = str_replace('T', ' ', $input_waktu_mulai) . ':00';
        } else {
            $booking_model->waktu_mulai = date('Y-m-d H:i:s');
        }
        
        
        $booking_model->harga_per_jam = sanitizeInput($_POST['harga_per_jam'] ?? $DEFAULT_HARGA_PER_JAM);
        
        // Calculate Duration, End Time, and Total Cost
        $durasi_jam = sanitizeInput($_POST['durasi_jam'] ?? 1);
        $booking_model->durasi_menit = $durasi_jam * 60;
        $booking_model->total_biaya = $durasi_jam * $booking_model->harga_per_jam;
        
        // Calculate Waktu Selesai based on Waktu Mulai
        $start_time = new DateTime($booking_model->waktu_mulai);
        $start_time->modify("+$durasi_jam hours");
        $booking_model->waktu_selesai = $start_time->format('Y-m-d H:i:s');

        if ($booking_model->create()) {
            $message = 'Booking Member berhasil dimulai!';
            $message_type = 'success';
        } else {
            $message = 'Gagal memulai Booking.';
            $message_type = 'error';
        }
        
    } else if ($action == 'checkout') {
        // Logika Checkout (Mengakhiri Booking)
        // Waktu selesai dari form adalah format datetime-local (YYYY-MM-DDTHH:MM)
        $waktu_selesai_raw = $_POST['waktu_selesai'] ?? '';
        
        // Konversi format datetime-local ke format database
        if (!empty($waktu_selesai_raw)) {
            // Replace T dengan spasi dan tambah :00 untuk detik
            $waktu_selesai_form = str_replace('T', ' ', $waktu_selesai_raw) . ':00';
        } else {
            $waktu_selesai_form = date('Y-m-d H:i:s');
        }
        
        $data_booking = $booking_model->readOne();

        if ($data_booking) {
            $waktu_mulai_db = $data_booking['waktu_mulai'];
            $harga_per_jam_db = $data_booking['harga_per_jam'];
            
            $checkout_result = $booking_model->checkout($waktu_selesai_form, $harga_per_jam_db, $waktu_mulai_db);

            if ($checkout_result['success']) {
                $message = 'Booking Selesai! Durasi: ' . $checkout_result['durasi_menit'] . ' Menit. Total Biaya: ' . formatCurrency($checkout_result['total_cost']);
                $message_type = 'success';
            } else {
                $message = 'Gagal memproses Check-out.';
                $message_type = 'error';
            }
        } else {
            $message = 'Data Booking tidak ditemukan.';
            $message_type = 'error';
        }
    } else if ($action == 'delete') {
         // Logika Delete
         if ($booking_model->delete()) {
             $message = 'Booking berhasil dihapus!';
             $message_type = 'warning';
         } else {
             $message = 'Gagal menghapus booking.';
             $message_type = 'error';
         }
    }
    
    // Redirect setelah POST
    header("Location: booking_ruangan.php?msg=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit;
}

if (isset($_GET['msg'])) {
    $message = urldecode($_GET['msg']);
    $message_type = urldecode($_GET['type']);
}

// 4. Ambil semua data booking untuk ditampilkan
$stmt = $booking_model->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking Ruangan - <?php echo APP_NAME; ?></title>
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
                <img src="assets/img/iconbookingruangan.png" alt="Icon"> 
                <h1>Manajemen Booking Ruangan</h1>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <h2>Mulai Booking Ruangan</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="checkin">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="member_id">Member/Customer</label>
                                <select id="member_id" name="member_id" required>
                                    <option value="">-- Pilih Member --</option>
                                    <?php 
                                    $list_member_stmt->execute(); 
                                    while ($member_row = $list_member_stmt->fetch(PDO::FETCH_ASSOC)): 
                                    ?>
                                        <option value="<?php echo $member_row['id']; ?>">
                                            <?php echo htmlspecialchars($member_row['nama_member']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ruangan_id">Pilih Ruangan</label>
                                <select id="ruangan_id" name="ruangan_id" required onchange="updateHargaPerJam()">
                                    <option value="">-- Pilih Ruangan --</option>
                                    <?php 
                                    $list_ruangan_stmt->execute(); 
                                    while ($ruangan_row = $list_ruangan_stmt->fetch(PDO::FETCH_ASSOC)): 
                                    ?>
                                        <option value="<?php echo $ruangan_row['id']; ?>" data-harga="<?php echo $ruangan_row['harga_per_jam']; ?>">
                                            <?php echo htmlspecialchars($ruangan_row['nama_ruangan']); ?> - Rp <?php echo number_format($ruangan_row['harga_per_jam'], 0, ',', '.'); ?>/Jam
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="harga_per_jam">Harga per Jam (Rp)</label>
                                <input type="number" id="harga_per_jam" name="harga_per_jam" required
                                        value="<?php echo $DEFAULT_HARGA_PER_JAM; ?>" min="1000">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="waktu_mulai_input">Waktu Mulai</label>
                                <input type="datetime-local" id="waktu_mulai_input" name="waktu_mulai" required
                                       value="<?php echo date('Y-m-d\TH:i'); ?>"
                                       onchange="hitungEstimasiSelesai()">
                            </div>
                            <div class="form-group">
                                <label for="durasi_jam">Durasi (Jam)</label>
                                <select id="durasi_jam" name="durasi_jam" onchange="hitungEstimasiSelesai()">
                                    <option value="1">1 Jam</option>
                                    <option value="2">2 Jam</option>
                                    <option value="3">3 Jam</option>
                                    <option value="4">4 Jam</option>
                                    <option value="5">5 Jam</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="estimasi_selesai">Estimasi Selesai</label>
                                <input type="text" id="estimasi_selesai" readonly style="background-color: #f9f9f9; color: #666; cursor: not-allowed;">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Mulai Booking Sekarang (Check-in)</button>
                    </form>
                </div>

                <div class="table-container mt-4">
                    <h3>Daftar Booking (<?php echo $stmt->rowCount(); ?>)</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Member</th>
                                <th>Staf</th>
                                <th>Ruangan</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th>Durasi</th>
                                <th>Harga/Jam</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_member']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_ruangan']); ?></td>
                                <td><?php echo date('d M H:i', strtotime($row['waktu_mulai'])); ?></td>
                                <td>
                                    <?php 
                                    if (!empty($row['waktu_selesai'])) {
                                       echo date('d M H:i', strtotime($row['waktu_selesai']));
                                    } else {
                                       echo '-';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if (!empty($row['durasi_menit'])) {
                                        echo formatDuration($row['durasi_menit']); 
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td><?php echo formatCurrency($row['harga_per_jam']); ?></td>
                                <td><?php echo $row['total_biaya'] ? formatCurrency($row['total_biaya']) : '-'; ?></td>
                                <td>
                                    <span class="badge status-<?php echo strtolower($row['status']); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'active'): ?>
                                        <button onclick="showCheckoutModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_member']); ?>', <?php echo $row['harga_per_jam']; ?>, '<?php echo $row['waktu_mulai']; ?>')" 
                                                class="btn btn-success btn-sm">Check-out</button>
                                    <?php else: ?>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus booking ID <?php echo $row['id']; ?>?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <div id="checkoutModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <h2>Konfirmasi Selesai Booking</h2>
            <p>Member: <strong id="member_nama_checkout"></strong></p>
            <p>Harga Per Jam: <strong id="harga_per_jam_checkout"></strong></p>
            <p id="waktu_mulai_display" style="color: #666; font-size: 14px;"></p>
            
            <form method="POST" id="checkoutForm">
                <input type="hidden" name="action" value="checkout">
                <input type="hidden" name="id" id="checkout_id">
                
                <div class="form-group">
                    <label for="waktu_selesai">Tanggal & Waktu Selesai</label>
                    <input type="datetime-local" id="waktu_selesai" name="waktu_selesai" required onchange="hitungBiayaOtomatis()" oninput="hitungBiayaOtomatis()">
                </div>

                <!-- Preview Penghitungan Biaya -->
                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <h4 style="margin-top: 0; margin-bottom: 10px;">📊 Preview Biaya</h4>
                    <table style="width: 100%; font-size: 14px; line-height: 1.8;">
                        <tr>
                            <td style="padding: 5px 0;">Durasi:</td>
                            <td style="text-align: right; padding: 5px 0;"><strong id="durasi_display" style="color: #666;">-</strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0;">Durasi (dibulatkan):</td>
                            <td style="text-align: right; padding: 5px 0;"><strong id="durasi_jam_display" style="color: #666;">-</strong></td>
                        </tr>
                        <tr style="border-top: 2px solid #ddd; border-bottom: 2px solid #ddd; font-weight: bold;">
                            <td style="padding: 8px 0;">Total Biaya:</td>
                            <td style="text-align: right; padding: 8px 0; color: #27ae60; font-size: 16px;" id="total_biaya_display">-</td>
                        </tr>
                    </table>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-success">Selesaikan Booking</button>
                    <button type="button" onclick="closeCheckoutModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Function untuk update harga per jam saat ruangan dipilih
        function updateHargaPerJam() {
            const ruangan_select = document.getElementById('ruangan_id');
            const selected_option = ruangan_select.options[ruangan_select.selectedIndex];
            const harga = selected_option.getAttribute('data-harga');
            
            if (harga) {
                document.getElementById('harga_per_jam').value = harga;
            }
        }

        let waktu_mulai_modal = null;
        let harga_per_jam_modal = null;
        let updateInterval = null;

        function showCheckoutModal(id, nama, harga, waktu_mulai) {
            console.log('Checkout Modal Opened:', {id, nama, harga, waktu_mulai});
            
            document.getElementById('checkout_id').value = id;
            document.getElementById('member_nama_checkout').textContent = nama;
            document.getElementById('harga_per_jam_checkout').textContent = 'Rp ' + harga.toLocaleString('id-ID');
            
            // Convert format database (YYYY-MM-DD HH:MM:SS) ke ISO format (YYYY-MM-DDTHH:MM:SS)
            // Waktu mulai FIXED dari saat check-in
            waktu_mulai_modal = waktu_mulai.replace(' ', 'T');
            harga_per_jam_modal = parseFloat(harga);
            
            // Tampilkan waktu mulai (FIXED - tidak berubah)
            const tanggal_mulai = new Date(waktu_mulai_modal);
            const waktu_mulai_text = tanggal_mulai.toLocaleString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('waktu_mulai_display').textContent = 'Waktu Mulai: ' + waktu_mulai_text;
            
            // Set waktu selesai default dengan waktu saat ini
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            
            document.getElementById('waktu_selesai').value = `${year}-${month}-${day}T${hours}:${minutes}`;
            
            // Hitung biaya otomatis
            hitungBiayaOtomatis();
            
            // Buka modal
            document.getElementById('checkoutModal').style.display = 'block';
            
            // Start real-time update setiap detik (durasi terus bertambah otomatis)
            if (updateInterval) clearInterval(updateInterval);
            updateInterval = setInterval(function() {
                // Update durasi real-time setiap detik
                hitungBiayaOtomatis();
            }, 1000);
        }

        function closeCheckoutModal() {
            document.getElementById('checkoutModal').style.display = 'none';
            if (updateInterval) {
                clearInterval(updateInterval);
                updateInterval = null;
            }
        }
        
        // Menutup modal jika klik di luar
        document.getElementById('checkoutModal').onclick = function(e) {
            if (e.target === this) {
                closeCheckoutModal();
            }
        }

        // Fungsi untuk menghitung biaya otomatis (Real-time)
        function hitungBiayaOtomatis() {
            const waktu_selesai_input = document.getElementById('waktu_selesai');
            let waktu_selesai_value = waktu_selesai_input.value;
            
            // Jika input kosong atau tidak valid, gunakan waktu saat ini untuk real-time update
            if (!waktu_selesai_value) {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                waktu_selesai_value = `${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
            } else {
                // Jika user input ada, tambahkan detik saat ini untuk real-time update
                const now = new Date();
                const seconds = String(now.getSeconds()).padStart(2, '0');
                waktu_selesai_value = waktu_selesai_value + ':' + seconds;
            }
            
            if (!waktu_selesai_value || !waktu_mulai_modal) {
                document.getElementById('durasi_display').textContent = '-';
                document.getElementById('durasi_jam_display').textContent = '-';
                document.getElementById('total_biaya_display').textContent = '-';
                return;
            }

            try {
                const waktu_mulai = new Date(waktu_mulai_modal);
                const waktu_selesai = new Date(waktu_selesai_value);

                // Validasi: waktu selesai harus setelah waktu mulai
                if (waktu_selesai <= waktu_mulai) {
                    document.getElementById('durasi_display').textContent = 'Minimal 1 menit';
                    document.getElementById('durasi_jam_display').textContent = '1 Jam';
                    const total = harga_per_jam_modal;
                    document.getElementById('total_biaya_display').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
                    return;
                }

                // Hitung durasi dalam menit dengan akurasi detik
                const selisih_milidetik = waktu_selesai - waktu_mulai;
                const durasi_menit = selisih_milidetik / (1000 * 60);
                const durasi_menit_floor = Math.floor(durasi_menit);
                
                // Hitung durasi dalam jam, dibulatkan ke atas
                const durasi_jam_penuh = Math.ceil(durasi_menit_floor / 60);
                const total_biaya = durasi_jam_penuh * harga_per_jam_modal;

                // Format durasi dengan detail menit & detik
                const jam = Math.floor(durasi_menit_floor / 60);
                const menit = durasi_menit_floor % 60;
                const detik = Math.floor((selisih_milidetik % (60000)) / 1000);
                
                let durasi_text = '';
                if (jam > 0) {
                    durasi_text = jam + 'j ' + menit + 'm ' + detik + 'd';
                } else {
                    durasi_text = menit + 'm ' + detik + 'd';
                }
                
                document.getElementById('durasi_display').textContent = durasi_text;
                document.getElementById('durasi_jam_display').textContent = durasi_jam_penuh + ' Jam';
                document.getElementById('total_biaya_display').textContent = 'Rp ' + Math.round(total_biaya).toLocaleString('id-ID');
            } catch (e) {
                console.error('Error in hitungBiayaOtomatis:', e);
            }
        }
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            hitungEstimasiSelesai();
        });

        function hitungEstimasiSelesai() {
            const waktuMulaiInput = document.getElementById('waktu_mulai_input');
            const durasiSelect = document.getElementById('durasi_jam');
            const estimasiOutput = document.getElementById('estimasi_selesai');

            if (!waktuMulaiInput || !durasiSelect || !estimasiOutput) return;

            const waktuMulaiVal = waktuMulaiInput.value;
            const durasiJam = parseInt(durasiSelect.value);

            if (waktuMulaiVal && durasiJam) {
                const startDate = new Date(waktuMulaiVal);
                // Add duration in hours
                startDate.setHours(startDate.getHours() + durasiJam);

                // Format output
                const year = startDate.getFullYear();
                const month = String(startDate.getMonth() + 1).padStart(2, '0');
                const day = String(startDate.getDate()).padStart(2, '0');
                const hours = String(startDate.getHours()).padStart(2, '0');
                const minutes = String(startDate.getMinutes()).padStart(2, '0');

                estimasiOutput.value = `${day}/${month}/${year} ${hours}:${minutes}`;
            } else {
                estimasiOutput.value = '-';
            }
        }
    </script>
</body>
</html>