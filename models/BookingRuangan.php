<?php
// models/BookingRuangan.php

// Pastikan file ini dinamakan BookingRuangan.php
class BookingRuangan { 
    private $conn;
    private $table_name = "booking_ruangan"; 

    // Properti Objek (Harus sesuai dengan kolom di database)
    public $id;
    public $member_id;
    public $user_id;
    public $ruangan_id;
    public $waktu_mulai;
    public $waktu_selesai;
    public $durasi_menit;
    public $harga_per_jam;
    public $status; 
    public $total_biaya;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- READ ALL (Mengambil data booking + join nama member & staf & ruangan) ---
    public function readAll() {
        $query = "SELECT
                      b.id, b.member_id, b.user_id, b.ruangan_id, b.waktu_mulai, b.waktu_selesai, 
                      b.durasi_menit, b.harga_per_jam, b.status, b.total_biaya, b.created_at, b.updated_at,
                      m.nama_member, u.nama_lengkap, r.nama_ruangan
                  FROM
                      " . $this->table_name . " b
                  LEFT JOIN
                      member m ON b.member_id = m.id
                  LEFT JOIN
                      users u ON b.user_id = u.id
                  LEFT JOIN
                      ruangan r ON b.ruangan_id = r.id
                  ORDER BY
                      b.waktu_mulai DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // --- READ ONE (Untuk mengambil data sebelum checkout: waktu mulai & harga) ---
    public function readOne() {
        $query = "SELECT
                      id, waktu_mulai, harga_per_jam 
                  FROM
                      " . $this->table_name . " 
                  WHERE id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // --- CREATE (Check-in/Mulai Booking) ---
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                      member_id=:member_id, user_id=:user_id, ruangan_id=:ruangan_id, waktu_mulai=:waktu_mulai,
                      waktu_selesai=:waktu_selesai, durasi_menit=:durasi_menit, total_biaya=:total_biaya,
                      harga_per_jam=:harga_per_jam, status='active', created_at=NOW(), updated_at=NOW()";

        $stmt = $this->conn->prepare($query);

        // Sanitasi dan Binding
        $this->member_id = htmlspecialchars(strip_tags($this->member_id));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->ruangan_id = htmlspecialchars(strip_tags($this->ruangan_id));
        $this->waktu_mulai = htmlspecialchars(strip_tags($this->waktu_mulai));
        $this->harga_per_jam = htmlspecialchars(strip_tags($this->harga_per_jam));

        $stmt->bindParam(":member_id", $this->member_id);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":ruangan_id", $this->ruangan_id);
        $stmt->bindParam(":waktu_mulai", $this->waktu_mulai);
        $stmt->bindParam(":waktu_selesai", $this->waktu_selesai);
        $stmt->bindParam(":durasi_menit", $this->durasi_menit);
        $stmt->bindParam(":total_biaya", $this->total_biaya);
        $stmt->bindParam(":harga_per_jam", $this->harga_per_jam);

        return $stmt->execute();
    }
    
    // --- LOGIC CHECKOUT dan Hitung Biaya Otomatis ---
    public function checkout($waktu_selesai, $harga_per_jam, $waktu_mulai_db) {
        $mulai_time = new DateTime($waktu_mulai_db);
        $selesai_time = new DateTime($waktu_selesai);
        
        // Logika untuk memastikan durasi minimal 1 menit
        if ($selesai_time <= $mulai_time) {
            $selesai_time->modify('+1 minute'); 
        }

        $interval = $mulai_time->diff($selesai_time);
        
        // Hitung durasi total dalam menit
        $durasi_menit = $interval->days * 1440; // 24 * 60 = 1440 (Bukan 2280)
        $durasi_menit += $interval->h * 60; 
        $durasi_menit += $interval->i; 
        
        // Hitung durasi dalam jam, dibulatkan ke atas (ceil)
        $durasi_jam_penuh = ceil($durasi_menit / 60); 
        $total_biaya = $durasi_jam_penuh * $harga_per_jam;

        $query = "UPDATE " . $this->table_name . "
                  SET
                      waktu_selesai = :waktu_selesai,
                      durasi_menit = :durasi_menit,
                      total_biaya = :total_biaya,
                      status = 'completed',
                      updated_at = NOW()
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':waktu_selesai', $waktu_selesai);
        $stmt->bindParam(':durasi_menit', $durasi_menit);
        $stmt->bindParam(':total_biaya', $total_biaya);

        if ($stmt->execute()) {
            return [
                'success' => true,
                'durasi_menit' => $durasi_menit,
                'durasi_jam_penuh' => $durasi_jam_penuh,
                'total_cost' => $total_biaya
            ];
        }
        return ['success' => false];
    }

    // --- FUNGSI BARU: LAPORAN BERDASARKAN RENTANG TANGGAL ---
    public function readLaporanByDateRange($start_date, $end_date) {
        $query = "SELECT
                      b.id, b.waktu_mulai, b.waktu_selesai, b.durasi_menit, b.total_biaya, b.ruangan_id,
                      m.nama_member, u.nama_lengkap, r.nama_ruangan
                  FROM
                      " . $this->table_name . " b
                  LEFT JOIN
                      member m ON b.member_id = m.id
                  LEFT JOIN
                      users u ON b.user_id = u.id
                  LEFT JOIN
                      ruangan r ON b.ruangan_id = r.id
                  WHERE
                      b.status = 'completed' AND 
                      DATE(b.waktu_mulai) BETWEEN :start_date AND :end_date
                  ORDER BY
                      b.waktu_mulai ASC";

        $stmt = $this->conn->prepare($query);

        // Binding parameter
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        
        $stmt->execute();
        return $stmt;
    }
    
    // --- Fungsi Delete ---
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>