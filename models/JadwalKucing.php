<?php
// models/JadwalKucing.php

class JadwalKucing {
    // Koneksi Database dan nama tabel
    private $conn;
    private $table_name = "jadwal_kucing";

    // Properti Objek
    public $id;
    public $kucing_id;
    public $jenis_layanan; // Grooming, Check-up, Vaksin, dll.
    public $tanggal_waktu; // Datetime dari jadwal
    public $keterangan;
    public $status; // Menunggu, Selesai, Dibatalkan

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- READ (Membaca semua jadwal dengan nama kucing) ---
    public function readAll() {
        $query = "SELECT
                    jk.id, jk.kucing_id, jk.jenis_layanan, jk.tanggal_waktu, jk.keterangan, jk.status, k.nama AS nama_kucing
                  FROM
                    " . $this->table_name . " jk
                  LEFT JOIN
                    kucing k ON jk.kucing_id = k.id
                  ORDER BY
                    jk.tanggal_waktu DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // --- CREATE (Menambah jadwal baru) ---
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    kucing_id=:kucing_id, jenis_layanan=:jenis_layanan, tanggal_waktu=:tanggal_waktu,
                    keterangan=:keterangan, status=:status";

        $stmt = $this->conn->prepare($query);

        // Membersihkan data
        $this->kucing_id = htmlspecialchars(strip_tags($this->kucing_id));
        $this->jenis_layanan = htmlspecialchars(strip_tags($this->jenis_layanan));
        $this->tanggal_waktu = htmlspecialchars(strip_tags($this->tanggal_waktu));
        $this->keterangan = htmlspecialchars(strip_tags($this->keterangan));
        $this->status = htmlspecialchars(strip_tags($this->status));

        // Bind value
        $stmt->bindParam(":kucing_id", $this->kucing_id);
        $stmt->bindParam(":jenis_layanan", $this->jenis_layanan);
        $stmt->bindParam(":tanggal_waktu", $this->tanggal_waktu);
        $stmt->bindParam(":keterangan", $this->keterangan);
        $stmt->bindParam(":status", $this->status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- READ ONE (Membaca satu jadwal untuk mode edit) ---
    public function readOne() {
        $query = "SELECT
                    id, kucing_id, jenis_layanan, tanggal_waktu, keterangan, status
                  FROM
                    " . $this->table_name . "
                  WHERE
                    id = ?
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->kucing_id = $row['kucing_id'];
            $this->jenis_layanan = $row['jenis_layanan'];
            $this->tanggal_waktu = $row['tanggal_waktu'];
            $this->keterangan = $row['keterangan'];
            $this->status = $row['status'];
            return true;
        }
        return false;
    }

    // --- UPDATE (Memperbarui jadwal) ---
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET
                    kucing_id=:kucing_id, jenis_layanan=:jenis_layanan, tanggal_waktu=:tanggal_waktu,
                    keterangan=:keterangan, status=:status
                  WHERE
                    id = :id";

        $stmt = $this->conn->prepare($query);

        // Membersihkan data
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->kucing_id = htmlspecialchars(strip_tags($this->kucing_id));
        $this->jenis_layanan = htmlspecialchars(strip_tags($this->jenis_layanan));
        $this->tanggal_waktu = htmlspecialchars(strip_tags($this->tanggal_waktu));
        $this->keterangan = htmlspecialchars(strip_tags($this->keterangan));
        $this->status = htmlspecialchars(strip_tags($this->status));

        // Bind value
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(":kucing_id", $this->kucing_id);
        $stmt->bindParam(":jenis_layanan", $this->jenis_layanan);
        $stmt->bindParam(":tanggal_waktu", $this->tanggal_waktu);
        $stmt->bindParam(":keterangan", $this->keterangan);
        $stmt->bindParam(":status", $this->status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- DELETE (Menghapus jadwal) ---
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>