<?php
// jadwal_kucing.php (Controller & View untuk Manajemen Jadwal Layanan Kucing)

// 1. Otorisasi dan Konfigurasi
require_once 'config/config.php';
require_once 'config/config.php'; 
// Akses diberikan kepada Admin dan Groomer/Staf Kesehatan
requireRole(['admin', 'groomer', 'kasir']); 

// 2. Loading Model dan Koneksi
require_once 'config/config.php'; // Pastikan db.php menginisialisasi $db
require_once 'models/JadwalKucing.php'; 
require_once 'models/Kucing.php'; // Diperlukan untuk dropdown Kucing

// Asumsi sanitizeInput() tersedia
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
}

global $db;
if (!isset($db)) {
    $database = new Database();
    $db = $database->getConnection();
}

$jadwal = new JadwalKucing($db); // Model Utama: Jadwal
$kucing_model = new Kucing($db); // Model Pendukung: Kucing
$list_kucing_stmt = $kucing_model->readAll(); // Ambil semua data kucing untuk dropdown

$message = '';
$message_type = '';
$editing_jadwal_id = null; 

// Opsi status dan layanan (Sesuai dengan enum di database)
$layanan_options = ['grooming' => 'Grooming', 'check_up' => 'Check-up', 'vaksin' => 'Vaksinasi', 'lainnya' => 'Lainnya'];
$status_options = ['scheduled' => 'Menunggu', 'completed' => 'Selesai', 'canceled' => 'Dibatalkan'];

// =========================================================
// 3. Logika CRUD Jadwal
// =========================================================
if ($_POST) {
    if (isset($_POST['action'])) {
        
        // Mapping input untuk Jadwal Kucing
        $jadwal->kucing_id = sanitizeInput($_POST['kucing_id']);
        $jadwal->jenis_layanan = sanitizeInput($_POST['jenis_layanan']);
        $jadwal->tanggal_waktu = sanitizeInput($_POST['tanggal_waktu']); 
        $jadwal->keterangan = sanitizeInput($_POST['keterangan']);
        $jadwal->status = sanitizeInput($_POST['status']);
        
        // Konversi format tanggal/waktu jika diperlukan (asumsi input datetime-local menghasilkan YYYY-MM-DDTHH:MM)
        // Jika DB menggunakan format YYYY-MM-DD HH:MM:SS, kita pastikan sudah sesuai.
        $jadwal->tanggal_waktu = str_replace('T', ' ', $jadwal->tanggal_waktu); 

        switch ($_POST['action']) {
            case 'create':
                if ($jadwal->create()) {
                    $message = 'Jadwal layanan berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan jadwal layanan!';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $jadwal->id = sanitizeInput($_POST['id']);
                if ($jadwal->update()) {
                    $message = 'Jadwal layanan berhasil diperbarui!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal memperbarui jadwal layanan!';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $jadwal->id = sanitizeInput($_POST['id']);
                if ($jadwal->delete()) {
                    $message = 'Jadwal layanan berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus jadwal layanan!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// =========================================================
// 4. TANGANI MODE EDIT VIA GET (Untuk persiapan data di Modal JS)
// =========================================================
$editing_jadwal_data = [];
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $jadwal->id = sanitizeInput($_GET['id']);
    if ($jadwal->readOne()) {
        // Ambil data jadwal yang akan diedit
        $editing_jadwal_data = [
            'id' => $jadwal->id,
            'kucing_id' => $jadwal->kucing_id,
            'jenis_layanan' => $jadwal->jenis_layanan,
            // Format untuk input datetime-local (YYYY-MM-DDTHH:MM)
            'tanggal_waktu' => str_replace(' ', 'T', substr($jadwal->tanggal_waktu, 0, 16)), 
            'keterangan' => $jadwal->keterangan,
            'status' => $jadwal->status
        ];
    }
}

// 5. Get all jadwal for table display
$stmt = $jadwal->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kucing - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/dynamic.php?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="main-container">
        <?php 
        // Pastikan $role terdefinisi sebelum memanggil sidebar
        $role = $_SESSION['user_role'] ?? 'guest'; 
        require_once 'sidebar.php'; ?>

        <main class="main-content">
            <!-- Page Header Banner -->
            <div class="page-header-banner">
                <img src="assets/img/iconjadwallayanankucing.png" alt="Icon"> 
                <h1>Jadwal Layanan Kucing</h1>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <h2>Tambah Jadwal Layanan</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="kucing_id">Kucing</label>
                                <select id="kucing_id" name="kucing_id" required>
                                    <option value="">-- Pilih Kucing --</option>
                                    <?php 
                                    // Ambil ulang data kucing untuk dropdown
                                    $list_kucing_stmt->execute();
                                    while ($kucing_row = $list_kucing_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $kucing_row['id']; ?>">
                                            <?php echo htmlspecialchars($kucing_row['nama']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="jenis_layanan">Jenis Layanan</label>
                                <select id="jenis_layanan" name="jenis_layanan" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    <?php foreach ($layanan_options as $key => $label): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="tanggal_waktu">Tanggal & Waktu</label>
                                <input type="datetime-local" id="tanggal_waktu" name="tanggal_waktu" required
                                       value="<?php echo date('Y-m-d') . 'T' . date('H:i'); ?>">
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <?php foreach ($status_options as $key => $label): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="3" placeholder="Catatan untuk layanan: lokasi, masalah, dll."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah Jadwal</button>
                    </form>
                </div>

                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Jadwal Layanan</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kucing</th>
                                <th>Layanan</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_kucing']); ?></td>
                                <td><?php echo htmlspecialchars($layanan_options[$row['jenis_layanan']] ?? $row['jenis_layanan']); ?></td>
                                <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_waktu'])); ?></td>
                                <td>
                                    <span class="badge status-<?php echo $row['status']; ?>">
                                        <?php echo htmlspecialchars($status_options[$row['status']] ?? $row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars(substr($row['keterangan'], 0, 40)); ?>...</td>
                                <td>
                                    <button onclick="editJadwal(<?php echo htmlspecialchars(json_encode($row)); ?>)" 
                                            class="btn btn-warning btn-sm">Edit</button>
                                    <button onclick="deleteJadwal(<?php echo $row['id']; ?>)" 
                                            class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 600px; max-height: 90%; overflow-y: auto;">
            <h2>Edit Jadwal Layanan</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kucing_id">Kucing</label>
                        <select id="edit_kucing_id" name="kucing_id" required>
                            <option value="">-- Pilih Kucing --</option>
                            <?php 
                            // Ambil ulang data kucing untuk modal edit
                            $list_kucing_stmt->execute();
                            while ($kucing_row = $list_kucing_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $kucing_row['id']; ?>">
                                    <?php echo htmlspecialchars($kucing_row['nama']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_jenis_layanan">Jenis Layanan</label>
                        <select id="edit_jenis_layanan" name="jenis_layanan" required>
                            <option value="">-- Pilih Layanan --</option>
                            <?php foreach ($layanan_options as $key => $label): ?>
                                <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_tanggal_waktu">Tanggal & Waktu</label>
                        <input type="datetime-local" id="edit_tanggal_waktu" name="tanggal_waktu" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_status">Status</label>
                        <select id="edit_status" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <?php foreach ($status_options as $key => $label): ?>
                                <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_keterangan">Keterangan</label>
                    <textarea id="edit_keterangan" name="keterangan" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Update Jadwal</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk mengkonversi format DATETIME DB (YYYY-MM-DD HH:MM:SS) ke format input datetime-local (YYYY-MM-DDTHH:MM)
        function formatDateTimeLocal(dateTimeStr) {
            // Memastikan hanya mengambil bagian tanggal dan jam (tanpa detik) dan mengganti spasi menjadi 'T'
            return dateTimeStr.substring(0, 16).replace(' ', 'T');
        }

        function editJadwal(data) {
            // Mapping data Jadwal ke Modal Edit
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_kucing_id').value = data.kucing_id;
            document.getElementById('edit_jenis_layanan').value = data.jenis_layanan;
            // Konversi string tanggal DB ke format yang dibutuhkan input datetime-local
            document.getElementById('edit_tanggal_waktu').value = formatDateTimeLocal(data.tanggal_waktu);
            document.getElementById('edit_keterangan').value = data.keterangan;
            document.getElementById('edit_status').value = data.status;
            
            // Tampilkan Modal
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteJadwal(id) {
            if (confirm('Apakah Anda yakin ingin menghapus jadwal layanan ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        document.getElementById('editModal').onclick = function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>