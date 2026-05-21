<?php
session_start();

// Check login
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];

// Total Pasien
$query = "SELECT COUNT(*) as total FROM pasien";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_pasien'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Antrian Hari Ini
$query = "SELECT COUNT(*) as total FROM antrian WHERE tanggal = CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['antrian_hari_ini'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Rekam Medis
$query = "SELECT COUNT(*) as total FROM rekam_medis";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_rekam_medis'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Obat
$query = "SELECT COUNT(*) as total FROM obat";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_obat'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Users (hanya untuk admin)
if($_SESSION['role'] == 'admin') {
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

// Total Users (hanya untuk dokter)
if($_SESSION['role'] == 'dokter') {
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

// Total Users (hanya untuk perawat)
if($_SESSION['role'] == 'perawat') {
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

// Total Users (hanya untuk apoteker)
if($_SESSION['role'] == 'apoteker') {
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

// Total Users (hanya untuk resepsionis)
if($_SESSION['role'] == 'resepsionis') {
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

// Recent activities
$query = "SELECT a.*, p.nama_lengkap, p.no_rm 
          FROM antrian a 
          LEFT JOIN pasien p ON a.pasien_id = p.id 
          WHERE a.tanggal = CURDATE() 
          ORDER BY a.waktu_daftar DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_antrian = $stmt->fetchAll(PDO::FETCH_ASSOC);

$role = $_SESSION['role'];
include "../views/{$role}/dashboard.php";
?>
