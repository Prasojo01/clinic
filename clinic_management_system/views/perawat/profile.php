<?php 
$page_title = "Profil & Ganti Password"; ?>
<?php include '../views/header.php'; ?>

<?php if(!empty(
    $message)): ?>
<div class="alert alert-success"><?php echo 
$message; ?></div>
<?php endif; ?>

<?php if(!empty(
    $error)): ?>
<div class="alert alert-error"><?php echo 
$error; ?></div>
<?php endif; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        <i class="fas fa-user-cog mr-2"></i>Profil & Ganti Password
    </h1>
    <p class="text-gray-600">Kelola profil dan keamanan akun Anda</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Update Profile -->
    <div class="card p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-user-edit mr-2 text-blue-500"></i>Update Profil
        </h2>
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Username</label>
                <input type="text" name="username" required class="form-input"
                       value="<?php echo 
                       $user_data['username']; ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="full_name" required class="form-input"
                       value="<?php echo 
                       $user_data['full_name']; ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" class="form-input"
                       value="<?php echo 
                       $user_data['email']; ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">No. Telepon</label>
                <input type="text" name="phone" class="form-input"
                       value="<?php echo 
                       $user_data['phone']; ?>">
            </div>

            <input type="hidden" name="role" value="<?php echo 
            $user_data['role']; ?>">

            <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg w-full">
                <i class="fas fa-save mr-2"></i>Update Profil
            </button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="card p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-key mr-2 text-green-500"></i>Ganti Password
        </h2>
        <form method="POST" action="">
            <input type="hidden" name="change_password" value="1">

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Password Lama *</label>
                <input type="password" name="current_password" required class="form-input">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Password Baru *</label>
                <input type="password" name="new_password" required class="form-input">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password Baru *</label>
                <input type="password" name="confirm_password" required class="form-input">
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg w-full">
                <i class="fas fa-lock mr-2"></i>Ganti Password
            </button>
        </form>

        <div class="mt-4 p-4 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 rounded">
            <p class="text-sm"><i class="fas fa-info-circle mr-2"></i>Password harus minimal 6 karakter</p>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>