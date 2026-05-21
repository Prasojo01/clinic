<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
require_once '../config/database.php';
require_once '../models/Antrian.php';
require_once '../models/Pasien.php';
$database = new Database();
$db = $database->getConnection();
$antrian = new Antrian($db);
$pasien = new Pasien($db);
$action = $_GET['action'] ?? 'index';
switch($action) {
    case 'index':
        $stmt = $antrian->getAll();
        $data_antrian = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../views/'.$_SESSION['role'].'/antrian_list.php';
        break;
    case 'create':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tanggal = $_POST['tanggal'];
            $antrian->no_antrian = $antrian->generateNoAntrian($tanggal);
            $antrian->pasien_id = $_POST['pasien_id'];
            $antrian->tanggal = $tanggal;
            $antrian->status = 'Menunggu';
            $antrian->poli = $_POST['poli'];
            $antrian->keluhan = $_POST['keluhan'];
            $antrian->created_by = $_SESSION['user_id'];
            if($antrian->create()) {
                header("Location: AntrianController.php?success=created");
                exit();
            }
        }
        $stmt_pasien = $pasien->getAll();
        $data_pasien = $stmt_pasien->fetchAll(PDO::FETCH_ASSOC);
        include '../views/'.$_SESSION['role'].'/antrian_form.php';
        break;
    case 'edit':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $antrian->id = $_POST['id'];
            $antrian->pasien_id = $_POST['pasien_id'];
            $antrian->tanggal = $_POST['tanggal'];
            $antrian->status = $_POST['status'];
            $antrian->poli = $_POST['poli'];
            $antrian->keluhan = $_POST['keluhan'];
            if($antrian->update()) {
                header("Location: AntrianController.php?success=updated");
                exit();
            }
        } else {
            $antrian->id = $_GET['id'];
            $stmt = $antrian->getById();
            $antrian_data = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt_pasien = $pasien->getAll();
            $data_pasien = $stmt_pasien->fetchAll(PDO::FETCH_ASSOC);
            include '../views/'.$_SESSION['role'].'/antrian_form.php';
        }
        break;
}
?>