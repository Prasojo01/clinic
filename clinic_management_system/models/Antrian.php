<?php
class Antrian {
    private $conn;
    private $table_name = "antrian";

    public $id;
    public $no_antrian;
    public $pasien_id;
    public $tanggal;
    public $status;
    public $poli;
    public $keluhan;
    public $created_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all with patient info
    public function getAll() {
        $query = "SELECT a.*, p.nama_lengkap, p.no_rm 
                  FROM " . $this->table_name . " a 
                  LEFT JOIN pasien p ON a.pasien_id = p.id 
                  ORDER BY a.tanggal DESC, a.waktu_daftar DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get by date
    public function getByDate($date) {
        $query = "SELECT a.*, p.nama_lengkap, p.no_rm 
                  FROM " . $this->table_name . " a 
                  LEFT JOIN pasien p ON a.pasien_id = p.id 
                  WHERE a.tanggal = ? 
                  ORDER BY a.waktu_daftar ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $date);
        $stmt->execute();
        return $stmt;
    }

    // Get by ID
    public function getById() {
        $query = "SELECT a.*, p.nama_lengkap, p.no_rm, p.tanggal_lahir, p.jenis_kelamin 
                  FROM " . $this->table_name . " a 
                  LEFT JOIN pasien p ON a.pasien_id = p.id 
                  WHERE a.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (no_antrian, pasien_id, tanggal, status, poli, keluhan, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->no_antrian);
        $stmt->bindParam(2, $this->pasien_id);
        $stmt->bindParam(3, $this->tanggal);
        $stmt->bindParam(4, $this->status);
        $stmt->bindParam(5, $this->poli);
        $stmt->bindParam(6, $this->keluhan);
        $stmt->bindParam(7, $this->created_by);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET pasien_id=?, tanggal=?, status=?, poli=?, keluhan=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->pasien_id);
        $stmt->bindParam(2, $this->tanggal);
        $stmt->bindParam(3, $this->status);
        $stmt->bindParam(4, $this->poli);
        $stmt->bindParam(5, $this->keluhan);
        $stmt->bindParam(6, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update status
    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " SET status=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->status);
        $stmt->bindParam(2, $this->id);
        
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

    // Generate No Antrian
    public function generateNoAntrian($date) {
        $query = "SELECT no_antrian FROM " . $this->table_name . " WHERE tanggal = ? ORDER BY id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $date);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $last_no = intval(substr($row['no_antrian'], -3));
            $new_no = $last_no + 1;
        } else {
            $new_no = 1;
        }
        
        return "A" . date('Ymd', strtotime($date)) . str_pad($new_no, 3, "0", STR_PAD_LEFT);
    }
}
?>
