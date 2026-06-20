<?php
require_once 'config/config.php';
requireRole(['admin', 'kasir']);

require_once 'models/Produk.php';
require_once 'models/Penjualan.php';
require_once 'models/Member.php';
require_once 'models/Pengaturan.php';

$database = new Database();
$db = $database->getConnection();

$produk = new Produk($db);
$penjualan = new Penjualan($db);
$member = new Member($db);
$pengaturan = new Pengaturan($db);

$ppn_persen = floatval($pengaturan->get('ppn_persen') ?? 10);

$message = '';
$message_type = '';

if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    switch ($_GET['action']) {
        case 'count_produk':
            $stmt = $db->query("SELECT COUNT(*) FROM produk WHERE stok > 0");
            echo json_encode(['count' => $stmt->fetchColumn()]);
            exit;
        case 'search_produk':
            $keyword = $_GET['keyword'] ?? '';
            // Ambil info produk + kategori
            // Asumsi: tabel kategori_produk memiliki 'jenis' (contoh: 'Produk_Kucing', 'Cafe') dan 'nama_kategori'
            $sql = "SELECT p.*, k.nama_kategori, k.jenis 
                    FROM produk p 
                    LEFT JOIN kategori_produk k ON p.kategori_id = k.id 
                    WHERE (p.nama_produk LIKE :k OR p.kode_produk LIKE :k)
                    AND p.stok > 0
                    ORDER BY p.nama_produk ASC LIMIT 100";
            $stmt = $db->prepare($sql);
            $stmt->execute([':k' => "%$keyword%"]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            exit;
    }
}

// Transaction Handling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'process_transaction') {
     try {
        $db->beginTransaction();
        
        $penjualan->no_transaksi = $penjualan->generateNoTransaksi();
        $penjualan->user_id = $_SESSION['user_id'];
        $penjualan->member_id = !empty($_POST['member_id']) ? sanitizeInput($_POST['member_id']) : null;
        $penjualan->diskon_transaksi = sanitizeInput($_POST['diskon_transaksi']);
        $penjualan->ppn = sanitizeInput($_POST['ppn']);
        $penjualan->total_harga = sanitizeInput($_POST['total_harga']);
        $penjualan->total_bayar = sanitizeInput($_POST['total_bayar']);
        $penjualan->kembalian = sanitizeInput($_POST['kembalian']);
        $penjualan->metode_bayar = sanitizeInput($_POST['metode_bayar']);
        $penjualan->note = !empty($_POST['note']) ? sanitizeInput($_POST['note']) : null;
        
        if (!$penjualan->create()) throw new Exception('Gagal membuat transaksi');
        
        $penjualan_id = $db->lastInsertId();
        $items = json_decode($_POST['items'], true);
        
        foreach ($items as $item) {
            $query = "INSERT INTO detail_penjualan (penjualan_id, produk_id, jumlah, harga_satuan, diskon_persen, subtotal) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->execute([$penjualan_id, $item['id'], $item['quantity'], $item['price'], 0, $item['subtotal']]);
            $produk->updateStok($item['id'], -$item['quantity']);
        }
        
        $db->commit();
        header('Location: struk.php?id=' . $penjualan_id);
        exit();
    } catch (Exception $e) {
        $db->rollBack();
        echo "Error: " . $e->getMessage();
    }
}

$member_stmt = $member->readAll();
$member_stmt->execute();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>

        /* Layout */
        .pos-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 25px;
            align-items: start;
        }

        /* Search */
        .search-container { margin-bottom: 20px; }
        .search-input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 25px;
            border: 1px solid #E0E0E0;
            font-family: 'Quicksand', sans-serif;
            font-size: 14px;
            background: white;
        }

        /* Filter Row */
        .filter-row {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }
        
        /* Dropdown */
        .dropdown { position: relative; display: inline-block; }
        .menu-cafe-btn {
            background: #F3E8D7;
            padding: 10px 25px;
            border-radius: 20px;
            border: none;
            font-weight: 700;
            color: #5C4B43;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .menu-cafe-btn:hover { background: #EAD0B3; }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            z-index: 10;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #F0F0F0;
            margin-top: 5px;
        }
        .dropdown-content button {
            color: #3E3028;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            width: 100%;
            text-align: left;
            border: none;
            background: transparent;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Quicksand', sans-serif;
        }
        .dropdown-content button:hover { background-color: #FFF5F5; }
        .show { display: block; }

        /* Filter Tabs */
        .legend-item {
            display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #5C4B43;
            cursor: pointer; padding: 5px 12px; border-radius: 15px; transition: 0.2s; user-select: none; border: 1px solid transparent;
        }
        .legend-item:hover { background: #FFF; }
        .legend-item.active { background: #FFF; border-color: #F3E8D7; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; }
        .dot-brown { background: #8D6E63; }
        .dot-beige { background: #F3E8D7; }

        /* Grid */
        .product-wrapper-card {
            background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%; display: flex; flex-direction: column;
        }

        .product-grid-custom {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* Default 2 columns */
            gap: 15px;
            overflow-y: auto;
            padding-right: 5px;
            padding-bottom: 5px;
        }
        .product-card-custom {
            background: white; border-radius: 15px; padding: 15px; display: flex; align-items: center; gap: 15px;
            border: 1px solid #F0F0F0; transition: all 0.2s; position: relative;
        }
        .product-card-custom:hover { border-color: #FFDFDF; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        .pc-info { flex: 1; }
        .pc-name { font-weight: 700; color: #3E3028; font-size: 13px; margin-bottom: 4px; }
        .pc-price { font-weight: 700; color: #000000; font-size: 14px; margin-bottom: 4px; text-shadow: 0.5px 0 0.5px #000; }


        .pc-stock { font-size: 11px; color: #999; margin-bottom: 8px; }

        .btn-tambah {
            background: #FFDFDF; color: white; border: none; padding: 6px 0; border-radius: 8px; font-size: 12px; font-weight: 700;
            cursor: pointer; width: 100%;
        }
        .btn-tambah:hover { background: #FFDFDF; }
        
        .qty-counter {
            display: flex; align-items: center; justify-content: space-between; background: white; border: 1px solid #FFDFDF;
            border-radius: 8px; padding: 4px 8px; width: 100%;
        }
        .qty-btn { background: transparent; border: none; color: #3E3028; font-weight: bold; width: 24px; cursor: pointer; }
        .qty-val { font-size: 12px; font-weight: bold; }

        /* Cart */
        .cart-panel { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .cart-title { font-size: 16px; font-weight: 700; margin-bottom: 20px; color: #3E3028; }
        .cart-list-item { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #3E3028; font-weight: 600; }
        .divider { height: 1px; background: #F0F0F0; margin: 15px 0; }
        .summary-row-c { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; color: #666; font-weight: 600; }

        .total-row { display: flex; justify-content: space-between; margin-top: 15px; margin-bottom: 20px; font-weight: 700; font-size: 20px; color: #000000; text-shadow: 0.5px 0 0.5px #000; }


        .form-label { display: block; font-size: 12px; color: #999; margin-bottom: 5px; margin-top: 15px; }
        .c-input { width: 100%; padding: 12px; border: 1px solid #E0E0E0; border-radius: 15px; font-size: 13px; font-family: 'Quicksand', sans-serif; color: #3E3028; font-weight: 600; background: white; }
        .c-input:focus { outline: none; border-color: #FFDFDF; }
        .btn-proses { margin-top: 25px; width: 100%; background: #A6765A; color: white; border: none; padding: 15px; border-radius: 15px; font-weight: 700; font-size: 14px; cursor: pointer; box-shadow: 0 4px 6px rgba(166, 118, 90, 0.2); transition: all 0.3s; }
        .btn-proses:disabled { background: #D7CCC8; box-shadow: none; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="main-container">
        <?php 
        $role = $_SESSION['user_role'];
        require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <!-- Page Header Banner -->
            <div class="page-header-banner">
                <img src="assets/img/iconpenjualan.png" alt="Icon"> 
                <h1>Penjualan</h1>
            </div>

            <div class="content">



            <div class="pos-layout">
                <div class="left-panel">
                    <div class="product-wrapper-card">
                        <div class="search-container">
                            <input type="text" id="searchInput" class="search-input" placeholder="Cari Produk..." onkeyup="filterProducts()">
                        </div>

                        <div class="filter-row">
                            <!-- Dropdown -->
                            <div class="dropdown">
                                <button onclick="toggleDropdown()" class="menu-cafe-btn" id="btnMenuCafe">
                                    Menu Cafe ▾
                                </button>
                                <div id="myDropdown" class="dropdown-content">
                                    <button onclick="setTargetFilter('all')">Semua</button>
                                    <button onclick="setTargetFilter('manusia')">Menu Manusia</button>
                                    <button onclick="setTargetFilter('kucing')">Menu Kucing</button>
                                </div>
                            </div>

                            <!-- Filter Tabs -->
                            <div class="legend-item" id="filterMinuman" onclick="toggleTypeFilter('minuman')">
                                <span class="dot dot-brown"></span> Minuman
                            </div>
                            <div class="legend-item" id="filterMakanan" onclick="toggleTypeFilter('makanan')">
                                <span class="dot dot-beige"></span> Makanan
                            </div>
                        </div>

                        <div class="product-grid-custom" id="productGrid">
                            <!-- Loaded by JS -->
                        </div>
                    </div>
                </div>

                <div class="cart-panel">
                    <div class="cart-title">Keranjang Belanja</div>
                    <div id="cartList"></div>
                    <div class="divider"></div>
                    <div class="summary-row-c"><span>Subtotal:</span><span id="txt-subtotal">Rp 0</span></div>
                    <div class="summary-row-c"><span>Diskon:</span><span id="txt-diskon">Rp 0</span></div>
                    <div class="summary-row-c"><span>Ppn(<?php echo $ppn_persen; ?>%):</span><span id="txt-ppn">Rp 0</span></div>
                    <div class="total-row"><span>Total:</span><span id="txt-total">Rp 0</span></div>
                    
                    <label class="form-label">Member</label>
                    <select id="inpMember" class="c-input">
                        <option value="">Pilih Member ▾</option>
                        <?php while ($row = $member_stmt->fetch(PDO::FETCH_ASSOC)): ?><option value="<?php echo $row['id']; ?>"><?php echo $row['nama_member']; ?></option><?php endwhile; ?>
                    </select>

                    <label class="form-label">Diskon (Rp)</label>
                    <input type="number" id="inpDiskon" class="c-input" value="0" onkeyup="updateCalc()" onchange="updateCalc()">
                    
                    <label class="form-label">Bayar (Rp)</label>
                    <div style="margin-top:5px;"><input type="number" id="inpBayar" class="c-input" placeholder="0" onkeyup="updateCalc()" oninput="updateCalc()" onchange="updateCalc()"></div>
                    <div class="kembalian-row" style="margin-top:15px; font-weight:600; color:#3E3028;">Kembalian: <span id="txt-kembalian" style="float: right;">Rp 0</span></div>
                    
                    <label class="form-label">Metode Pembayaran</label>
                    <select id="inpMetode" class="c-input">
                        <option value="TUNAI">CASH ▾</option>
                        <option value="QRIS">QRIS</option>
                        <option value="DEBIT">DEBIT</option>
                    </select>
                    
                    <div style="margin-top:15px;"><input type="text" id="inpCatatan" class="c-input" placeholder="Catatan (Opsional)"></div>
                    <button class="btn-proses" id="btnProcess" onclick="submitTransaction()" disabled>Proses Transaksi</button>
                </div>
            </div>

        </main>
    </div>

    <div id="paymentModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
        <div style="background:white; padding:30px; border-radius:15px; text-align:center; max-width:400px; width:90%; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <h2 style="color:#4A3B32; margin-top:0; font-family:'Quicksand', sans-serif;">Konfirmasi Pembayaran</h2>
            <div id="paymentContent" style="margin:20px 0;"></div>
            <div style="display:flex; justify-content:center; gap:10px;">
                <button onclick="closePaymentModal()" style="background:#e74c3c; color:white; border:none; padding:12px 24px; border-radius:12px; font-weight:bold; cursor:pointer; font-family:'Quicksand', sans-serif;">Batal</button>
                <button onclick="processTransaction()" style="background:#A6765A; color:white; border:none; padding:12px 24px; border-radius:12px; font-weight:bold; cursor:pointer; font-family:'Quicksand', sans-serif;">Konfirmasi</button>
            </div>
        </div>
    </div>

    <script>
        let allProducts = [];
        let filteredProducts = [];
        let cart = [];
        const ppnRate = <?php echo $ppn_persen; ?>;
        
        // Status Filter
        let currentTarget = 'all'; 
        let currentType = 'all'; 

        window.onload = function() {
            loadProducts();
            window.onclick = function(e) {
              if (!e.target.matches('.menu-cafe-btn')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                  if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
                }
              }
            }
        };

        function toggleDropdown() { document.getElementById("myDropdown").classList.toggle("show"); }

        function loadProducts() {
            fetch('penjualan.php?action=search_produk')
                .then(r => r.json())
                .then(data => {
                    allProducts = data;
                    filterProducts();
                });
        }

        function setTargetFilter(target) {
            currentTarget = target;
            let label = 'Menu Cafe ▾';
            if (target === 'manusia') label = 'Menu Manusia ▾';
            if (target === 'kucing') label = 'Menu Kucing ▾';
            document.getElementById('btnMenuCafe').innerText = label;
            filterProducts();
        }

        function toggleTypeFilter(type) {
            if (currentType === type) {
                currentType = 'all';
                document.getElementById('filterMinuman').classList.remove('active');
                document.getElementById('filterMakanan').classList.remove('active');
            } else {
                currentType = type;
                document.getElementById('filterMinuman').className = 'legend-item' + (type==='minuman'?' active':'');
                document.getElementById('filterMakanan').className = 'legend-item' + (type==='makanan'?' active':'');
            }
            filterProducts();
        }

        function filterProducts() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            
            filteredProducts = allProducts.filter(p => {
                // 1. Keyword
                if (keyword && !p.nama_produk.toLowerCase().includes(keyword)) return false;
                
                // 2. Target (Manusia vs Kucing)
                // Heuristik: Manusia jika jenis mengandung 'cafe'. Kucing jika mengandung 'kucing'.
                const jenis = (p.jenis || '').toLowerCase();
                if (currentTarget === 'manusia') {
                    if (!jenis.includes('cafe')) return false; // Asumsikan Cafe adalah manusia
                } else if (currentTarget === 'kucing') {
                    if (!jenis.includes('kucing')) return false; 
                }
                
                // 3. Tipe (Makanan vs Minuman)
                // Heuristik berdasarkan Nama atau Kategori
                const catName = (p.nama_kategori || '').toLowerCase();
                const prodName = p.nama_produk.toLowerCase();
                
                // Heuristik: Minuman jika 'cup'/'gelas' atau kategori mengandung 'minuman'
                // Makanan jika 'piring'/'bungkus' atau kategori mengandung 'makan'/'snack'
                if (currentType === 'minuman') {
                     if (!catName.includes('minuman') && !p.satuan.includes('cup')) return false;
                } else if (currentType === 'makanan') {
                    if (!catName.includes('makan') && !catName.includes('snack') && !p.satuan.includes('piring') && !p.satuan.includes('bungkus')) return false;
                }
                
                return true;
            });
            
            renderGrid();
        }

        function renderGrid() {
            const container = document.getElementById('productGrid');
            container.innerHTML = '';
            
            filteredProducts.forEach(p => {
                // Tentukan Ikon atau Gambar
                let iconHtml = '';
                if (p.gambar && p.gambar !== '') {
                    iconHtml = `<img src="assets/uploads/produk/${p.gambar}" style="width:40px; height:40px; border-radius:8px; object-fit:cover;">`;
                } else {
                    let iconVal = '🏷️';
                    if (p.satuan === 'cup') iconVal = '☕';
                    else if (p.nama_kategori && p.nama_kategori.toLowerCase().includes('kucing')) iconVal = '🐾';
                    
                    iconHtml = `<div style="width:40px; height:40px; background:#FFC3E2; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:20px;">${iconVal}</div>`;
                }
                
                // Periksa stok
                const isOutOfStock = (parseInt(p.stok) || 0) <= 0 && parseInt(p.is_layanan) !== 1;
                const disabledAttr = isOutOfStock ? 'disabled' : '';
                const btnStyle = isOutOfStock ? 'background:#ccc; cursor:not-allowed;' : '';
                const btnText = isOutOfStock ? 'Habis' : 'Tambah';

                const card = document.createElement('div');
                card.className = 'product-card-custom';
                
                const inCart = cart.find(x => x.id == p.id);
                let actionButtonHtml = '';
                if (inCart) {
                    actionButtonHtml = `
                        <div class="qty-counter">
                            <button class="qty-btn" onclick="updateQty(${p.id}, -1)">−</button>
                            <span class="qty-val">${inCart.quantity}</span>
                            <button class="qty-btn" onclick="updateQty(${p.id}, 1)">+</button>
                        </div>`;
                } else {
                    actionButtonHtml = `<button class="btn-tambah" style="${btnStyle}" onclick="addToCart(${p.id}, '${p.nama_produk}', ${parseFloat(p.harga_jual) || 0})" ${disabledAttr}>${btnText}</button>`;
                }

                card.innerHTML = `
                    ${iconHtml}
                    <div class="pc-info">
                        <div class="pc-name">${p.nama_produk}</div>
                        <div class="pc-price">Rp ${parseInt(p.harga_jual).toLocaleString('id-ID')}</div>
                        <div class="pc-stock">Stok: ${p.stok} ${p.satuan}</div>
                        ${actionButtonHtml}
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function addToCart(id, name, price) {
            const existingItem = cart.find(x => x.id == id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ id: id, name: name, price: parseFloat(price), quantity: 1 });
            }
            renderCart(); renderGrid();
        }
        function updateQty(id, d) {
            const idx = cart.findIndex(x => x.id == id);
            if (idx >= 0) {
                cart[idx].quantity += d;
                if (cart[idx].quantity <= 0) cart.splice(idx, 1);
            }
            renderCart(); renderGrid();
        }
        function renderCart() {
            const list = document.getElementById('cartList');
            list.innerHTML = '';
            if(!cart.length) list.innerHTML = '<div style="text-align:center;padding:20px;opacity:0.5;font-size:13px;">Keranjang Kosong</div>';
            cart.forEach(i => {
                list.innerHTML += `<div class="cart-list-item"><span>${i.name}</span><span>${i.quantity}</span></div>`;
            });
            updateCalc();
        }
        function updateCalc() {
             const sub = cart.reduce((s,i)=>s+(i.price*i.quantity),0);
             const disk = parseFloat(document.getElementById('inpDiskon').value)||0;
             const basePPN = Math.max(0, sub - disk);
             const ppn = Math.round(basePPN * (ppnRate/100));
             const total = basePPN + ppn;
             const bayar = parseFloat(document.getElementById('inpBayar').value)||0;
             
             document.getElementById('txt-subtotal').innerText = fmt(sub);
             document.getElementById('txt-diskon').innerText = fmt(disk);
             document.getElementById('txt-ppn').innerText = fmt(ppn);
             document.getElementById('txt-total').innerText = fmt(total);
             document.getElementById('txt-kembalian').innerText = fmt(Math.max(0, bayar-total));
             
             // Aktifkan tombol jika keranjang tidak kosong dan pembayaran mencukupi
             document.getElementById('btnProcess').disabled = (cart.length === 0 || bayar < total || total === 0);
        }
        
        function submitTransaction() {
            const metode = document.getElementById('inpMetode').value;
            const modal = document.getElementById('paymentModal');
            const content = document.getElementById('paymentContent');
            
            // Validasi ulang logika
            const sub = cart.reduce((s,i)=>s+(i.price*i.quantity),0);
            const disk = parseFloat(document.getElementById('inpDiskon').value)||0;
            const basePPN = Math.max(0, sub - disk);
            const ppn = Math.round(basePPN * (ppnRate/100));
            const total = basePPN + ppn;
            const bayar = parseFloat(document.getElementById('inpBayar').value)||0;
            
            if (cart.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }
            if (bayar < total) {
                alert('Jumlah pembayaran kurang!');
                return;
            }

            if (metode === 'QRIS') {
                content.innerHTML = '<img src="assets/img/qris.png" style="width:200px; margin:auto; display:block; border-radius:10px;"> <p style="margin-top:15px; font-weight:600;">Scan QRIS di atas untuk melakukan pembayaran</p>';
                modal.style.display = 'flex';
            } else if (metode === 'DEBIT') {
                content.innerHTML = '<h3 style="color:#4A3B32; margin-bottom:5px;">Transfer ke:</h3><p style="font-size:18px; font-weight:bold; color:#A6765A; margin: 10px 0;">Bank BCA: 1234567890</p><p style="font-weight:600;">A.n Cafe Pawcats</p>';
                modal.style.display = 'flex';
            } else {
                processTransaction(); 
            }
        }
        
        function closePaymentModal() {
            document.getElementById('paymentModal').style.display = 'none';
        }
        
        function processTransaction() {
             const sub = cart.reduce((s,i)=>s+(i.price*i.quantity),0);
             const disk = parseFloat(document.getElementById('inpDiskon').value)||0;
             const basePPN = Math.max(0, sub - disk);
             const ppn = Math.round(basePPN * (ppnRate/100));
             const total = basePPN + ppn;
             const bayar = parseFloat(document.getElementById('inpBayar').value)||0;
             
             // Siapkan item dengan subtotal
             const itemsWithSubtotal = cart.map(item => {
                 return {
                     id: item.id,
                     name: item.name,
                     price: item.price,
                     quantity: item.quantity,
                     subtotal: item.price * item.quantity
                 };
             });

             const form = document.createElement('form'); 
             form.method = 'POST';
             form.action = 'penjualan.php'; 
             
             const data = {
                 action: 'process_transaction', 
                 items: JSON.stringify(itemsWithSubtotal),
                 member_id: document.getElementById('inpMember').value,
                 diskon_transaksi: disk, 
                 ppn: ppn, 
                 total_harga: total, 
                 total_bayar: bayar,
                 kembalian: (bayar - total), 
                 metode_bayar: document.getElementById('inpMetode').value,
                 note: document.getElementById('inpCatatan').value
             };
             
             for(let k in data) { 
                 let i = document.createElement('input'); 
                 i.type = 'hidden'; 
                 i.name = k; 
                 i.value = data[k]; 
                 form.appendChild(i); 
             }
             
             document.body.appendChild(form); 
             form.submit();
        }

        function fmt(n) { return 'Rp ' + parseInt(n).toLocaleString('id-ID'); }
    </script>
</body>
</html>
