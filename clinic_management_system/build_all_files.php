<?php
// Script untuk generate semua file yang dibutuhkan

$base_path = __DIR__;

// Array file contents
$files = [
    'controllers/PasienController.php' => '<?php
session_start();
if(!isset($_SESSION["user_id"])) { header("Location: ../index.php"); exit(); }
require_once "../config/database.php";
require_once "../models/Pasien.php";
$database = new Database();
$db = $database->getConnection();
$pasien = new Pasien($db);
$action = $_GET["action"] ?? "index";
switch($action) {
    case "index":
        $stmt = $pasien->getAll();
        $data_pasien = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/pasien_list.php";
        break;
    case "create":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $pasien->no_rm = $pasien->generateNoRM();
            $pasien->nama_lengkap = $_POST["nama_lengkap"];
            $pasien->tanggal_lahir = $_POST["tanggal_lahir"];
            $pasien->jenis_kelamin = $_POST["jenis_kelamin"];
            $pasien->alamat = $_POST["alamat"];
            $pasien->no_telepon = $_POST["no_telepon"];
            $pasien->email = $_POST["email"];
            $pasien->created_by = $_SESSION["user_id"];
            if($pasien->create()) {
                header("Location: PasienController.php?success=created");
                exit();
            }
        }
        include "../views/".$_SESSION["role"]."/pasien_form.php";
        break;
    case "edit":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $pasien->id = $_POST["id"];
            $pasien->no_rm = $_POST["no_rm"];
            $pasien->nama_lengkap = $_POST["nama_lengkap"];
            $pasien->tanggal_lahir = $_POST["tanggal_lahir"];
            $pasien->jenis_kelamin = $_POST["jenis_kelamin"];
            $pasien->alamat = $_POST["alamat"];
            $pasien->no_telepon = $_POST["no_telepon"];
            $pasien->email = $_POST["email"];
            if($pasien->update()) {
                header("Location: PasienController.php?success=updated");
                exit();
            }
        } else {
            $pasien->id = $_GET["id"];
            $stmt = $pasien->getById();
            $pasien_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include "../views/".$_SESSION["role"]."/pasien_form.php";
        }
        break;
    case "delete":
        if($_SESSION["role"] == "admin") {
            $pasien->id = $_GET["id"];
            $pasien->delete();
        }
        header("Location: PasienController.php?success=deleted");
        exit();
}
?>',

    'controllers/AntrianController.php' => '<?php
session_start();
if(!isset($_SESSION["user_id"])) { header("Location: ../index.php"); exit(); }
require_once "../config/database.php";
require_once "../models/Antrian.php";
require_once "../models/Pasien.php";
$database = new Database();
$db = $database->getConnection();
$antrian = new Antrian($db);
$pasien = new Pasien($db);
$action = $_GET["action"] ?? "index";
switch($action) {
    case "index":
        $stmt = $antrian->getAll();
        $data_antrian = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/antrian_list.php";
        break;
    case "create":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $tanggal = $_POST["tanggal"];
            $antrian->no_antrian = $antrian->generateNoAntrian($tanggal);
            $antrian->pasien_id = $_POST["pasien_id"];
            $antrian->tanggal = $tanggal;
            $antrian->status = "Menunggu";
            $antrian->poli = $_POST["poli"];
            $antrian->keluhan = $_POST["keluhan"];
            $antrian->created_by = $_SESSION["user_id"];
            if($antrian->create()) {
                header("Location: AntrianController.php?success=created");
                exit();
            }
        }
        $stmt_pasien = $pasien->getAll();
        $data_pasien = $stmt_pasien->fetchAll(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/antrian_form.php";
        break;
    case "edit":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $antrian->id = $_POST["id"];
            $antrian->pasien_id = $_POST["pasien_id"];
            $antrian->tanggal = $_POST["tanggal"];
            $antrian->status = $_POST["status"];
            $antrian->poli = $_POST["poli"];
            $antrian->keluhan = $_POST["keluhan"];
            if($antrian->update()) {
                header("Location: AntrianController.php?success=updated");
                exit();
            }
        } else {
            $antrian->id = $_GET["id"];
            $stmt = $antrian->getById();
            $antrian_data = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt_pasien = $pasien->getAll();
            $data_pasien = $stmt_pasien->fetchAll(PDO::FETCH_ASSOC);
            include "../views/".$_SESSION["role"]."/antrian_form.php";
        }
        break;
    case "update_status":
        $antrian->id = $_POST["id"];
        $antrian->status = $_POST["status"];
        $antrian->updateStatus();
        header("Location: AntrianController.php");
        exit();
}
?>',

    'controllers/RekamMedisController.php' => '<?php
session_start();
if(!isset($_SESSION["user_id"])) { header("Location: ../index.php"); exit(); }
require_once "../config/database.php";
require_once "../models/RekamMedis.php";
require_once "../models/Pasien.php";
require_once "../models/Antrian.php";
$database = new Database();
$db = $database->getConnection();
$rekamMedis = new RekamMedis($db);
$pasien = new Pasien($db);
$antrian = new Antrian($db);
$action = $_GET["action"] ?? "index";
switch($action) {
    case "index":
        $stmt = $rekamMedis->getAll();
        $data_rekam_medis = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/rekam_medis_list.php";
        break;
    case "create":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $rekamMedis->pasien_id = $_POST["pasien_id"];
            $rekamMedis->antrian_id = $_POST["antrian_id"] ?? null;
            $rekamMedis->dokter_id = $_SESSION["user_id"];
            $rekamMedis->keluhan = $_POST["keluhan"];
            $rekamMedis->diagnosa = $_POST["diagnosa"];
            $rekamMedis->tindakan = $_POST["tindakan"];
            $rekamMedis->catatan = $_POST["catatan"];
            $rekamMedis->tekanan_darah = $_POST["tekanan_darah"];
            $rekamMedis->suhu_tubuh = $_POST["suhu_tubuh"];
            $rekamMedis->berat_badan = $_POST["berat_badan"];
            $rekamMedis->tinggi_badan = $_POST["tinggi_badan"];
            $rekamMedis->created_by = $_SESSION["user_id"];
            if($rekamMedis->create()) {
                if(!empty($rekamMedis->antrian_id)) {
                    $antrian->id = $rekamMedis->antrian_id;
                    $antrian->status = "Selesai";
                    $antrian->updateStatus();
                }
                header("Location: RekamMedisController.php?success=created");
                exit();
            }
        }
        $stmt_pasien = $pasien->getAll();
        $data_pasien = $stmt_pasien->fetchAll(PDO::FETCH_ASSOC);
        $stmt_antrian = $antrian->getByDate(date("Y-m-d"));
        $data_antrian = $stmt_antrian->fetchAll(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/rekam_medis_form.php";
        break;
    case "edit":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $rekamMedis->id = $_POST["id"];
            $rekamMedis->keluhan = $_POST["keluhan"];
            $rekamMedis->diagnosa = $_POST["diagnosa"];
            $rekamMedis->tindakan = $_POST["tindakan"];
            $rekamMedis->catatan = $_POST["catatan"];
            $rekamMedis->tekanan_darah = $_POST["tekanan_darah"];
            $rekamMedis->suhu_tubuh = $_POST["suhu_tubuh"];
            $rekamMedis->berat_badan = $_POST["berat_badan"];
            $rekamMedis->tinggi_badan = $_POST["tinggi_badan"];
            if($rekamMedis->update()) {
                header("Location: RekamMedisController.php?success=updated");
                exit();
            }
        } else {
            $rekamMedis->id = $_GET["id"];
            $stmt = $rekamMedis->getById();
            $rekam_medis_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include "../views/".$_SESSION["role"]."/rekam_medis_form.php";
        }
        break;
    case "view":
        $rekamMedis->id = $_GET["id"];
        $stmt = $rekamMedis->getById();
        $rekam_medis_data = $stmt->fetch(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/rekam_medis_detail.php";
        break;
}
?>',

    'controllers/ObatController.php' => '<?php
session_start();
if(!isset($_SESSION["user_id"])) { header("Location: ../index.php"); exit(); }
require_once "../config/database.php";
require_once "../models/Obat.php";
$database = new Database();
$db = $database->getConnection();
$obat = new Obat($db);
$action = $_GET["action"] ?? "index";
switch($action) {
    case "index":
        $stmt = $obat->getAll();
        $data_obat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include "../views/".$_SESSION["role"]."/obat_list.php";
        break;
    case "create":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $obat->kode_obat = $_POST["kode_obat"];
            $obat->nama_obat = $_POST["nama_obat"];
            $obat->kategori = $_POST["kategori"];
            $obat->satuan = $_POST["satuan"];
            $obat->stok = $_POST["stok"];
            $obat->harga = $_POST["harga"];
            $obat->keterangan = $_POST["keterangan"];
            $obat->created_by = $_SESSION["user_id"];
            if($obat->create()) {
                header("Location: ObatController.php?success=created");
                exit();
            }
        }
        include "../views/".$_SESSION["role"]."/obat_form.php";
        break;
    case "edit":
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $obat->id = $_POST["id"];
            $obat->kode_obat = $_POST["kode_obat"];
            $obat->nama_obat = $_POST["nama_obat"];
            $obat->kategori = $_POST["kategori"];
            $obat->satuan = $_POST["satuan"];
            $obat->stok = $_POST["stok"];
            $obat->harga = $_POST["harga"];
            $obat->keterangan = $_POST["keterangan"];
            if($obat->update()) {
                header("Location: ObatController.php?success=updated");
                exit();
            }
        } else {
            $obat->id = $_GET["id"];
            $stmt = $obat->getById();
            $obat_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include "../views/".$_SESSION["role"]."/obat_form.php";
        }
        break;
}
?>',

    'controllers/ProfileController.php' => '<?php
session_start();
if(!isset($_SESSION["user_id"])) { header("Location: ../index.php"); exit(); }
require_once "../config/database.php";
require_once "../models/User.php";
$database = new Database();
$db = $database->getConnection();
$user = new User($db);
$message = "";
$error = "";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST["change_password"])) {
        $current_password = $_POST["current_password"];
        $new_password = $_POST["new_password"];
        $confirm_password = $_POST["confirm_password"];
        $user->id = $_SESSION["user_id"];
        $stmt = $user->getById();
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        if(password_verify($current_password, $user_data["password"])) {
            if($new_password == $confirm_password) {
                if($user->changePassword($_SESSION["user_id"], $new_password)) {
                    $message = "Password berhasil diubah!";
                } else {
                    $error = "Gagal mengubah password!";
                }
            } else {
                $error = "Password baru tidak cocok!";
            }
        } else {
            $error = "Password lama salah!";
        }
    } else {
        $user->id = $_SESSION["user_id"];
        $user->username = $_POST["username"];
        $user->full_name = $_POST["full_name"];
        $user->email = $_POST["email"];
        $user->phone = $_POST["phone"];
        $user->role = $_POST["role"];
        if($user->update()) {
            $_SESSION["full_name"] = $user->full_name;
            $message = "Profil berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate profil!";
        }
    }
}
$user->id = $_SESSION["user_id"];
$stmt = $user->getById();
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);
include "../views/".$_SESSION["role"]."/profile.php";
?>',

    'controllers/logout.php' => '<?php
session_start();
session_destroy();
header("Location: ../index.php");
exit();
?>'
];

// Create all files
foreach($files as $path => $content) {
    $full_path = $base_path . '/' . $path;
    $dir = dirname($full_path);
    
    if(!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    file_put_contents($full_path, $content);
    echo "Created: $path\n";
}

echo "\nAll controller files created successfully!\n";
?>
