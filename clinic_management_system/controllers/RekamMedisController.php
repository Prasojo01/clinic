<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
require_once '../config/database.php';
require_once '../models/RekamMedis.php';
require_once '../models/Pasien.php';
require_once '../models/Antrian.php';
$database = new Database();
$db = $database->getConnection();
$rekamMedis = new RekamMedis($db);
$pasien = new Pasien($db);
$antrian = new Antrian($db);
$action = $_GET['action'] ?? 'index';
switch($action) {
    case 'index':
        $stmt = $rekamMedis->getAll();
        $data_rekam_medis = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../views/'.$_SESSION['role'].'/rekam_medis_list.php';
        break;
    case 'create':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $rekamMedis->pasien_id = $_POST['pasien_id'];
            $rekamMedis->antrian_id = $_POST['antrian_id'] ?? null;
            $rekamMedis->dokter_id = $_SESSION['user_id'];
            $rekamMedis->keluhan = $_POST['keluhan'];
            $rekamMedis->diagnosa = $_POST['diagnosa'];
            $rekamMedis->tindakan = $_POST['tindakan'];
            $rekamMedis->catatan = $_POST['catatan'];
            $rekamMedis->tekanan_darah = $_POST['tekanan_darah'];
            $rekamMedis->suhu_tubuh = $_POST['suhu_tubuh'];
            $rekamMedis->berat_badan = $_POST['berat_badan'];
            $rekamMedis->tinggi_badan = $_POST['tinggi_badan'];
            $rekamMedis->created_by = $_SESSION['user_id'];
            if($rekamMedis->create()) {
                if(!empty($rekamMedis->antrian_id)) {
                    $antrian->id = $rekamMedis->antrian_id;
                    $antrian->status = 'Selesai';
                    $antrian->updateStatus();
                }
                header("Location: RekamMedisController.php?success=created");
                exit();
            }
        }
        $stmt_pasien = $pasien->getAll();
        $data_pasien = $stmt_pasien->fetchAll(PDO::FETCH_ASSOC);
        $stmt_antrian = $antrian->getByDate(date('Y-m-d'));
        $data_antrian = $stmt_antrian->fetchAll(PDO::FETCH_ASSOC);
        include '../views/'.$_SESSION['role'].'/rekam_medis_form.php';
        break;
    case 'edit':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $rekamMedis->id = $_POST['id'];
            $rekamMedis->keluhan = $_POST['keluhan'];
            $rekamMedis->diagnosa = $_POST['diagnosa'];
            $rekamMedis->tindakan = $_POST['tindakan'];
            $rekamMedis->catatan = $_POST['catatan'];
            $rekamMedis->tekanan_darah = $_POST['tekanan_darah'];
            $rekamMedis->suhu_tubuh = $_POST['suhu_tubuh'];
            $rekamMedis->berat_badan = $_POST['berat_badan'];
            $rekamMedis->tinggi_badan = $_POST['tinggi_badan'];
            if($rekamMedis->update()) {
                header("Location: RekamMedisController.php?success=updated");
                exit();
            }
        } else {
            $rekamMedis->id = $_GET['id'];
            $stmt = $rekamMedis->getById();
            $rekam_medis_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include '../views/'.$_SESSION['role'].'/rekam_medis_form.php';
        }
        break;
}
?>