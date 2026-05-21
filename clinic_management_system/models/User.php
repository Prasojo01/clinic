<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $full_name;
    public $email;
    public $phone;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Login
    public function login() {
        $query = "SELECT id, username, password, full_name, email, role FROM " . $this->table_name . " WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->username);
        $stmt->execute();
        return $stmt;
    }

    // Get all users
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
        $query = "INSERT INTO " . $this->table_name . " (username, password, full_name, email, phone, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(1, $this->username);
        $stmt->bindParam(2, $hashed_password);
        $stmt->bindParam(3, $this->full_name);
        $stmt->bindParam(4, $this->email);
        $stmt->bindParam(5, $this->phone);
        $stmt->bindParam(6, $this->role);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update
    public function update() {
        if(!empty($this->password)) {
            $query = "UPDATE " . $this->table_name . " SET username=?, password=?, full_name=?, email=?, phone=?, role=? WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
            
            $stmt->bindParam(1, $this->username);
            $stmt->bindParam(2, $hashed_password);
            $stmt->bindParam(3, $this->full_name);
            $stmt->bindParam(4, $this->email);
            $stmt->bindParam(5, $this->phone);
            $stmt->bindParam(6, $this->role);
            $stmt->bindParam(7, $this->id);
        } else {
            $query = "UPDATE " . $this->table_name . " SET username=?, full_name=?, email=?, phone=?, role=? WHERE id=?";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(1, $this->username);
            $stmt->bindParam(2, $this->full_name);
            $stmt->bindParam(3, $this->email);
            $stmt->bindParam(4, $this->phone);
            $stmt->bindParam(5, $this->role);
            $stmt->bindParam(6, $this->id);
        }
        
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

    // Change Password
    public function changePassword($user_id, $new_password) {
        $query = "UPDATE " . $this->table_name . " SET password=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(1, $hashed_password);
        $stmt->bindParam(2, $user_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
