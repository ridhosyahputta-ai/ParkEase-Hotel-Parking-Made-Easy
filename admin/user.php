<?php
require_once 'header.php';

$pesan = '';
$edit_data = null;

// Tambah atau Update User
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user      = $_POST['id_user'] ?? '';
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $username     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $role         = mysqli_real_escape_string($conn, $_POST['role']);
    $status_aktif = (int) $_POST['status_aktif'];
    $password     = $_POST['password'];

    if ($id_user == '') {
        // Tambah baru
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql  = "INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif) 
                 VALUES ('$nama_lengkap', '$username', '$hash', '$role', $status_aktif)";
        if (mysqli_query($conn, $sql)) {
            catatLog($conn, $_SESSION['id_user'], "Menambah user baru: $username ($role)");
            $pesan = "User baru berhasil ditambahkan.";
        }
    } else {
        // Update user
        $id_user = (int) $id_user;
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql  = "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username', password='$hash', role='$role', status_aktif=$status_aktif WHERE id_user=$id_user";
        } else {
            $sql  = "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username', role='$role', status_aktif=$status_aktif WHERE id_user=$id_user";
        }
        if (mysqli_query($conn, $sql)) {
            catatLog($conn, $_SESSION['id_user'], "Mengubah data user ID: $id_user ($username)");
            $pesan = "Data user berhasil diperbarui.";
        }
    }
}

// Hapus User
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if ($id_hapus != $_SESSION['id_user']) {
        mysqli_query($conn, "DELETE FROM tb_user WHERE id_user=$id_hapus");
        catatLog($conn, $_SESSION['id_user'], "Menghapus user ID: $id_hapus");
        $pesan = "User berhasil dihapus.";
    }
}

// Ambil data untuk mode Edit
if (isset($_GET['edit'])) {
    $id_edit   = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user=$id_edit"));
}

$users = mysqli_query($conn, "SELECT * FROM tb_user ORDER BY id_user DESC");
$roles = getDaftarRole();
?>

<div class="page-header">
    <h2>Kelola Data User</h2>
</div>

<?php if ($pesan): ?>
    <div class="alert"><?= $pesan; ?></div>
<?php endif; ?>

<div class="card">
    <h4><?= $edit_data ? 'Edit User' : 'Tambah User Baru'; ?></h4>
    <form method="POST" action="user.php">
        <input type="hidden" name="id_user" value="<?= $edit_data['id_user'] ?? ''; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($edit_data['nama_lengkap'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($edit_data['username'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Password <?= $edit_data ? '(Kosongkan jika tetap)' : ''; ?></label>
                <input type="password" name="password" class="form-control" <?= $edit_data ? '' : 'required'; ?>>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <?php foreach ($roles as $key => $label): ?>
                        <option value="<?= $key; ?>" <?= ($edit_data['role'] ?? '') === $key ? 'selected' : ''; ?>><?= $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Status Aktif</label>
                <select name="status_aktif" class="form-control">
                    <option value="1" <?= ($edit_data['status_aktif'] ?? 1) == 1 ? 'selected' : ''; ?>>Aktif</option>
                    <option value="0" <?= ($edit_data['status_aktif'] ?? 1) == 0 ? 'selected' : ''; ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit_data ? 'Simpan Perubahan' : 'Tambah User'; ?></button>
        <?php if ($edit_data): ?>
            <a href="user.php" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h4>Daftar Pengguna</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($u['nama_lengkap']); ?></strong></td>
                <td><?= htmlspecialchars($u['username']); ?></td>
                <td><?= htmlspecialchars($roles[$u['role']] ?? $u['role']); ?></td>
                <td>
                    <?php if ($u['status_aktif'] == 1): ?>
                        <span class="badge badge-success">Aktif</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Nonaktif</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="user.php?edit=<?= $u['id_user']; ?>" class="btn btn-warning">Edit</a>
                    <?php if ($u['id_user'] != $_SESSION['id_user']): ?>
                        <a href="user.php?hapus=<?= $u['id_user']; ?>" class="btn btn-danger" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>