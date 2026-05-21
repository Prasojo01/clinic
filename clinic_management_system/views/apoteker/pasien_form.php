<?php       $page_title = isset($pasien_data) ? "Edit Pasien" : "Tambah Pasien"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6">
    <a href="PasienController.php" class="text-purple-600 hover:text-purple-800">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<div class="max-w-3xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-user-<?php echo isset($pasien_data) ? 'edit' : 'plus'; ?> mr-2"></i>
            <?php echo isset($pasien_data) ? 'Edit Data Pasien' : 'Tambah Pasien Baru'; ?>
        </h1>

        <form method="POST" action="">
            <?php if(isset($pasien_data)): ?>
            <input type="hidden" name="id" value="<?php echo $pasien_data['id']; ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">No. RM</label>
                    <input type="text" name="no_rm" required class="form-input bg-gray-100" 
                           value="<?php echo $pasien_data['no_rm'] ?? '(Auto Generate)'; ?>" readonly>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" required class="form-input"
                           value="<?php echo $pasien_data['nama_lengkap'] ?? ''; ?>">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" required class="form-input"
                           value="<?php echo $pasien_data['tanggal_lahir'] ?? ''; ?>">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="form-input">
                        <option value="">Pilih</option>
                        <option value="Laki-laki" <?php echo (isset($pasien_data) && $pasien_data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php echo (isset($pasien_data) && $pasien_data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                <textarea name="alamat" rows="3" class="form-input"><?php echo $pasien_data['alamat'] ?? ''; ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-input"
                           value="<?php echo $pasien_data['no_telepon'] ?? ''; ?>">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" class="form-input"
                           value="<?php echo $pasien_data['email'] ?? ''; ?>">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg flex-1">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <a href="PasienController.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 text-center">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../views/footer.php'; ?>