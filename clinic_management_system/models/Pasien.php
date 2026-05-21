<?php
class Pasien {
    private $conn;
    private $table_name = "pasien";

    public $id;
    public $no_rm;
    public $nama_lengkap;
    public $tanggal_lahir;
    public $jenis_kelamin;
    public $alamat;
    public $no_telepon;
    public $email;
    public $created_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get by ID
    public function getById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (no_rm, nama_lengkap, tanggal_lahir, jenis_kelamin, alamat, no_telepon, email, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->no_rm);
        $stmt->bindParam(2, $this->nama_lengkap);
        $stmt->bindParam(3, $this->tanggal_lahir);
        $stmt->bindParam(4, $this->jenis_kelamin);
        $stmt->bindParam(5, $this->alamat);
        $stmt->bindParam(6, $this->no_telepon);
        $stmt->bindParam(7, $this->email);
        $stmt->bindParam(8, $this->created_by);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET no_rm=?, nama_lengkap=?, tanggal_lahir=?, jenis_kelamin=?, alamat=?, no_telepon=?, email=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->no_rm);
        $stmt->bindParam(2, $this->nama_lengkap);
        $stmt->bindParam(3, $this->tanggal_lahir);
        $stmt->bindParam(4, $this->jenis_kelamin);
        $stmt->bindParam(5, $this->alamat);
        $stmt->bindParam(6, $this->no_telepon);
        $stmt->bindParam(7, $this->email);
        $stmt->bindParam(8, $this->id);
        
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

    // Generate No RM
    public function generateNoRM() {
        $query = "SELECT no_rm FROM " . $this->table_name . " ORDER BY id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $last_no = intval(substr($row['no_rm'], 2));
            $new_no = $last_no + 1;
            return "RM" . str_pad($new_no, 4, "0", STR_PAD_LEFT);
        } else {
            return "RM0001";
        }
    }
}
?>
