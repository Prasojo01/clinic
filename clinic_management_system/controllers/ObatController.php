<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
require_once '../config/database.php';
require_once '../models/Obat.php';
$database = new Database();
$db = $database->getConnection();
$obat = new Obat($db);
$action = $_GET['action'] ?? 'index';
switch($action) {
    case 'index':
        $stmt = $obat->getAll();
        $data_obat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../views/'.$_SESSION['role'].'/obat_list.php';
        break;
    case 'create':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $obat->kode_obat = $_POST['kode_obat'];
            $obat->nama_obat = $_POST['nama_obat'];
            $obat->kategori = $_POST['kategori'];
            $obat->satuan = $_POST['satuan'];
            $obat->stok = $_POST['stok'];
            $obat->harga = $_POST['harga'];
            $obat->keterangan = $_POST['keterangan'];
            $obat->created_by = $_SESSION['user_id'];
            if($obat->create()) {
                header("Location: ObatController.php?success=created");
                exit();
            }
        }
        include '../views/'.$_SESSION['role'].'/obat_form.php';
        break;
    case 'edit':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $obat->id = $_POST['id'];
            $obat->kode_obat = $_POST['kode_obat'];
            $obat->nama_obat = $_POST['nama_obat'];
            $obat->kategori = $_POST['kategori'];
            $obat->satuan = $_POST['satuan'];
            $obat->stok = $_POST['stok'];
            $obat->harga = $_POST['harga'];
            $obat->keterangan = $_POST['keterangan'];
            if($obat->update()) {
                header("Location: ObatController.php?success=updated");
                exit();
            }
        } else {
            $obat->id = $_GET['id'];
            $stmt = $obat->getById();
            $obat_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include '../views/'.$_SESSION['role'].'/obat_form.php';
        }
        break;
}
?>