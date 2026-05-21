<?php $page_title = "Data Obat"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-pills mr-2"></i>Data Obat</h1>
    <a href="ObatController.php?action=create" class="btn-primary text-white px-6 py-3 rounded-lg">
        <i class="fas fa-plus mr-2"></i>Tambah Obat
    </a>
</div>

<div class="card p-6">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left">Kode</th>
                    <th class="px-4 py-3 text-left">Nama Obat</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">Stok</th>
                    <th class="px-4 py-3 text-left">Harga</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach($data_obat as $o): ?>
                <tr class="border-b">
                    <td class="px-4 py-3 font-semibold"><?php echo $o['kode_obat']; ?></td>
                    <td class="px-4 py-3"><?php echo $o['nama_obat']; ?></td>
                    <td class="px-4 py-3"><?php echo $o['kategori']; ?></td>
                    <td class="px-4 py-3"><?php echo $o['stok'] . ' ' . $o['satuan']; ?></td>
                    <td class="px-4 py-3">Rp <?php echo number_format($o['harga'], 0, ',', '.'); ?></td>
                    <td class="px-4 py-3">
                        <a href="ObatController.php?action=edit&id=<?php echo $o['id']; ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>