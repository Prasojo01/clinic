<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - Klinik Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .sidebar {
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-menu a {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.2);
            border-left-color: #fff;
            transform: translateX(5px);
        }

        .main-content {
            transition: margin-left 0.3s ease;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #f3f4f6;
        }

        .mobile-menu {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                z-index: 1000;
                height: 100vh;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .mobile-menu {
                display: block;
            }

            .stat-card {
                margin-bottom: 1rem;
            }
        }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success { background: #10b981; color: white; }
        .badge-warning { background: #f59e0b; color: white; }
        .badge-danger { background: #ef4444; color: white; }
        .badge-info { background: #3b82f6; color: white; }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu fixed top-4 left-4 z-50">
        <button onclick="toggleSidebar()" class="bg-purple-600 text-white p-3 rounded-lg shadow-lg">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar fixed left-0 top-0 w-64 h-screen overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-center mb-8">
                <div class="text-center">
                    <i class="fas fa-hospital-alt text-4xl text-white mb-2"></i>
                    <h2 class="text-xl font-bold text-white">Klinik Sehat</h2>
                    <p class="text-purple-200 text-sm">Sistem Manajemen</p>
                </div>
            </div>

            <!-- User Info -->
            <div class="bg-white bg-opacity-20 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <div class="bg-white rounded-full p-3 mr-3">
                        <i class="fas fa-user text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm"><?php echo $_SESSION['full_name']; ?></p>
                        <p class="text-purple-200 text-xs uppercase"><?php echo $_SESSION['role']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Menu -->
            <nav class="sidebar-menu">
                <?php 
                $current_page = basename($_SERVER['PHP_SELF']);
                $menu_items = [];
                
                // Menu sesuai role
                if($_SESSION['role'] == 'admin') {
                    $menu_items = [
                        ['icon' => 'tachometer-alt', 'text' => 'Dashboard', 'file' => 'DashboardController.php'],
                        ['icon' => 'users', 'text' => 'Management User', 'file' => 'UserController.php'],
                        ['icon' => 'user-injured', 'text' => 'Data Pasien', 'file' => 'PasienController.php'],
                        ['icon' => 'clipboard-list', 'text' => 'Antrian', 'file' => 'AntrianController.php'],
                        ['icon' => 'file-medical', 'text' => 'Rekam Medis', 'file' => 'RekamMedisController.php'],
                        ['icon' => 'pills', 'text' => 'Data Obat', 'file' => 'ObatController.php'],
                    ];
                } elseif($_SESSION['role'] == 'dokter') {
                    $menu_items = [
                        ['icon' => 'tachometer-alt', 'text' => 'Dashboard', 'file' => 'DashboardController.php'],
                        ['icon' => 'clipboard-list', 'text' => 'Antrian Pasien', 'file' => 'AntrianController.php'],
                        ['icon' => 'file-medical', 'text' => 'Rekam Medis', 'file' => 'RekamMedisController.php'],
                        ['icon' => 'user-injured', 'text' => 'Data Pasien', 'file' => 'PasienController.php'],
                    ];
                } elseif($_SESSION['role'] == 'perawat') {
                    $menu_items = [
                        ['icon' => 'tachometer-alt', 'text' => 'Dashboard', 'file' => 'DashboardController.php'],
                        ['icon' => 'clipboard-list', 'text' => 'Antrian', 'file' => 'AntrianController.php'],
                        ['icon' => 'file-medical', 'text' => 'Rekam Medis', 'file' => 'RekamMedisController.php'],
                        ['icon' => 'user-injured', 'text' => 'Data Pasien', 'file' => 'PasienController.php'],
                    ];
                } elseif($_SESSION['role'] == 'apoteker') {
                    $menu_items = [
                        ['icon' => 'tachometer-alt', 'text' => 'Dashboard', 'file' => 'DashboardController.php'],
                        ['icon' => 'pills', 'text' => 'Data Obat', 'file' => 'ObatController.php'],
                        ['icon' => 'prescription', 'text' => 'Resep', 'file' => 'ResepController.php'],
                    ];
                } elseif($_SESSION['role'] == 'resepsionis') {
                    $menu_items = [
                        ['icon' => 'tachometer-alt', 'text' => 'Dashboard', 'file' => 'DashboardController.php'],
                        ['icon' => 'user-injured', 'text' => 'Data Pasien', 'file' => 'PasienController.php'],
                        ['icon' => 'clipboard-list', 'text' => 'Antrian', 'file' => 'AntrianController.php'],
                    ];
                }
                
                foreach($menu_items as $item):
                    $active = ($current_page == $item['file']) ? 'active' : '';
                ?>
                <a href="<?php echo $item['file']; ?>" class="<?php echo $active; ?> flex items-center px-4 py-3 text-white hover:bg-white hover:bg-opacity-20 rounded-lg mb-2">
                    <i class="fas fa-<?php echo $item['icon']; ?> mr-3 w-5"></i>
                    <span><?php echo $item['text']; ?></span>
                </a>
                <?php endforeach; ?>

                <div class="border-t border-purple-300 my-4"></div>

                <!-- Profile & Logout -->
                <a href="ProfileController.php" class="flex items-center px-4 py-3 text-white hover:bg-white hover:bg-opacity-20 rounded-lg mb-2">
                    <i class="fas fa-user-cog mr-3 w-5"></i>
                    <span>Profil & Ganti Password</span>
                </a>

                <a href="logout.php" class="flex items-center px-4 py-3 text-white hover:bg-red-500 hover:bg-opacity-80 rounded-lg">
                    <i class="fas fa-sign-out-alt mr-3 w-5"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content ml-64 p-8">
