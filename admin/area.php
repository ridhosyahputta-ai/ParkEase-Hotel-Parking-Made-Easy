<?php
require_once 'header.php';

$pesan = '';
$edit_data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_area   = $_POST['id_area'] ?? '';
    $nama_area = mysqli_real_escape_string($conn, trim($_POST['nama_area']));
    $kapasitas = (int) $_POST['kapasitas'];

    if ($id_area == '') {
        mysqli_query($conn, "INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi) VALUES ('$nama_area', $kapasitas, 0)");
        catatLog($conn, $_SESSION['id_user'], "Menambah area parkir: $nama_area (Kapasitas: $kapasitas)");
        $pesan = "Area parkir berhasil ditambahkan.";
    } else {
        $id_area = (int) $id_area;
        mysqli_query($conn, "UPDATE tb_area_parkir SET nama_area='$nama_area', kapasitas=$kapasitas WHERE id_area=$id_area");
        catatLog($conn, $_SESSION['id_user'], "Mengubah area parkir ID: $id_area ($nama_area)");
        $pesan = "Area parkir berhasil diperbarui.";
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_area_parkir WHERE id_area=$id_hapus");
    catatLog($conn, $_SESSION['id_user'], "Menghapus area parkir ID: $id_hapus");
    $pesan = "Area parkir berhasil dihapus.";
}

if (isset($_GET['edit'])) {
    $id_edit   = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE id_area=$id_edit"));
}

$areas = mysqli_query($conn, "SELECT * FROM tb_area_parkir ORDER BY id_area ASC");
?>

<div class="page-header">
    <h2>Kelola Area Parkir Hotel</h2>
</div>

<?php if ($pesan): ?>
    <div class="alert"><?= $pesan; ?></div>
<?php endif; ?>

<div class="card">
    <h4><?= $edit_data ? 'Edit Area Parkir' : 'Tambah Area Baru'; ?></h4>
    <form method="POST" action="area.php">
        <input type="hidden" name="id_area" value="<?= $edit_data['id_area'] ?? ''; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Area Parkir</label>
                <input type="text" name="nama_area" class="form-control" placeholder="Contoh: Basement 1 - VIP" value="<?= htmlspecialchars($edit_data['nama_area'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Kapasitas Maksimal (Slot)</label>
                <input type="number" name="kapasitas" class="form-control" value="<?= $edit_data['kapasitas'] ?? ''; ?>" min="1" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit_data ? 'Simpan Perubahan' : 'Tambah Area'; ?></button>
        <?php if ($edit_data): ?>
            <a href="area.php" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h4>Daftar Area Parkir</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Area</th>
                <th>Kapasitas</th>
                <th>Terisi</th>
                <th>Sisa Slot</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($a = mysqli_fetch_assoc($areas)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($a['nama_area']); ?></strong></td>
                <td><?= $a['kapasitas']; ?></td>
                <td><?= $a['terisi']; ?></td>
                <td><span class="badge badge-success"><?= $a['kapasitas'] - $a['terisi']; ?> Tersedia</span></td>
                <td>
                    <a href="area.php?edit=<?= $a['id_area']; ?>" class="btn btn-warning">Edit</a>
                    <a href="area.php?hapus=<?= $a['id_area']; ?>" class="btn btn-danger" onclick="return confirm('Hapus area ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>