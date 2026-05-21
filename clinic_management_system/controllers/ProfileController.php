<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
require_once '../config/database.php';
require_once '../models/User.php';
$database = new Database();
$db = $database->getConnection();
$user = new User($db);
$message = '';
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $user->id = $_SESSION['user_id'];
        $stmt = $user->getById();
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        if(password_verify($current_password, $user_data['password'])) {
            if($new_password == $confirm_password) {
                if($user->changePassword($_SESSION['user_id'], $new_password)) {
                    $message = 'Password berhasil diubah!';
                } else {
                    $error = 'Gagal mengubah password!';
                }
            } else {
                $error = 'Password baru tidak cocok!';
            }
        } else {
            $error = 'Password lama salah!';
        }
    } else {
        $user->id = $_SESSION['user_id'];
        $user->username = $_POST['username'];
        $user->full_name = $_POST['full_name'];
        $user->email = $_POST['email'];
        $user->phone = $_POST['phone'];
        $user->role = $_POST['role'];
        if($user->update()) {
            $_SESSION['full_name'] = $user->full_name;
            $message = 'Profil berhasil diupdate!';
        } else {
            $error = 'Gagal mengupdate profil!';
        }
    }
}
$user->id = $_SESSION['user_id'];
$stmt = $user->getById();
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);
include '../views/'.$_SESSION['role'].'/profile.php';
?>