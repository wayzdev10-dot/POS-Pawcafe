<?php
// models/Kucing.php

class Kucing {
    private $conn;
    private $table_name = "kucing";

    // Properti sesuai kolom di tabel 'kucing'
    public $id;
    public $nama; // Disimpan sebagai 'nama'
    public $ras;
    public $umur;
    public $kesehatan_status; // Sebelumnya 'catatan_kesehatan'
    public $status; // enum: 'tersedia', 'bermain', 'istirahat', 'sakit'
    public $tanggal_adopsi;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- Fungsi C: Create (Tambah Kucing Baru) ---
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET 
                      nama = :nama, 
                      ras = :ras, 
                      umur = :umur, 
                      kesehatan_status = :kesehatan_status,
                      status = :status,
                      tanggal_adopsi = :tanggal_adopsi";

        $stmt = $this->conn->prepare($query);

        // Bersihkan data (sanitasi)
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        // ... lakukan sanitasi untuk properti lain

        // Bind Parameter
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':ras', $this->ras);
        $stmt->bindParam(':umur', $this->umur);
        $stmt->bindParam(':kesehatan_status', $this->kesehatan_status);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':tanggal_adopsi', $this->tanggal_adopsi);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- Fungsi R: Read (Ambil Semua Kucing) ---
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // --- Fungsi R: Read (Ambil Satu Kucing) ---
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Set properti objek dengan data dari database
            $this->nama = $row['nama'];
            $this->ras = $row['ras'];
            $this->umur = $row['umur'];
            $this->kesehatan_status = $row['kesehatan_status'];
            $this->status = $row['status'];
            $this->tanggal_adopsi = $row['tanggal_adopsi'];
            return true;
        }
        return false;
    }

    // --- Fungsi U: Update (Edit Data Kucing) ---
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET 
                      nama = :nama, 
                      ras = :ras, 
                      umur = :umur, 
                      kesehatan_status = :kesehatan_status,
                      status = :status,
                      tanggal_adopsi = :tanggal_adopsi
                  WHERE 
                      id = :id";
        
        $stmt = $this->conn->prepare($query);
        // ... lakukan sanitasi data sebelum binding ...

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':ras', $this->ras);
        $stmt->bindParam(':umur', $this->umur);
        $stmt->bindParam(':kesehatan_status', $this->kesehatan_status);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':tanggal_adopsi', $this->tanggal_adopsi);


        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Fungsi delete tetap sama
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>