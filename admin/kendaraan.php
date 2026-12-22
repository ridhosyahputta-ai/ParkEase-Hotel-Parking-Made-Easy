<?php
require_once 'header.php';

$pesan = '';
$edit_data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kendaraan    = $_POST['id_kendaraan'] ?? '';
    $plat_nomor      = mysqli_real_escape_string($conn, strtoupper(trim($_POST['plat_nomor'])));
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $warna           = mysqli_real_escape_string($conn, trim($_POST['warna']));
    $pemilik         = mysqli_real_escape_string($conn, trim($_POST['pemilik']));
    $id_user         = (int) $_SESSION['id_user'];

    if ($id_kendaraan == '') {
        mysqli_query($conn, "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) 
                             VALUES ('$plat_nomor', '$jenis_kendaraan', '$warna', '$pemilik', $id_user)");
        catatLog($conn, $id_user, "Menambah data kendaraan: $plat_nomor ($pemilik)");
        $pesan = "Data kendaraan berhasil ditambahkan.";
    } else {
        $id_kendaraan = (int) $id_kendaraan;
        mysqli_query($conn, "UPDATE tb_kendaraan SET plat_nomor='$plat_nomor', jenis_kendaraan='$jenis_kendaraan', warna='$warna', pemilik='$pemilik' WHERE id_kendaraan=$id_kendaraan");
        catatLog($conn, $id_user, "Mengubah data kendaraan ID: $id_kendaraan ($plat_nomor)");
        $pesan = "Data kendaraan berhasil diperbarui.";
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_kendaraan WHERE id_kendaraan=$id_hapus");
    catatLog($conn, $_SESSION['id_user'], "Menghapus data kendaraan ID: $id_hapus");
    $pesan = "Data kendaraan berhasil dihapus.";
}

if (isset($_GET['edit'])) {
    $id_edit   = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_kendaraan WHERE id_kendaraan=$id_edit"));
}

$kendaraans = mysqli_query($conn, "SELECT k.*, u.nama_lengkap FROM tb_kendaraan k LEFT JOIN tb_user u ON k.id_user = u.id_user ORDER BY k.id_kendaraan DESC");
?>

<div class="page-header">
    <h2>Kelola Data Kendaraan Tamu</h2>
</div>

<?php if ($pesan): ?>
    <div class="alert"><?= $pesan; ?></div>
<?php endif; ?>

<div class="card">
    <h4><?= $edit_data ? 'Edit Data Kendaraan' : 'Tambah Kendaraan Baru'; ?></h4>
    <form method="POST" action="kendaraan.php">
        <input type="hidden" name="id_kendaraan" value="<?= $edit_data['id_kendaraan'] ?? ''; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: D 1234 ABC" value="<?= htmlspecialchars($edit_data['plat_nomor'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" class="form-control" required>
                    <option value="motor" <?= ($edit_data['jenis_kendaraan'] ?? '') === 'motor' ? 'selected' : ''; ?>>Motor</option>
                    <option value="mobil" <?= ($edit_data['jenis_kendaraan'] ?? '') === 'mobil' ? 'selected' : ''; ?>>Mobil</option>
                    <option value="lainnya" <?= ($edit_data['jenis_kendaraan'] ?? '') === 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="warna" class="form-control" placeholder="Hitam / Putih" value="<?= htmlspecialchars($edit_data['warna'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Pemilik / Tamu</label>
                <input type="text" name="pemilik" class="form-control" placeholder="Nama pemilik kendaraan" value="<?= htmlspecialchars($edit_data['pemilik'] ?? ''); ?>" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit_data ? 'Simpan Perubahan' : 'Tambah Kendaraan'; ?></button>
        <?php if ($edit_data): ?>
            <a href="kendaraan.php" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h4>Daftar Kendaraan Terdaftar</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Warna</th>
                <th>Pemilik</th>
                <th>Diinput Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($k = mysqli_fetch_assoc($kendaraans)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($k['plat_nomor']); ?></strong></td>
                <td style="text-transform: capitalize;"><?= htmlspecialchars($k['jenis_kendaraan']); ?></td>
                <td><?= htmlspecialchars($k['warna']); ?></td>
                <td><?= htmlspecialchars($k['pemilik']); ?></td>
                <td><?= htmlspecialchars($k['nama_lengkap'] ?? '-'); ?></td>
                <td>
                    <a href="kendaraan.php?edit=<?= $k['id_kendaraan']; ?>" class="btn btn-warning">Edit</a>
                    <a href="kendaraan.php?hapus=<?= $k['id_kendaraan']; ?>" class="btn btn-danger" onclick="return confirm('Hapus kendaraan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>