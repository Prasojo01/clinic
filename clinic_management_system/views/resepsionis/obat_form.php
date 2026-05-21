<?php $page_title = isset($obat_data) ? "Edit Obat" : "Tambah Obat"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6">
    <a href="ObatController.php" class="text-purple-600"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
</div>

<div class="max-w-3xl mx-auto card p-8">
    <h1 class="text-2xl font-bold mb-6"><i class="fas fa-pills mr-2"></i>Form Obat</h1>
    <form method="POST">
        <?php if(isset($obat_data)): ?>
        <input type="hidden" name="id" value="<?php echo $obat_data['id']; ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-semibold mb-2">Kode Obat *</label>
                <input type="text" name="kode_obat" required class="form-input"
                       value="<?php echo $obat_data['kode_obat'] ?? ''; ?>">
            </div>
            <div>
                <label class="block font-semibold mb-2">Nama Obat *</label>
                <input type="text" name="nama_obat" required class="form-input"
                       value="<?php echo $obat_data['nama_obat'] ?? ''; ?>">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block font-semibold mb-2">Kategori</label>
                <input type="text" name="kategori" class="form-input"
                       value="<?php echo $obat_data['kategori'] ?? ''; ?>">
            </div>
            <div>
                <label class="block font-semibold mb-2">Satuan *</label>
                <select name="satuan" required class="form-input">
                    <option value="Tablet" <?php echo (isset($obat_data) && $obat_data['satuan'] == 'Tablet') ? 'selected' : ''; ?>>Tablet</option>
                    <option value="Kapsul" <?php echo (isset($obat_data) && $obat_data['satuan'] == 'Kapsul') ? 'selected' : ''; ?>>Kapsul</option>
                    <option value="Botol" <?php echo (isset($obat_data) && $obat_data['satuan'] == 'Botol') ? 'selected' : ''; ?>>Botol</option>
                    <option value="Sachet" <?php echo (isset($obat_data) && $obat_data['satuan'] == 'Sachet') ? 'selected' : ''; ?>>Sachet</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-2">Stok *</label>
                <input type="number" name="stok" required class="form-input"
                       value="<?php echo $obat_data['stok'] ?? '0'; ?>">
            </div>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Harga *</label>
            <input type="number" name="harga" required class="form-input"
                   value="<?php echo $obat_data['harga'] ?? ''; ?>">
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Keterangan</label>
            <textarea name="keterangan" rows="3" class="form-input"><?php echo $obat_data['keterangan'] ?? ''; ?></textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg flex-1">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
            <a href="ObatController.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../views/footer.php'; ?>