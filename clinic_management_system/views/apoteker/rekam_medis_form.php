<?php $page_title = isset($rekam_medis_data) ? "Edit Rekam Medis" : "Input Rekam Medis"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6">
    <a href="RekamMedisController.php" class="text-purple-600"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
</div>

<div class="max-w-4xl mx-auto card p-8">
    <h1 class="text-2xl font-bold mb-6"><i class="fas fa-file-medical mr-2"></i>Form Rekam Medis</h1>
    <form method="POST">
        <?php if(isset($rekam_medis_data)): ?>
        <input type="hidden" name="id" value="<?php echo $rekam_medis_data['id']; ?>">
        <?php endif; ?>
        
        <?php if(!isset($rekam_medis_data)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-semibold mb-2">Pasien *</label>
                <select name="pasien_id" required class="form-input">
                    <option value="">Pilih Pasien</option>
                    <?php foreach($data_pasien as $p): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo $p['no_rm'] . ' - ' . $p['nama_lengkap']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-2">Dari Antrian (Optional)</label>
                <select name="antrian_id" class="form-input">
                    <option value="">-</option>
                    <?php foreach($data_antrian as $a): ?>
                    <option value="<?php echo $a['id']; ?>"><?php echo $a['no_antrian'] . ' - ' . $a['nama_lengkap']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
            <div>
                <label class="block font-semibold mb-2">Tekanan Darah</label>
                <input type="text" name="tekanan_darah" class="form-input" placeholder="120/80"
                       value="<?php echo $rekam_medis_data['tekanan_darah'] ?? ''; ?>">
            </div>
            <div>
                <label class="block font-semibold mb-2">Suhu (°C)</label>
                <input type="text" name="suhu_tubuh" class="form-input" placeholder="36.5"
                       value="<?php echo $rekam_medis_data['suhu_tubuh'] ?? ''; ?>">
            </div>
            <div>
                <label class="block font-semibold mb-2">Berat (kg)</label>
                <input type="text" name="berat_badan" class="form-input" placeholder="65"
                       value="<?php echo $rekam_medis_data['berat_badan'] ?? ''; ?>">
            </div>
            <div>
                <label class="block font-semibold mb-2">Tinggi (cm)</label>
                <input type="text" name="tinggi_badan" class="form-input" placeholder="170"
                       value="<?php echo $rekam_medis_data['tinggi_badan'] ?? ''; ?>">
            </div>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Keluhan *</label>
            <textarea name="keluhan" required rows="2" class="form-input"><?php echo $rekam_medis_data['keluhan'] ?? ''; ?></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Diagnosa *</label>
            <textarea name="diagnosa" required rows="3" class="form-input"><?php echo $rekam_medis_data['diagnosa'] ?? ''; ?></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Tindakan</label>
            <textarea name="tindakan" rows="2" class="form-input"><?php echo $rekam_medis_data['tindakan'] ?? ''; ?></textarea>
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Catatan</label>
            <textarea name="catatan" rows="2" class="form-input"><?php echo $rekam_medis_data['catatan'] ?? ''; ?></textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg flex-1">
                <i class="fas fa-save mr-2"></i>Simpan Rekam Medis
            </button>
            <a href="RekamMedisController.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg text-center">Batal</a>
        </div>
    </form>
</div>

<?php include '../views/footer.php'; ?>