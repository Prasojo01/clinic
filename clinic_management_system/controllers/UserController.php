<?php
session_start();

// Check login and admin role
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$action = $_GET['action'] ?? 'index';
$message = '';
$error = '';

switch($action) {
    case 'index':
        $stmt = $user->getAll();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../views/admin/users.php';
        break;

    case 'create':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user->username = $_POST['username'];
            $user->password = $_POST['password'];
            $user->full_name = $_POST['full_name'];
            $user->email = $_POST['email'];
            $user->phone = $_POST['phone'];
            $user->role = $_POST['role'];

            if($user->create()) {
                header("Location: UserController.php?success=created");
                exit();
            } else {
                $error = "Gagal menambahkan user!";
            }
        }
        include '../views/admin/user_form.php';
        break;

    case 'edit':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user->id = $_POST['id'];
            $user->username = $_POST['username'];
            $user->password = $_POST['password'];
            $user->full_name = $_POST['full_name'];
            $user->email = $_POST['email'];
            $user->phone = $_POST['phone'];
            $user->role = $_POST['role'];

            if($user->update()) {
                header("Location: UserController.php?success=updated");
                exit();
            } else {
                $error = "Gagal mengupdate user!";
            }
        } else {
            $user->id = $_GET['id'];
            $stmt = $user->getById();
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            include '../views/admin/user_form.php';
        }
        break;

    case 'delete':
        $user->id = $_GET['id'];
        if($user->delete()) {
            header("Location: UserController.php?success=deleted");
        } else {
            header("Location: UserController.php?error=delete_failed");
        }
        exit();
        break;
}
?>
