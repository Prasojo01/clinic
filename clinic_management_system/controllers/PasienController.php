<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
require_once '../config/database.php';
require_once '../models/Pasien.php';
$database = new Database();
$db = $database->getConnection();
$pasien = new Pasien($db);
$action = $_GET['action'] ?? 'index';
switch($action) {
    case 'index':
        $stmt = $pasien->getAll();
        $data_pasien = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../views/'.$_SESSION['role'].'/pasien_list.php';
        break;
    case 'create':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pasien->no_rm = $pasien->generateNoRM();
            $pasien->nama_lengkap = $_POST['nama_lengkap'];
            $pasien->tanggal_lahir = $_POST['tanggal_lahir'];
            $pasien->jenis_kelamin = $_POST['jenis_kelamin'];
            $pasien->alamat = $_POST['alamat'];
            $pasien->no_telepon = $_POST['no_telepon'];
            $pasien->email = $_POST['email'];
            $pasien->created_by = $_SESSION['user_id'];
            if($pasien->create()) {
                header("Location: PasienController.php?success=created");
                exit();
            }
        }
        include '../views/'.$_SESSION['role'].'/pasien_form.php';
        break;
    case 'edit':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pasien->id = $_POST['id'];
            $pasien->no_rm = $_POST['no_rm'];
            $pasien->nama_lengkap = $_POST['nama_lengkap'];
            $pasien->tanggal_lahir = $_POST['tanggal_lahir'];
            $pasien->jenis_kelamin = $_POST['jenis_kelamin'];
            $pasien->alamat = $_POST['alamat'];
            $pasien->no_telepon = $_POST['no_telepon'];
            $pasien->email = $_POST['email'];
            if($pasien->update()) {
                header("Location: PasienController.php?success=updated");
                exit();
            }
        } else {
            $pasien->id = $_GET['id'];
            $stmt = $pasien->getById();
            $pasien_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include '../views/'.$_SESSION['role'].'/pasien_form.php';
        }
        break;
    case 'delete':
        if($_SESSION['role'] == 'admin') {
            $pasien->id = $_GET['id'];
            $pasien->delete();
        }
        header("Location: PasienController.php?success=deleted");
        exit();
}
?>
