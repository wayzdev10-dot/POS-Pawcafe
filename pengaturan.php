<?php
require_once 'config/config.php';
requireRole(['admin']);

require_once 'models/Pengaturan.php';

$database = new Database();
$db = $database->getConnection();

$pengaturan = new Pengaturan($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update') {
    $settings = [
        'nama_toko' => sanitizeInput($_POST['nama_toko'] ?? ''),
        'alamat_toko' => sanitizeInput($_POST['alamat_toko'] ?? ''),
        'telepon_toko' => sanitizeInput($_POST['telepon_toko'] ?? ''),
        'email_toko' => sanitizeInput($_POST['email_toko'] ?? ''),
        'ppn_persen' => sanitizeInput($_POST['ppn_persen'] ?? '10'),
        'footer_struk' => sanitizeInput($_POST['footer_struk'] ?? ''),
        'warna_primary' => sanitizeInput($_POST['warna_primary'] ?? '#FFC3E2'),
        'warna_secondary' => sanitizeInput($_POST['warna_secondary'] ?? '#A6765A'),
        'warna_sidebar' => sanitizeInput($_POST['warna_sidebar'] ?? '#F3E8D7'),
        'warna_sidebar_header' => sanitizeInput($_POST['warna_sidebar_header'] ?? '#A6765A'),
        'warna_success' => sanitizeInput($_POST['warna_success'] ?? '#27ae60'),
        'warna_danger' => sanitizeInput($_POST['warna_danger'] ?? '#e74c3c'),
        'warna_warning' => sanitizeInput($_POST['warna_warning'] ?? '#f39c12'),
        'warna_info' => sanitizeInput($_POST['warna_info'] ?? '#FFC3E2')
    ];
    
    if ($pengaturan->updateAll($settings)) {
        $message = 'Pengaturan berhasil diperbarui!';
        $message_type = 'success';
    } else {
        $message = 'Gagal memperbarui pengaturan!';
        $message_type = 'error';
    }
}

// Get all settings
$settings = $pengaturan->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Aplikasi - <?php echo APP_NAME; ?></title>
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
                <img src="assets/img/iconpengaturan.png" alt="Icon"> 
                <h1>Pengaturan Aplikasi</h1>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Pengaturan Form -->
                <div class="form-container">
                    <h2>Pengaturan Umum</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="update">
                        
                        <div class="form-group">
                            <label for="nama_toko">Nama Toko</label>
                            <input type="text" id="nama_toko" name="nama_toko" 
                                   value="<?php echo htmlspecialchars($settings['nama_toko'] ?? APP_NAME); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat_toko">Alamat Toko</label>
                            <textarea id="alamat_toko" name="alamat_toko" rows="3"><?php echo htmlspecialchars($settings['alamat_toko'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="telepon_toko">Telepon</label>
                                <input type="text" id="telepon_toko" name="telepon_toko" 
                                       value="<?php echo htmlspecialchars($settings['telepon_toko'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email_toko">Email</label>
                                <input type="email" id="email_toko" name="email_toko" 
                                       value="<?php echo htmlspecialchars($settings['email_toko'] ?? ''); ?>">
                            </div>
                        </div>

                        <hr style="margin: 30px 0; border: none; border-top: 2px solid #e1e1e1;">

                        <h3 style="margin-bottom: 20px;">Pengaturan Pajak</h3>
                        
                        <div class="form-group">
                            <label for="ppn_persen">PPN (%)</label>
                            <input type="number" id="ppn_persen" name="ppn_persen" 
                                   value="<?php echo htmlspecialchars($settings['ppn_persen'] ?? '10'); ?>" 
                                   min="0" max="100" step="0.1" required>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Persentase Pajak Pertambahan Nilai (PPN) yang akan diterapkan pada setiap transaksi penjualan
                            </small>
                        </div>

                        <hr style="margin: 30px 0; border: none; border-top: 2px solid #e1e1e1;">

                        <h3 style="margin-bottom: 20px;">Pengaturan Struk</h3>
                        
                        <div class="form-group">
                            <label for="footer_struk">Footer Struk</label>
                            <textarea id="footer_struk" name="footer_struk" rows="3" 
                                      placeholder="Contoh: Terima kasih atas kunjungan Anda!"><?php echo htmlspecialchars($settings['footer_struk'] ?? 'Terima kasih atas kunjungan Anda!'); ?></textarea>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Teks yang akan ditampilkan di bagian bawah struk
                            </small>
                        </div>

                        <hr style="margin: 30px 0; border: none; border-top: 2px solid #e1e1e1;">

                        <h3 style="margin-bottom: 20px;">Pengaturan Warna Tema</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="warna_primary">Warna Primary</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_primary" name="warna_primary" 
                                           value="<?php echo htmlspecialchars($settings['warna_primary'] ?? '#A6765A'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_primary" 
                                           value="<?php echo htmlspecialchars($settings['warna_primary'] ?? '#A6765A'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                                <small style="color: #666; display: block; margin-top: 5px;">
                                    Warna utama untuk tombol, link, dan elemen aktif
                                </small>
                            </div>
                            <div class="form-group">
                                <label for="warna_secondary">Warna Secondary</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_secondary" name="warna_secondary" 
                                           value="<?php echo htmlspecialchars($settings['warna_secondary'] ?? '#FFC3E2'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_secondary" 
                                           value="<?php echo htmlspecialchars($settings['warna_secondary'] ?? '#FFC3E2'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                                <small style="color: #666; display: block; margin-top: 5px;">
                                    Warna sekunder untuk gradient dan accent
                                </small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="warna_sidebar">Warna Sidebar</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_sidebar" name="warna_sidebar" 
                                           value="<?php echo htmlspecialchars($settings['warna_sidebar'] ?? '#F3E8D7'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_sidebar" 
                                           value="<?php echo htmlspecialchars($settings['warna_sidebar'] ?? '#F3E8D7'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="warna_sidebar_header">Warna Header Sidebar</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_sidebar_header" name="warna_sidebar_header" 
                                           value="<?php echo htmlspecialchars($settings['warna_sidebar_header'] ?? '#A6765A'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_sidebar_header" 
                                           value="<?php echo htmlspecialchars($settings['warna_sidebar_header'] ?? '#A6765A'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="warna_success">Warna Success</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_success" name="warna_success" 
                                           value="<?php echo htmlspecialchars($settings['warna_success'] ?? '#27ae60'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_success" 
                                           value="<?php echo htmlspecialchars($settings['warna_success'] ?? '#27ae60'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="warna_danger">Warna Danger</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_danger" name="warna_danger" 
                                           value="<?php echo htmlspecialchars($settings['warna_danger'] ?? '#e74c3c'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_danger" 
                                           value="<?php echo htmlspecialchars($settings['warna_danger'] ?? '#e74c3c'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="warna_warning">Warna Warning</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_warning" name="warna_warning" 
                                           value="<?php echo htmlspecialchars($settings['warna_warning'] ?? '#f39c12'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_warning" 
                                           value="<?php echo htmlspecialchars($settings['warna_warning'] ?? '#f39c12'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="warna_info">Warna Info</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="color" id="warna_info" name="warna_info" 
                                           value="<?php echo htmlspecialchars($settings['warna_info'] ?? '#FFC3E2'); ?>" 
                                           style="width: 80px; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                                    <input type="text" class="warna-text-input" data-color-id="warna_info" 
                                           value="<?php echo htmlspecialchars($settings['warna_info'] ?? '#FFC3E2'); ?>" 
                                           style="flex: 1; padding: 10px; border: 2px solid #e1e1e1; border-radius: 5px;">
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                            <strong>Tips:</strong> Gunakan color picker untuk memilih warna atau masukkan kode hex (contoh: #667eea). 
                            Perubahan warna akan langsung diterapkan setelah menyimpan.
                        </div>

                        <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Sync color picker dengan text input
        document.querySelectorAll('input[type="color"]').forEach(colorInput => {
            colorInput.addEventListener('input', function() {
                const textInput = this.parentElement.querySelector('input[type="text"]');
                if (textInput) {
                    textInput.value = this.value;
                }
            });
        });

        // Sync text input dengan color picker
        document.querySelectorAll('.warna-text-input').forEach(textInput => {
            textInput.addEventListener('input', function() {
                const colorId = this.getAttribute('data-color-id');
                const colorInput = document.getElementById(colorId);
                if (colorInput && /^#[0-9A-F]{6}$/i.test(this.value)) {
                    colorInput.value = this.value;
                }
            });
        });

        // Force cache bust on form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            // Add timestamp to force refresh
            const link = document.querySelector('link[href*="dynamic.php"]');
            if (link) {
                link.href = link.href.split('?')[0] + '?t=' + new Date().getTime();
            }
        });
    </script>
</body>
</html>

