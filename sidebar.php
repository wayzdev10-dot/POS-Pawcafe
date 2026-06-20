<?php
if (!defined('APP_NAME')) {
    define('APP_NAME', 'POS PawCats'); 
}

// Memastikan $role selalu memiliki nilai
$role = $role ?? 'guest'; 
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar">
    <div class="sidebar-header">
        <div style="text-align: center; padding-bottom: 20px;">
            <img src="assets/img/sidebar.png" alt="POS Paw Cafe" style="max-width: 150px; height: 100px;">
        </div>
    </div>
    
    <div class="sidebar-nav-container">
        <!-- Dashboard selalu terlihat -->
        <a href="dashboard.php" class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
            <img src="assets/img/dashboard.png" class="nav-icon" alt="Icon"> Dashboard
        </a>

        <!-- Section: TRANSAKSI -->
        <div class="sidebar-section-title">TRANSAKSI</div>
        
        <?php if ($role === 'admin' || $role === 'kasir'): ?>
        <a href="penjualan.php" class="nav-link <?php echo ($current_page === 'penjualan.php') ? 'active' : ''; ?>">
            <img src="assets/img/penjualan.png" class="nav-icon" alt="Icon"> Penjualan
        </a>
        <a href="laporan_penjualan.php" class="nav-link <?php echo ($current_page === 'laporan_penjualan.php') ? 'active' : ''; ?>">
            <img src="assets/img/laporanpenjualan.png" class="nav-icon" alt="Icon"> Laporan Penjualan
        </a>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'kasir' || $role === 'gudang'): ?>
        <a href="pembelian.php" class="nav-link <?php echo ($current_page === 'pembelian.php') ? 'active' : ''; ?>">
            <img src="assets/img/pembelian.png" class="nav-icon" alt="Icon"> Pembelian
        </a>
        <a href="laporan_pembelian.php" class="nav-link <?php echo ($current_page === 'laporan_pembelian.php') ? 'active' : ''; ?>">
            <img src="assets/img/laporanpembelian.png" class="nav-icon" alt="Icon"> Laporan Pembelian
        </a>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'kasir' || $role === 'groomer'): ?>
        <a href="booking_ruangan.php" class="nav-link <?php echo ($current_page === 'booking_ruangan.php') ? 'active' : ''; ?>">
            <img src="assets/img/bookingruangan.png" class="nav-icon" alt="Icon"> Booking Ruangan
        </a>
        <a href="jadwal_kucing.php" class="nav-link <?php echo ($current_page === 'jadwal_kucing.php') ? 'active' : ''; ?>">
            <img src="assets/img/jadwallayanankucing.png" class="nav-icon" alt="Icon"> Jadwal Layanan Kucing
        </a>
        <a href="laporan_layanan.php" class="nav-link <?php echo ($current_page === 'laporan_layanan.php') ? 'active' : ''; ?>">
            <img src="assets/img/laporanlayanankucing.png" class="nav-icon" alt="Icon"> Laporan Layanan Kucing
        </a>
        <?php endif; ?>

        <!-- Section: INVENTORI -->
        <div class="sidebar-section-title">INVENTORI</div>

        <?php if ($role === 'admin' || $role === 'gudang'): ?>
        <a href="produk.php" class="nav-link <?php echo ($current_page === 'produk.php') ? 'active' : ''; ?>">
            <img src="assets/img/produk.png" class="nav-icon" alt="Icon"> Produk
        </a>
        <a href="kategori_produk.php" class="nav-link <?php echo ($current_page === 'kategori_produk.php') ? 'active' : ''; ?>">
            <img src="assets/img/kategoriproduk.png" class="nav-icon" alt="Icon"> Kategori Produk
        </a>
        <?php endif; ?>
        
        <?php if ($role === 'admin' || $role === 'gudang'): ?>
        <a href="vendor.php" class="nav-link <?php echo ($current_page === 'vendor.php') ? 'active' : ''; ?>">
            <img src="assets/img/vendor.png" class="nav-icon" alt="Icon"> Vendor
        </a>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'groomer'): ?>
        <a href="kucing.php" class="nav-link <?php echo ($current_page === 'kucing.php') ? 'active' : ''; ?>">
            <img src="assets/img/datakucing.png" class="nav-icon" alt="Icon"> Data Kucing
        </a>
        <?php endif; ?>

        <!-- Section: ADMIN -->
        <?php if ($role === 'admin'): ?>
        <div class="sidebar-section-title">ADMIN</div>
        
        <a href="member.php" class="nav-link <?php echo ($current_page === 'member.php') ? 'active' : ''; ?>">
            <img src="assets/img/member.png" class="nav-icon" alt="Icon"> Member
        </a>
        <a href="users.php" class="nav-link <?php echo ($current_page === 'users.php') ? 'active' : ''; ?>">
            <img src="assets/img/manajemenuser.png" class="nav-icon" alt="Icon"> Manajemen User
        </a>
        <a href="pengaturan.php" class="nav-link <?php echo ($current_page === 'pengaturan.php') ? 'active' : ''; ?>">
            <img src="assets/img/pengaturan.png" class="nav-icon" alt="Icon"> Pengaturan
        </a>
        <?php endif; ?>

        <!-- Section: AKUN -->
        <div class="sidebar-section-title">AKUN</div>
        
        <a href="logout.php" class="nav-link" style="border: 1px solid red; color: red; ">
            <img src="assets/img/logout.png" class="nav-icon" alt="Icon"> Logout
        </a>
    </div>
</nav>