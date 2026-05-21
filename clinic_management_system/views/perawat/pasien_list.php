<?php $page_title = "Data Pasien"; ?>
<?php include '../views/header.php'; ?>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">Data pasien berhasil <?php echo $_GET['success'] == 'created' ? 'ditambahkan' : ($_GET['success'] == 'updated' ? 'diupdate' : 'dihapus'); ?>!</div>
<?php endif; ?>

<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2"><i class="fas fa-user-injured mr-2"></i>Data Pasien</h1>
        <p class="text-gray-600">Kelola data pasien klinik</p>
    </div>
    <a href="PasienController.php?action=create" class="btn-primary text-white px-6 py-3 rounded-lg">
        <i class="fas fa-plus mr-2"></i>Tambah Pasien
    </a>
</div>

<div class="card p-6">
    <div class="mb-4">
        <input type="text" id="searchInput" onkeyup="searchTable('searchInput', 'dataTable')" 
               class="form-input" placeholder="Cari pasien...">
    </div>
    
    <div class="table-container">
        <table id="dataTable">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left">No. RM</th>
                    <th class="px-4 py-3 text-left">Nama Lengkap</th>
                    <th class="px-4 py-3 text-left">Tanggal Lahir</th>
                    <th class="px-4 py-3 text-left">Jenis Kelamin</th>
                    <th class="px-4 py-3 text-left">No. Telepon</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach($data_pasien as $p): ?>
                <tr class="border-b">
                    <td class="px-4 py-3 font-semibold"><?php echo $p['no_rm']; ?></td>
                    <td class="px-4 py-3"><?php echo $p['nama_lengkap']; ?></td>
                    <td class="px-4 py-3"><?php echo date('d/m/Y', strtotime($p['tanggal_lahir'])); ?></td>
                    <td class="px-4 py-3"><?php echo $p['jenis_kelamin']; ?></td>
                    <td class="px-4 py-3"><?php echo $p['no_telepon']; ?></td>
                    <td class="px-4 py-3">
                        <a href="PasienController.php?action=edit&id=<?php echo $p['id']; ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="PasienController.php?action=delete&id=<?php echo $p['id']; ?>" 
                           onclick="return confirmDelete(<?php echo $p['id']; ?>, '<?php echo $p['nama_lengkap']; ?>')"
                           class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>