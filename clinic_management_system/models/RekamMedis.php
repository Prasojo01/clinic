<?php
class RekamMedis {
    private $conn;
    private $table_name = "rekam_medis";

    public $id;
    public $pasien_id;
    public $antrian_id;
    public $dokter_id;
    public $keluhan;
    public $diagnosa;
    public $tindakan;
    public $catatan;
    public $tekanan_darah;
    public $suhu_tubuh;
    public $berat_badan;
    public $tinggi_badan;
    public $created_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all with join
    public function getAll() {
        $query = "SELECT rm.*, p.nama_lengkap, p.no_rm, u.full_name as dokter_name 
                  FROM " . $this->table_name . " rm 
                  LEFT JOIN pasien p ON rm.pasien_id = p.id 
                  LEFT JOIN users u ON rm.dokter_id = u.id 
                  ORDER BY rm.tanggal_periksa DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get by patient ID
    public function getByPasienId($pasien_id) {
        $query = "SELECT rm.*, u.full_name as dokter_name 
                  FROM " . $this->table_name . " rm 
                  LEFT JOIN users u ON rm.dokter_id = u.id 
                  WHERE rm.pasien_id = ? 
                  ORDER BY rm.tanggal_periksa DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $pasien_id);
        $stmt->execute();
        return $stmt;
    }

    // Get by ID
    public function getById() {
        $query = "SELECT rm.*, p.nama_lengkap, p.no_rm, p.tanggal_lahir, p.jenis_kelamin, u.full_name as dokter_name 
                  FROM " . $this->table_name . " rm 
                  LEFT JOIN pasien p ON rm.pasien_id = p.id 
                  LEFT JOIN users u ON rm.dokter_id = u.id 
                  WHERE rm.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (pasien_id, antrian_id, dokter_id, keluhan, diagnosa, tindakan, catatan, tekanan_darah, suhu_tubuh, berat_badan, tinggi_badan, created_by) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->pasien_id);
        $stmt->bindParam(2, $this->antrian_id);
        $stmt->bindParam(3, $this->dokter_id);
        $stmt->bindParam(4, $this->keluhan);
        $stmt->bindParam(5, $this->diagnosa);
        $stmt->bindParam(6, $this->tindakan);
        $stmt->bindParam(7, $this->catatan);
        $stmt->bindParam(8, $this->tekanan_darah);
        $stmt->bindParam(9, $this->suhu_tubuh);
        $stmt->bindParam(10, $this->berat_badan);
        $stmt->bindParam(11, $this->tinggi_badan);
        $stmt->bindParam(12, $this->created_by);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET keluhan=?, diagnosa=?, tindakan=?, catatan=?, tekanan_darah=?, suhu_tubuh=?, berat_badan=?, tinggi_badan=? 
                  WHERE id=?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->keluhan);
        $stmt->bindParam(2, $this->diagnosa);
        $stmt->bindParam(3, $this->tindakan);
        $stmt->bindParam(4, $this->catatan);
        $stmt->bindParam(5, $this->tekanan_darah);
        $stmt->bindParam(6, $this->suhu_tubuh);
        $stmt->bindParam(7, $this->berat_badan);
        $stmt->bindParam(8, $this->tinggi_badan);
        $stmt->bindParam(9, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
