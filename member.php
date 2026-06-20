<?php
require_once 'config/config.php';
// Memastikan hanya user dengan role 'admin' yang bisa mengakses
requireRole(['admin']);

require_once 'models/Member.php';

$database = new Database();
$db = $database->getConnection();

$member = new Member($db);

// === LOGIKA PEMROSESAN FORM (Controller Logic) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? null;
    $member_id = sanitizeInput($_POST['id'] ?? null);
    $member_kode = sanitizeInput($_POST['kode_member'] ?? '');
    $result = null;

    // Set properti member untuk operasi yang akan datang
    $member->id = $member_id;
    $member->kode_member = $member_kode;
    $member->nama_member = sanitizeInput($_POST['nama_member'] ?? '');
    $member->alamat = sanitizeInput($_POST['alamat'] ?? '');
    $member->telepon = sanitizeInput($_POST['telepon'] ?? '');
    $member->email = sanitizeInput($_POST['email'] ?? '');
    $member->riwayat_kunjungan = sanitizeInput($_POST['riwayat_kunjungan'] ?? 0);
    $member->diskon_default = sanitizeInput($_POST['diskon_default'] ?? 0);

    // Variabel untuk mengecualikan ID saat update, atau null saat create
    $id_to_exclude = ($action == 'update') ? $member_id : null;

    if ($action) {

        // Cek input wajib (kode member)
        if (($action == 'create' || $action == 'update') && empty($member_kode)) {
            $_SESSION['feedback'] = ['type' => 'danger', 'message' => 'Kode member wajib diisi dan tidak boleh kosong!'];
        }

        // --- Pengecekan Duplikasi Preventif (Create dan Update) ---
        elseif ($action == 'create' || $action == 'update') {
            if ($member->kodeMemberExists($id_to_exclude)) {

                // KASUS ERROR DUPLIKASI: Tampilkan badge error
                $_SESSION['feedback'] = [
                    'type' => 'danger',
                    'message' => 'Kode Member <strong><span style="color: #c0392b;">' . htmlspecialchars($member_kode) . '</span></strong> sudah digunakan oleh member lain. Gagal menyimpan data.'
                ];
            } else {
                // Lanjutkan jika TIDAK ADA duplikasi
                switch ($action) {
                    case 'create':
                        $result = $member->create();
                        break;
                    case 'update':
                        $result = $member->update();
                        break;
                }

                // Simpan hasil operasi (success/error dari model)
                if ($result) {
                    $_SESSION['feedback'] = $result;
                }
            }
        }

        // Logika Delete
        elseif ($action == 'delete' && $member_id) {
            $member->id = $member_id;
            $result = $member->delete();
            if ($result) {
                $_SESSION['feedback'] = $result;
            }
        }
    }

    // Redirect untuk mencegah form resubmission dan menampilkan pesan
    header('Location: member.php');
    exit();
}
// === AKHIR LOGIKA CONTROLLER ===


// --- READ Data (View Logic) ---
$stmt = $member->readAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Member - <?php echo APP_NAME; ?></title>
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
                <img src="assets/img/iconmember.png" alt="Icon"> 
                <h1>Manajemen Member</h1>
            </div>

            <div class="content">

                <?php
                if (isset($_SESSION['feedback'])):
                    $feedback = $_SESSION['feedback'];
                    // Menentukan kelas alert berdasarkan status
                    $alert_class = ($feedback['type'] === 'success') ? 'alert-success' : 'alert-danger';
                ?>
                    <div class="alert <?php echo $alert_class; ?>">
                        <?php echo $feedback['message']; ?>
                    </div>
                <?php
                    // Hapus feedback setelah ditampilkan
                    unset($_SESSION['feedback']);
                endif;
                ?>
                <div class="form-container">
                    <h2>Tambah Member Baru</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="kode_member_new">Kode Member</label>
                                <input type="text" id="kode_member_new" name="kode_member" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_member">Nama Member</label>
                                <input type="text" id="nama_member" name="nama_member" required>
                            </div>
                            <div class="form-group">
                                <label for="telepon">Telepon</label>
                                <input type="text" id="telepon" name="telepon">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email">
                            </div>
                            <div class="form-group">
                                <label for="riwayat_kunjungan">Riwayat Kunjungan</label>
                                <input type="number" id="riwayat_kunjungan" name="riwayat_kunjungan" value="0">
                            </div>
                            <div class="form-group">
                                <label for="diskon_default">Diskon Default (%)</label>
                                <input type="number" step="0.01" id="diskon_default" name="diskon_default" value="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah Member</button>
                    </form>
                </div>

                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Member</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kode Member</th>
                                <th>Nama Member</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Kunjungan</th>
                                <th>Diskon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['kode_member'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_member'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['telepon'] ?? '-') ?: '-'; ?></td>
                                    <td><?php echo htmlspecialchars($row['email'] ?? '-') ?: '-'; ?></td>
                                    <td><?php echo htmlspecialchars($row['riwayat_kunjungan'] ?? '0') ?: '0'; ?></td>
                                    <td><?php echo htmlspecialchars($row['diskon_default'] ?? '0') ?: '0'; ?>%</td>
                                    <td>
                                        <button onclick="editMember(<?php echo htmlspecialchars(json_encode($row)); ?>)"
                                            class="btn btn-warning btn-sm">Edit</button>
                                        <button onclick="deleteMember(<?php echo $row['id'] ?? '0'; ?>)"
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
            <h2>Edit Member</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kode_member">Kode Member</label>
                        <input type="text" id="edit_kode_member" name="kode_member" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_nama_member">Nama Member</label>
                        <input type="text" id="edit_nama_member" name="nama_member" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_telepon">Telepon</label>
                        <input type="text" id="edit_telepon" name="telepon">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_email">Email</label>
                        <input type="email" id="edit_email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="edit_riwayat_kunjungan">Riwayat Kunjungan</label>
                        <input type="number" id="edit_riwayat_kunjungan" name="riwayat_kunjungan">
                    </div>
                    <div class="form-group">
                        <label for="edit_diskon_default">Diskon Default (%)</label>
                        <input type="number" step="0.01" id="edit_diskon_default" name="diskon_default">
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_alamat">Alamat</label>
                    <textarea id="edit_alamat" name="alamat" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editMember(data) {
            document.getElementById('edit_id').value = data.id || '';
            document.getElementById('edit_kode_member').value = data.kode_member || '';
            document.getElementById('edit_nama_member').value = data.nama_member || '';
            document.getElementById('edit_alamat').value = data.alamat || '';
            document.getElementById('edit_telepon').value = data.telepon || '';
            document.getElementById('edit_email').value = data.email || '';
            document.getElementById('edit_riwayat_kunjungan').value = data.riwayat_kunjungan || 0;
            document.getElementById('edit_diskon_default').value = data.diskon_default || 0;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteMember(id) {
            if (confirm('Apakah Anda yakin ingin menghapus member ini?')) {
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