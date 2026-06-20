<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Produk.php';
require_once 'models/KategoriProduk.php';

$database = new Database();
$db = $database->getConnection();

$produk = new Produk($db);
$kategori = new KategoriProduk($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $produk->kode_produk = sanitizeInput($_POST['kode_produk']);
                $produk->nama_produk = sanitizeInput($_POST['nama_produk']);
                $produk->kategori_id = sanitizeInput($_POST['kategori_id']);
                $produk->satuan = sanitizeInput($_POST['satuan']);
                $produk->harga_beli = sanitizeInput($_POST['harga_beli']);
                $produk->harga_jual = sanitizeInput($_POST['harga_jual']);
                $produk->diskon_persen = sanitizeInput($_POST['diskon_persen'] ?? 0);
                $produk->stok = sanitizeInput($_POST['stok']);
                $produk->stok_minimum = sanitizeInput($_POST['stok_minimum']);
                $produk->deskripsi = sanitizeInput($_POST['deskripsi']);

                // Upload Image Logic
                $produk->gambar = '';
                if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                    $target_dir = "assets/uploads/produk/";
                    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
                    
                    $file_extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed)) {
                        $new_filename = uniqid() . '.' . $file_extension;
                        $target_file = $target_dir . $new_filename;
                        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                            $produk->gambar = $new_filename;
                        }
                    }
                }

                if ($produk->create()) {
                    $message = 'Data produk berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan data produk!';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $produk->id = sanitizeInput($_POST['id']);
                // Read existing to keep old image if not replaced
                $old_data = new Produk($db);
                $old_data->id = $produk->id;
                $old_data->readOne();
                
                $produk->kode_produk = sanitizeInput($_POST['kode_produk']);
                $produk->nama_produk = sanitizeInput($_POST['nama_produk']);
                $produk->kategori_id = sanitizeInput($_POST['kategori_id']);
                $produk->satuan = sanitizeInput($_POST['satuan']);
                $produk->harga_beli = sanitizeInput($_POST['harga_beli']);
                $produk->harga_jual = sanitizeInput($_POST['harga_jual']);
                $produk->diskon_persen = sanitizeInput($_POST['diskon_persen'] ?? 0);
                $produk->stok = sanitizeInput($_POST['stok']);
                $produk->stok_minimum = sanitizeInput($_POST['stok_minimum']);
                $produk->deskripsi = sanitizeInput($_POST['deskripsi']);

                // Upload Image Logic (Update)
                $produk->gambar = $old_data->gambar; // Default to old image
                if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                    $target_dir = "assets/uploads/produk/";
                    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
                    
                    $file_extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed)) {
                        $new_filename = uniqid() . '.' . $file_extension;
                        $target_file = $target_dir . $new_filename;
                        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                            $produk->gambar = $new_filename;
                            // Delete old image if exists
                            if (!empty($old_data->gambar) && file_exists($target_dir . $old_data->gambar)) {
                                unlink($target_dir . $old_data->gambar);
                            }
                        }
                    }
                }
                
                if ($produk->update()) {
                    $message = 'Data produk berhasil diperbarui!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal memperbarui data produk!';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $produk->id = sanitizeInput($_POST['id']);
                // Logic to delete image file on delete product could be added here
                if ($produk->delete()) {
                    $message = 'Data produk berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus data produk!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all produk
$stmt = $produk->readAll();

// Get all kategori for dropdown
$kategori_stmt = $kategori->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/dynamic.php?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php 
        $role = $_SESSION['user_role'];
        require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <!-- Page Header Banner -->
            <div class="page-header-banner">
                <img src="assets/img/iconproduk.png" alt="Icon"> 
                <h1>Data Produk</h1>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Add produk Form -->
                <div class="form-container">
                    <h2>Tambah produk Baru</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="kode_produk">Kode produk</label>
                                <input type="text" id="kode_produk" name="kode_produk" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_produk">Nama produk</label>
                                <input type="text" id="nama_produk" name="nama_produk" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="kategori_id">Kategori</label>
                                <select id="kategori_id" name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while ($row = $kategori_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_kategori']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="satuan">Satuan</label>
                                <input type="text" id="satuan" name="satuan" required placeholder="cth: tablet, botol, kapsul">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="gambar">Gambar Produk (Optional)</label>
                                <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="harga_beli">Harga Beli</label>
                                <input type="number" id="harga_beli" name="harga_beli" required min="0" step="100">
                            </div>
                            <div class="form-group">
                                <label for="harga_jual">Harga Jual</label>
                                <input type="number" id="harga_jual" name="harga_jual" required min="0" step="100">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="diskon">Diskon Default (Rp)</label>
                                <input type="number" id="diskon" name="diskon" min="0" step="100" value="0">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="stok">Stok</label>
                                <input type="number" id="stok" name="stok" required min="0">
                            </div>
                            <div class="form-group">
                                <label for="stok_minimum">Stok Minimum</label>
                                <input type="number" id="stok_minimum" name="stok_minimum" required min="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah produk</button>
                    </form>
                </div>

                <!-- Data produk Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar produk</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama produk</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Stok</th>
                                <th>Stok Min</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['kode_produk']; ?></td>
                                <td><?php echo $row['nama_produk']; ?></td>
                                <td><?php echo $row['nama_kategori']; ?></td>
                                <td><?php echo $row['satuan']; ?></td>
                                <td><?php echo formatCurrency($row['harga_beli']); ?></td>
                                <td><?php echo formatCurrency($row['harga_jual']); ?></td>
                                <td><?php echo formatCurrency($row['diskon'] ?? 0); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['stok'] <= $row['stok_minimum'] ? 'badge-danger' : 'badge-success'; ?>">
                                        <?php echo $row['stok']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['stok_minimum']; ?></td>
                                
                                <td>
                                    <button onclick="editproduk(<?php echo htmlspecialchars(json_encode($row)); ?>)" 
                                            class="btn btn-warning btn-sm">Edit</button>
                                    <button onclick="deleteproduk(<?php echo $row['id']; ?>)" 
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

    <!-- Edit Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 600px; max-height: 90%; overflow-y: auto;">
            <h2>Edit produk</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kode_produk">Kode produk</label>
                        <input type="text" id="edit_kode_produk" name="kode_produk" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_nama_produk">Nama produk</label>
                        <input type="text" id="edit_nama_produk" name="nama_produk" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kategori_id">Kategori</label>
                        <select id="edit_kategori_id" name="kategori_id" required>
                            <?php 
                            $kategori_stmt = $kategori->readAll();
                            while ($row = $kategori_stmt->fetch(PDO::FETCH_ASSOC)): 
                            ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_kategori']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_satuan">Satuan</label>
                        <input type="text" id="edit_satuan" name="satuan" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_harga_beli">Harga Beli</label>
                        <input type="number" id="edit_harga_beli" name="harga_beli" required min="0" step="100">
                    </div>
                    <div class="form-group">
                        <label for="edit_harga_jual">Harga Jual</label>
                        <input type="number" id="edit_harga_jual" name="harga_jual" required min="0" step="100">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_diskon">Diskon Default (Rp)</label>
                        <input type="number" id="edit_diskon" name="diskon" min="0" step="100" value="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_stok">Stok</label>
                        <input type="number" id="edit_stok" name="stok" required min="0">
                    </div>
                    <div class="form-group">
                        <label for="edit_stok_minimum">Stok Minimum</label>
                        <input type="number" id="edit_stok_minimum" name="stok_minimum" required min="0">
                    </div>
                </div>

               

                <div class="form-group">
                    <label for="edit_deskripsi">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editproduk(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_kode_produk').value = data.kode_produk;
            document.getElementById('edit_nama_produk').value = data.nama_produk;
            document.getElementById('edit_kategori_id').value = data.kategori_id;
            document.getElementById('edit_satuan').value = data.satuan;
            document.getElementById('edit_harga_beli').value = data.harga_beli;
            document.getElementById('edit_harga_jual').value = data.harga_jual;
            document.getElementById('edit_diskon').value = data.diskon || 0;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('edit_stok_minimum').value = data.stok_minimum;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteproduk(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data produk ini?')) {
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
