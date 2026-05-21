<?php $page_title = "Antrian"; ?>
<?php include '../views/header.php'; ?>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">Antrian berhasil diproses!</div>
<?php endif; ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2"><i class="fas fa-clipboard-list mr-2"></i>Data Antrian</h1>
    </div>
    <a href="AntrianController.php?action=create" class="btn-primary text-white px-6 py-3 rounded-lg">
        <i class="fas fa-plus mr-2"></i>Buat Antrian
    </a>
</div>

<div class="card p-6">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left">No. Antrian</th>
                    <th class="px-4 py-3 text-left">Pasien</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Poli</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach($data_antrian as $a): ?>
                <tr class="border-b">
                    <td class="px-4 py-3 font-semibold"><?php echo $a['no_antrian']; ?></td>
                    <td class="px-4 py-3"><?php echo $a['nama_lengkap']; ?></td>
                    <td class="px-4 py-3"><?php echo date('d/m/Y', strtotime($a['tanggal'])); ?></td>
                    <td class="px-4 py-3"><?php echo $a['poli']; ?></td>
                    <td class="px-4 py-3"><span class="badge badge-info"><?php echo $a['status']; ?></span></td>
                    <td class="px-4 py-3">
                        <a href="AntrianController.php?action=edit&id=<?php echo $a['id']; ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>