<?php $page_title = "Dashboard Resepsionis"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Resepsionis
    </h1>
    <p class="text-gray-600">Selamat datang, <?php echo $_SESSION['full_name']; ?>!</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-200 text-sm mb-1">Total Pasien</p>
                <h3 class="text-3xl font-bold"><?php echo $stats['total_pasien']; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-user-injured text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-pink-100 text-sm mb-1">Antrian Hari Ini</p>
                <h3 class="text-3xl font-bold"><?php echo $stats['antrian_hari_ini']; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-clipboard-list text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm mb-1">Rekam Medis</p>
                <h3 class="text-3xl font-bold"><?php echo $stats['total_rekam_medis']; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-file-medical text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm mb-1">Total Users</p>
                <h3 class="text-3xl font-bold"><?php echo $stats['total_users']; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-users text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Recent Activities -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Quick Actions -->
    <div class="card p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>Quick Actions
        </h2>
        <div class="grid grid-cols-2 gap-4">
            <a href="PasienController.php?action=create" class="btn-primary text-white p-4 rounded-lg text-center hover:shadow-lg">
                <i class="fas fa-user-plus text-2xl mb-2"></i>
                <p class="text-sm font-semibold">Tambah Pasien</p>
            </a>
            <a href="AntrianController.php?action=create" class="bg-gradient-to-br from-pink-500 to-rose-500 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-plus-circle text-2xl mb-2"></i>
                <p class="text-sm font-semibold">Buat Antrian</p>
            </a>
            <a href="UserController.php?action=create" class="bg-gradient-to-br from-green-500 to-emerald-500 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-user-cog text-2xl mb-2"></i>
                <p class="text-sm font-semibold">Tambah User</p>
            </a>
            <a href="ObatController.php?action=create" class="bg-gradient-to-br from-blue-500 to-cyan-500 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-pills text-2xl mb-2"></i>
                <p class="text-sm font-semibold">Tambah Obat</p>
            </a>
        </div>
    </div>

    <!-- System Info -->
    <div class="card p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informasi Sistem
        </h2>
        <div class="space-y-3">
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-600"><i class="fas fa-server mr-2"></i>Status Server</span>
                <span class="badge badge-success">Online</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-600"><i class="fas fa-database mr-2"></i>Database</span>
                <span class="badge badge-success">Connected</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-600"><i class="fas fa-clock mr-2"></i>Waktu Server</span>
                <span class="text-gray-800 font-semibold"><?php echo date('H:i:s'); ?></span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-600"><i class="fas fa-calendar mr-2"></i>Tanggal</span>
                <span class="text-gray-800 font-semibold"><?php echo date('d F Y'); ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Queue -->
<div class="card p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">
            <i class="fas fa-history mr-2 text-purple-500"></i>Antrian Hari Ini
        </h2>
        <a href="AntrianController.php" class="text-purple-600 hover:text-purple-800 text-sm font-semibold">
            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>

    <?php if(empty($recent_antrian)): ?>
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-3"></i>
            <p>Belum ada antrian hari ini</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-purple-600 to-purple-800">
                        <th class="px-4 py-3 text-left">No. Antrian</th>
                        <th class="px-4 py-3 text-left">No. RM</th>
                        <th class="px-4 py-3 text-left">Nama Pasien</th>
                        <th class="px-4 py-3 text-left">Poli</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php foreach($recent_antrian as $antrian): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold"><?php echo $antrian['no_antrian']; ?></td>
                        <td class="px-4 py-3"><?php echo $antrian['no_rm']; ?></td>
                        <td class="px-4 py-3"><?php echo $antrian['nama_lengkap']; ?></td>
                        <td class="px-4 py-3"><?php echo $antrian['poli']; ?></td>
                        <td class="px-4 py-3">
                            <?php
                            $badge_class = '';
                            switch($antrian['status']) {
                                case 'Menunggu': $badge_class = 'badge-warning'; break;
                                case 'Dipanggil': $badge_class = 'badge-info'; break;
                                case 'Selesai': $badge_class = 'badge-success'; break;
                                case 'Dibatalkan': $badge_class = 'badge-danger'; break;
                            }
                            ?>
                            <span class="badge <?php echo $badge_class; ?>"><?php echo $antrian['status']; ?></span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <?php echo date('H:i', strtotime($antrian['waktu_daftar'])); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/footer.php'; ?>
