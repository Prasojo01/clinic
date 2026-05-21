<?php $page_title = "Management User"; ?>
<?php include '../views/header.php'; ?>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle mr-2"></i>
    <?php
    switch($_GET['success']) {
        case 'created': echo 'User berhasil ditambahkan!'; break;
        case 'updated': echo 'User berhasil diupdate!'; break;
        case 'deleted': echo 'User berhasil dihapus!'; break;
    }
    ?>
</div>
<?php endif; ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            <i class="fas fa-users mr-2"></i>Management User
        </h1>
        <p class="text-gray-600">Kelola pengguna sistem</p>
    </div>
    <a href="UserController.php?action=create" class="btn-primary text-white px-6 py-3 rounded-lg">
        <i class="fas fa-plus mr-2"></i>Tambah User
    </a>
</div>

<div class="card p-6">
    <div class="mb-4">
        <input type="text" id="searchInput" onkeyup="searchTable('searchInput', 'usersTable')" 
               class="form-input" placeholder="Cari user...">
    </div>

    <div class="table-container">
        <table id="usersTable">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Username</th>
                    <th class="px-4 py-3 text-left">Nama Lengkap</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Role</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php $no = 1; foreach($users as $user): ?>
                <tr class="border-b">
                    <td class="px-4 py-3"><?php echo $no++; ?></td>
                    <td class="px-4 py-3 font-semibold"><?php echo $user['username']; ?></td>
                    <td class="px-4 py-3"><?php echo $user['full_name']; ?></td>
                    <td class="px-4 py-3"><?php echo $user['email']; ?></td>
                    <td class="px-4 py-3">
                        <span class="badge badge-info uppercase"><?php echo $user['role']; ?></span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="UserController.php?action=edit&id=<?php echo $user['id']; ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                        <a href="UserController.php?action=delete&id=<?php echo $user['id']; ?>" 
                           onclick="return confirmDelete(<?php echo $user['id']; ?>, '<?php echo $user['username']; ?>')"
                           class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>
