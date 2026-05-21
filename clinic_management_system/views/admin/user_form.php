<?php $page_title = isset($user_data) ? "Edit User" : "Tambah User"; ?>
<?php include '../views/header.php'; ?>

<div class="mb-6">
    <a href="UserController.php" class="text-purple-600 hover:text-purple-800">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-user-<?php echo isset($user_data) ? 'edit' : 'plus'; ?> mr-2"></i>
            <?php echo isset($user_data) ? 'Edit User' : 'Tambah User Baru'; ?>
        </h1>

        <form method="POST" action="">
            <?php if(isset($user_data)): ?>
            <input type="hidden" name="id" value="<?php echo $user_data['id']; ?>">
            <?php endif; ?>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Username *</label>
                <input type="text" name="username" required class="form-input"
                       value="<?php echo $user_data['username'] ?? ''; ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">
                    Password <?php echo isset($user_data) ? '(Kosongkan jika tidak diubah)' : '*'; ?>
                </label>
                <input type="password" name="password" <?php echo !isset($user_data) ? 'required' : ''; ?> 
                       class="form-input" placeholder="Minimal 6 karakter">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap *</label>
                <input type="text" name="full_name" required class="form-input"
                       value="<?php echo $user_data['full_name'] ?? ''; ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" class="form-input"
                       value="<?php echo $user_data['email'] ?? ''; ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">No. Telepon</label>
                <input type="text" name="phone" class="form-input"
                       value="<?php echo $user_data['phone'] ?? ''; ?>">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Role *</label>
                <select name="role" required class="form-input">
                    <option value="">Pilih Role</option>
                    <option value="dokter" <?php echo (isset($user_data) && $user_data['role'] == 'dokter') ? 'selected' : ''; ?>>Dokter</option>
                    <option value="perawat" <?php echo (isset($user_data) && $user_data['role'] == 'perawat') ? 'selected' : ''; ?>>Perawat</option>
                    <option value="apoteker" <?php echo (isset($user_data) && $user_data['role'] == 'apoteker') ? 'selected' : ''; ?>>Apoteker</option>
                    <option value="resepsionis" <?php echo (isset($user_data) && $user_data['role'] == 'resepsionis') ? 'selected' : ''; ?>>Resepsionis</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg flex-1">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <a href="UserController.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 text-center">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../views/footer.php'; ?>
