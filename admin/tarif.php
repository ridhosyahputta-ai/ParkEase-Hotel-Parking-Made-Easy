<?php
require_once 'header.php';

$pesan = '';
$edit_data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tarif        = $_POST['id_tarif'] ?? '';
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $tarif_per_jam   = (float) $_POST['tarif_per_jam'];

    if ($id_tarif == '') {
        mysqli_query($conn, "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) VALUES ('$jenis_kendaraan', $tarif_per_jam)");
        catatLog($conn, $_SESSION['id_user'], "Menambah tarif parkir: $jenis_kendaraan (Rp $tarif_per_jam/jam)");
        $pesan = "Tarif parkir berhasil ditambahkan.";
    } else {
        $id_tarif = (int) $id_tarif;
        mysqli_query($conn, "UPDATE tb_tarif SET jenis_kendaraan='$jenis_kendaraan', tarif_per_jam=$tarif_per_jam WHERE id_tarif=$id_tarif");
        catatLog($conn, $_SESSION['id_user'], "Mengubah tarif parkir ID: $id_tarif");
        $pesan = "Tarif parkir berhasil diperbarui.";
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_tarif WHERE id_tarif=$id_hapus");
    catatLog($conn, $_SESSION['id_user'], "Menghapus tarif parkir ID: $id_hapus");
    $pesan = "Tarif parkir berhasil dihapus.";
}

if (isset($_GET['edit'])) {
    $id_edit   = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_tarif WHERE id_tarif=$id_edit"));
}

$tarifs = mysqli_query($conn, "SELECT * FROM tb_tarif ORDER BY id_tarif ASC");
?>

<div class="page-header">
    <h2>Kelola Tarif Parkir</h2>
</div>

<?php if ($pesan): ?>
    <div class="alert"><?= $pesan; ?></div>
<?php endif; ?>

<div class="card">
    <h4><?= $edit_data ? 'Edit Tarif Parkir' : 'Tambah Tarif Baru'; ?></h4>
    <form method="POST" action="tarif.php">
        <input type="hidden" name="id_tarif" value="<?= $edit_data['id_tarif'] ?? ''; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" class="form-control" required>
                    <option value="motor" <?= ($edit_data['jenis_kendaraan'] ?? '') === 'motor' ? 'selected' : ''; ?>>Motor</option>
                    <option value="mobil" <?= ($edit_data['jenis_kendaraan'] ?? '') === 'mobil' ? 'selected' : ''; ?>>Mobil</option>
                    <option value="lainnya" <?= ($edit_data['jenis_kendaraan'] ?? '') === 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tarif Per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" class="form-control" value="<?= $edit_data['tarif_per_jam'] ?? ''; ?>" min="0" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit_data ? 'Simpan Perubahan' : 'Tambah Tarif'; ?></button>
        <?php if ($edit_data): ?>
            <a href="tarif.php" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h4>Daftar Tarif Berlaku</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Kendaraan</th>
                <th>Tarif Per Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($t = mysqli_fetch_assoc($tarifs)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td style="text-transform: capitalize;"><strong><?= htmlspecialchars($t['jenis_kendaraan']); ?></strong></td>
                <td>Rp <?= number_format($t['tarif_per_jam'], 0, ',', '.'); ?></td>
                <td>
                    <a href="tarif.php?edit=<?= $t['id_tarif']; ?>" class="btn btn-warning">Edit</a>
                    <a href="tarif.php?hapus=<?= $t['id_tarif']; ?>" class="btn btn-danger" onclick="return confirm('Hapus tarif ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>