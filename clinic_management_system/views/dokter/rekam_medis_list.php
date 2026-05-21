<?php $page_title = "Rekam Medis"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-file-medical mr-2"></i>Rekam Medis</h1>
    <?php if($_SESSION['role'] == 'dokter' || $_SESSION['role'] == 'perawat'): ?>
    <a href="RekamMedisController.php?action=create" class="btn-primary text-white px-6 py-3 rounded-lg">
        <i class="fas fa-plus mr-2"></i>Tambah Rekam Medis
    </a>
    <?php endif; ?>
</div>

<div class="card p-6">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">No. RM</th>
                    <th class="px-4 py-3 text-left">Pasien</th>
                    <th class="px-4 py-3 text-left">Dokter</th>
                    <th class="px-4 py-3 text-left">Diagnosa</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach($data_rekam_medis as $rm): ?>
                <tr class="border-b">
                    <td class="px-4 py-3"><?php echo date('d/m/Y', strtotime($rm['tanggal_periksa'])); ?></td>
                    <td class="px-4 py-3 font-semibold"><?php echo $rm['no_rm']; ?></td>
                    <td class="px-4 py-3"><?php echo $rm['nama_lengkap']; ?></td>
                    <td class="px-4 py-3"><?php echo $rm['dokter_name']; ?></td>
                    <td class="px-4 py-3"><?php echo substr($rm['diagnosa'], 0, 50); ?>...</td>
                    <td class="px-4 py-3">
                        <a href="RekamMedisController.php?action=edit&id=<?php echo $rm['id']; ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>