<?php
class Produk {
    private $conn;
    private $table_name = "produk";

    public $id;
    public $kode_produk;
    public $nama_produk;
    public $kategori_id;
    public $satuan;
    public $is_layanan;
    public $harga_beli;
    public $harga_jual;
    public $diskon_persen;
    public $stok;
    public $stok_minimum;
    public $deskripsi;
    public $gambar; 

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET kode_produk=:kode_produk, nama_produk=:nama_produk, kategori_id=:kategori_id, 
                      satuan=:satuan, harga_beli=:harga_beli, harga_jual=:harga_jual, 
                      diskon_persen=:diskon_persen, stok=:stok, stok_minimum=:stok_minimum, 
                      deskripsi=:deskripsi, gambar=:gambar";

        $stmt = $this->conn->prepare($query);

        $this->kode_produk = htmlspecialchars(strip_tags($this->kode_produk));
        $this->nama_produk = htmlspecialchars(strip_tags($this->nama_produk)); 
        $this->gambar = htmlspecialchars(strip_tags($this->gambar));

        $stmt->bindParam(':kode_produk', $this->kode_produk);
        $stmt->bindParam(':nama_produk', $this->nama_produk);
        $stmt->bindParam(':kategori_id', $this->kategori_id);
        $stmt->bindParam(':satuan', $this->satuan);
        $stmt->bindParam(':harga_beli', $this->harga_beli);
        $stmt->bindParam(':harga_jual', $this->harga_jual);
        $stmt->bindParam(':diskon_persen', $this->diskon_persen);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':stok_minimum', $this->stok_minimum);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        $stmt->bindParam(':gambar', $this->gambar);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readAll() {
        $query = "SELECT o.*, k.nama_kategori 
                  FROM " . $this->table_name . " o
                  LEFT JOIN kategori_produk k ON o.kategori_id = k.id
                  ORDER BY o.nama_produk";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function readOne() {
        $query = "SELECT o.*, k.nama_kategori 
                  FROM " . $this->table_name . " o
                  LEFT JOIN kategori_produk k ON o.kategori_id = k.id
                  WHERE o.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->kode_produk = $row['kode_produk'];
            $this->nama_produk = $row['nama_produk'];
            $this->kategori_id = $row['kategori_id'];
            $this->satuan = $row['satuan'];
            $this->harga_beli = $row['harga_beli'];
            $this->harga_jual = $row['harga_jual'];
            $this->diskon_persen = $row['diskon_persen'];
            $this->stok = $row['stok'];
            $this->stok_minimum = $row['stok_minimum'];
            $this->deskripsi = $row['deskripsi'];
            $this->gambar = $row['gambar']; 
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET kode_produk=:kode_produk, nama_produk=:nama_produk, kategori_id=:kategori_id, 
                      satuan=:satuan, harga_beli=:harga_beli, harga_jual=:harga_jual, 
                      diskon_persen=:diskon_persen, stok=:stok, stok_minimum=:stok_minimum, 
                      deskripsi=:deskripsi, gambar=:gambar
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->kode_produk = htmlspecialchars(strip_tags($this->kode_produk));
        $this->gambar = htmlspecialchars(strip_tags($this->gambar));    
        
        $stmt->bindParam(':kode_produk', $this->kode_produk);
        $stmt->bindParam(':nama_produk', $this->nama_produk);
        $stmt->bindParam(':kategori_id', $this->kategori_id);
        $stmt->bindParam(':satuan', $this->satuan);
        $stmt->bindParam(':harga_beli', $this->harga_beli);
        $stmt->bindParam(':harga_jual', $this->harga_jual);
        $stmt->bindParam(':diskon_persen', $this->diskon_persen);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':stok_minimum', $this->stok_minimum);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        $stmt->bindParam(':gambar', $this->gambar);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateStok($produk_id, $jumlah) {
        $query = "UPDATE " . $this->table_name . " SET stok = stok + :jumlah WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':jumlah', $jumlah);
        $stmt->bindParam(':id', $produk_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getTotalproduk() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function getStokMinimum() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE stok <= stok_minimum";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function search($keyword) {
        $query = "SELECT o.*, k.nama_kategori 
                  FROM " . $this->table_name . " o
                  LEFT JOIN kategori_produk k ON o.kategori_id = k.id
                  WHERE o.nama_produk LIKE :keyword OR o.kode_produk LIKE :keyword
                  ORDER BY o.nama_produk";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();

        return $stmt;
    }
}
?>
