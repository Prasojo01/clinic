<?php
class Obat {
    private $conn;
    private $table_name = "obat";

    public $id;
    public $kode_obat;
    public $nama_obat;
    public $kategori;
    public $satuan;
    public $stok;
    public $harga;
    public $keterangan;
    public $created_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama_obat ASC";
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
        $query = "INSERT INTO " . $this->table_name . " (kode_obat, nama_obat, kategori, satuan, stok, harga, keterangan, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->kode_obat);
        $stmt->bindParam(2, $this->nama_obat);
        $stmt->bindParam(3, $this->kategori);
        $stmt->bindParam(4, $this->satuan);
        $stmt->bindParam(5, $this->stok);
        $stmt->bindParam(6, $this->harga);
        $stmt->bindParam(7, $this->keterangan);
        $stmt->bindParam(8, $this->created_by);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET kode_obat=?, nama_obat=?, kategori=?, satuan=?, stok=?, harga=?, keterangan=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(1, $this->kode_obat);
        $stmt->bindParam(2, $this->nama_obat);
        $stmt->bindParam(3, $this->kategori);
        $stmt->bindParam(4, $this->satuan);
        $stmt->bindParam(5, $this->stok);
        $stmt->bindParam(6, $this->harga);
        $stmt->bindParam(7, $this->keterangan);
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

    // Update stock
    public function updateStock($obat_id, $quantity) {
        $query = "UPDATE " . $this->table_name . " SET stok = stok - ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $quantity);
        $stmt->bindParam(2, $obat_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
