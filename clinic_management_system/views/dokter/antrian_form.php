<?php $page_title = isset($antrian_data) ? "Edit Antrian" : "Buat Antrian"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6">
    <a href="AntrianController.php" class="text-purple-600"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
</div>

<div class="max-w-3xl mx-auto card p-8">
    <h1 class="text-2xl font-bold mb-6"><i class="fas fa-clipboard-list mr-2"></i>Form Antrian</h1>
    <form method="POST">
        <?php if(isset($antrian_data)): ?>
        <input type="hidden" name="id" value="<?php echo $antrian_data['id']; ?>">
        <?php endif; ?>
        
        <div class="mb-4">
            <label class="block font-semibold mb-2">Pasien *</label>
            <select name="pasien_id" required class="form-input">
                <option value="">Pilih Pasien</option>
                <?php foreach($data_pasien as $p): ?>
                <option value="<?php echo $p['id']; ?>" <?php echo (isset($antrian_data) && $antrian_data['pasien_id'] == $p['id']) ? 'selected' : ''; ?>>
                    <?php echo $p['no_rm'] . ' - ' . $p['nama_lengkap']; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-semibold mb-2">Tanggal *</label>
                <input type="date" name="tanggal" required class="form-input"
                       value="<?php echo $antrian_data['tanggal'] ?? date('Y-m-d'); ?>">
            </div>
            <div>
                <label class="block font-semibold mb-2">Poli *</label>
                <select name="poli" required class="form-input">
                    <option value="Umum" <?php echo (isset($antrian_data) && $antrian_data['poli'] == 'Umum') ? 'selected' : ''; ?>>Poli Umum</option>
                    <option value="Gigi" <?php echo (isset($antrian_data) && $antrian_data['poli'] == 'Gigi') ? 'selected' : ''; ?>>Poli Gigi</option>
                    <option value="KIA" <?php echo (isset($antrian_data) && $antrian_data['poli'] == 'KIA') ? 'selected' : ''; ?>>Poli KIA</option>
                </select>
            </div>
        </div>

        <?php if(isset($antrian_data)): ?>
        <div class="mb-4">
            <label class="block font-semibold mb-2">Status</label>
            <select name="status" class="form-input">
                <option value="Menunggu" <?php echo $antrian_data['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="Dipanggil" <?php echo $antrian_data['status'] == 'Dipanggil' ? 'selected' : ''; ?>>Dipanggil</option>
                <option value="Selesai" <?php echo $antrian_data['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                <option value="Dibatalkan" <?php echo $antrian_data['status'] == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>
        </div>
        <?php endif; ?>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Keluhan</label>
            <textarea name="keluhan" rows="3" class="form-input"><?php echo $antrian_data['keluhan'] ?? ''; ?></textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg flex-1">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
            <a href="AntrianController.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../views/footer.php'; ?>