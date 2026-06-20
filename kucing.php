<?php
// kucing.php (Controller & View untuk Manajemen Kucing)

require_once 'config/config.php';
requireRole(['admin', 'groomer']); 

// Hanya membutuhkan Model Kucing, Model Kategori Produk dihapus
require_once 'models/Kucing.php';
// Asumsi fungsi sanitizeInput() dan formatCurrency() tersedia secara global

// Inisialisasi Database dan Model
// Asumsi $database, $db sudah didefinisikan di header.php atau config/db.php sudah di-include
global $db; 
if (!isset($db)) {
    require_once 'config/config.php';
    $database = new Database();
    $db = $database->getConnection();
}


$kucing = new Kucing($db); // Ganti dari $produk

$message = '';
$message_type = '';
$editing_kucing_id = null; // Digunakan untuk menandai mode edit

// =========================================================
// Handle form submission (CRUD)
// =========================================================
if ($_POST) {
    if (isset($_POST['action'])) {
        
        // Mapping input untuk Kucing
        $kucing->nama = sanitizeInput($_POST['nama']);
        $kucing->ras = sanitizeInput($_POST['ras']);
        $kucing->umur = sanitizeInput($_POST['umur']);
        $kucing->status = sanitizeInput($_POST['status']);
        $kucing->kesehatan_status = sanitizeInput($_POST['kesehatan_status']);
        $kucing->tanggal_adopsi = sanitizeInput($_POST['tanggal_adopsi']);
        // Kolom lain (stok, harga, expired) DIBUANG

        switch ($_POST['action']) {
            case 'create':
                if ($kucing->create()) {
                    $message = 'Data kucing ' . $kucing->nama . ' berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan data kucing!';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $kucing->id = sanitizeInput($_POST['id']);
                if ($kucing->update()) {
                    $message = 'Data kucing ' . $kucing->nama . ' berhasil diperbarui!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal memperbarui data kucing!';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $kucing->id = sanitizeInput($_POST['id']);
                if ($kucing->delete()) {
                    $message = 'Data kucing berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus data kucing!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// =========================================================
// TANGANI MODE EDIT VIA GET
// =========================================================
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $kucing->id = sanitizeInput($_GET['id']);
    if ($kucing->readOne()) {
        // Ambil data kucing yang akan diedit untuk ditampilkan di form (jika tidak pakai modal)
        $editing_kucing_data = [
            'id' => $kucing->id,
            'nama' => $kucing->nama,
            'ras' => $kucing->ras,
            'umur' => $kucing->umur,
            'status' => $kucing->status,
            'kesehatan_status' => $kucing->kesehatan_status,
            'tanggal_adopsi' => $kucing->tanggal_adopsi
        ];
    }
    // Note: Karena menggunakan modal, data akan dipassing via JS
}


// Get all kucing for table display
$stmt = $kucing->readAll();

// Get all status options (hardcoded, bisa diambil dari DB jika ada tabel master status)
$status_options = ['tersedia', 'bermain', 'istirahat', 'sakit', 'diadopsi'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kucing - <?php echo APP_NAME; ?></title>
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
                <img src="assets/img/icondatakucing.png" alt="Icon"> 
                <h1>Data Kucing</h1>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <h2>Tambah Kucing Baru</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Kucing</label>
                                <input type="text" id="nama" name="nama" required>
                            </div>
                            <div class="form-group">
                                <label for="ras">Ras</label>
                                <input type="text" id="ras" name="ras" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="umur">Umur (Bulan/Tahun)</label>
                                <input type="number" id="umur" name="umur" required min="1">
                            </div>
                            <div class="form-group">
                                <label for="status">Status Saat Ini</label>
                                <select id="status" name="status" required>
                                    <?php foreach ($status_options as $s): ?>
                                        <option value="<?php echo $s; ?>"><?php echo ucfirst($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="tanggal_adopsi">Tanggal Adopsi/Kedatangan</label>
                                <input type="date" id="tanggal_adopsi" name="tanggal_adopsi" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="kesehatan_status">Status Kesehatan (Catatan)</label>
                            <textarea id="kesehatan_status" name="kesehatan_status" rows="3" placeholder="Catatan vaksin, riwayat sakit, dll."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah Kucing</button>
                    </form>
                </div>

                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Kucing</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Ras</th>
                                <th>Umur</th>
                                <th>Status</th>
                                <th>Status Kesehatan</th>
                                <th>Tgl. Adopsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['nama']; ?></td>
                                <td><?php echo $row['ras']; ?></td>
                                <td><?php echo $row['umur']; ?></td>
                                <td>
                                    <span class="badge status-<?php echo $row['status']; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars(substr($row['kesehatan_status'], 0, 40)); ?>...</td>
                                <td><?php echo $row['tanggal_adopsi']; ?></td>
                                <td>
                                    <button onclick="editKucing(<?php echo htmlspecialchars(json_encode($row)); ?>)" 
                                            class="btn btn-warning btn-sm">Edit</button>
                                    <button onclick="deleteKucing(<?php echo $row['id']; ?>)" 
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
            <h2>Edit Data Kucing</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_nama">Nama Kucing</label>
                        <input type="text" id="edit_nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_ras">Ras</label>
                        <input type="text" id="edit_ras" name="ras" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_umur">Umur (Bulan/Tahun)</label>
                        <input type="number" id="edit_umur" name="umur" required min="1">
                    </div>
                    <div class="form-group">
                        <label for="edit_status">Status Saat Ini</label>
                        <select id="edit_status" name="status" required>
                            <?php foreach ($status_options as $s): ?>
                                <option value="<?php echo $s; ?>"><?php echo ucfirst($s); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_tanggal_adopsi">Tanggal Adopsi/Kedatangan</label>
                        <input type="date" id="edit_tanggal_adopsi" name="tanggal_adopsi">
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_kesehatan_status">Status Kesehatan (Catatan)</label>
                    <textarea id="edit_kesehatan_status" name="kesehatan_status" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editKucing(data) {
            // Mapping data Kucing ke Modal Edit
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_ras').value = data.ras;
            document.getElementById('edit_umur').value = data.umur;
            document.getElementById('edit_status').value = data.status;
            document.getElementById('edit_kesehatan_status').value = data.kesehatan_status;
            document.getElementById('edit_tanggal_adopsi').value = data.tanggal_adopsi;
            
            // Tampilkan Modal
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteKucing(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data kucing ini?')) {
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