<?php
class Member {
    private $conn;
    private $table_name = "member";

    public $id;
    public $kode_member;
    public $nama_member;
    public $alamat;
    public $telepon;
    public $email;
    public $riwayat_kunjungan;
    public $diskon_default;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET kode_member=:kode_member, nama_member=:nama_member, alamat=:alamat, telepon=:telepon, email=:email, riwayat_kunjungan=:riwayat_kunjungan, diskon_default=:diskon_default";

        $stmt = $this->conn->prepare($query);

        $this->kode_member = htmlspecialchars(strip_tags($this->kode_member));
        $this->nama_member = htmlspecialchars(strip_tags($this->nama_member));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->telepon = htmlspecialchars(strip_tags($this->telepon));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->riwayat_kunjungan = htmlspecialchars(strip_tags($this->riwayat_kunjungan));
        $this->diskon_default = htmlspecialchars(strip_tags($this->diskon_default));
        $stmt->bindParam(':kode_member', $this->kode_member);
        $stmt->bindParam(':nama_member', $this->nama_member);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':telepon', $this->telepon);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':riwayat_kunjungan', $this->riwayat_kunjungan);
        $stmt->bindParam(':diskon_default', $this->diskon_default);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readAll() {
        $query = "SELECT
                    id, kode_member, nama_member, alamat, telepon, email, riwayat_kunjungan, diskon_default, created_at
                  FROM
                    " . $this->table_name . " 
                  ORDER BY
                    nama_member ASC";

        // Ubah query di atas (pastikan kode_member ada di daftar SELECT)
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->kode_member = $row['kode_member'];
            $this->nama_member = $row['nama_member'];
            $this->alamat = $row['alamat'];
            $this->telepon = $row['telepon'];
            $this->email = $row['email'];
            $this->riwayat_kunjungan = $row['riwayat_kunjungan'];
            $this->diskon_default = $row['diskon_default'];
            return true;
        }
        return false;
    }

// models/Member.php

// ... (Properti dan fungsi constructor lainnya) ...

public function update() {
    $query = "UPDATE " . $this->table_name . "
              SET kode_member=:kode_member, nama_member=:nama_member, alamat=:alamat, telepon=:telepon, email=:email, riwayat_kunjungan=:riwayat_kunjungan, diskon_default=:diskon_default
              WHERE id=:id";

    $stmt = $this->conn->prepare($query);

    // Sanitasi Data (Ini penting untuk keamanan)
    $this->kode_member = htmlspecialchars(strip_tags($this->kode_member));
    $this->nama_member = htmlspecialchars(strip_tags($this->nama_member));
    $this->alamat = htmlspecialchars(strip_tags($this->alamat));
    $this->telepon = htmlspecialchars(strip_tags($this->telepon));
    $this->email = htmlspecialchars(strip_tags($this->email));
    $this->riwayat_kunjungan = htmlspecialchars(strip_tags($this->riwayat_kunjungan));
    $this->diskon_default = htmlspecialchars(strip_tags($this->diskon_default));
    $this->id = htmlspecialchars(strip_tags($this->id));

    // Bind Data
    $stmt->bindParam(':kode_member', $this->kode_member);
    $stmt->bindParam(':nama_member', $this->nama_member);
    $stmt->bindParam(':alamat', $this->alamat);
    $stmt->bindParam(':telepon', $this->telepon);
    $stmt->bindParam(':email', $this->email);
    $stmt->bindParam(':riwayat_kunjungan', $this->riwayat_kunjungan);
    $stmt->bindParam(':diskon_default', $this->diskon_default);
    $stmt->bindParam(':id', $this->id);

    // KECUALIKAN try-catch di sini. Biarkan pengecekan duplikasi dilakukan di Controller.
    if ($stmt->execute()) {
        return ['status' => 'success', 'message' => 'Data member berhasil diperbarui.'];
    }
    return ['status' => 'error', 'message' => 'Gagal memperbarui data member (Kesalahan eksekusi SQL).'];
}

/**
 * Memeriksa apakah kode_member sudah ada di database,
 * mengecualikan ID dari member yang sedang diupdate.
 */
public function kodeMemberExists($id_to_exclude = null) {
    $query = "SELECT id FROM " . $this->table_name . " WHERE kode_member = :kode_member";
    
    // Jika ID diberikan (mode update), tambahkan kondisi untuk mengecualikan ID saat ini
    if ($id_to_exclude !== null) {
        $query .= " AND id != :id_to_exclude";
    }

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':kode_member', $this->kode_member);

    if ($id_to_exclude !== null) {
        $stmt->bindParam(':id_to_exclude', $id_to_exclude);
    }
    
    $stmt->execute();
    return $stmt->rowCount() > 0;
}

// ... (Fungsi-fungsi lain seperti readOne, create, dll.) ...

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
}
?>
