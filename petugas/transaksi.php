<?php
require_once 'header.php';

$pesan = '';
$error = '';
$struk_id = null;

// PROSES TRANSAKSI MASUK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_masuk'])) {
    $mode_kendaraan = $_POST['mode_kendaraan'] ?? 'terdaftar';
    $id_area        = (int) $_POST['id_area'];
    $id_tarif       = (int) $_POST['id_tarif'];
    $id_user        = (int) $_SESSION['id_user'];
    $id_kendaraan   = 0;

    // Cek ketersediaan slot area parkir
    $area_cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_area, kapasitas, terisi FROM tb_area_parkir WHERE id_area = $id_area"));
    if (!$area_cek) {
        $error = "Area parkir tidak ditemukan.";
    } elseif ($area_cek['terisi'] >= $area_cek['kapasitas']) {
        $error = "Area parkir " . htmlspecialchars($area_cek['nama_area']) . " sudah penuh!";
    } else {
        if ($mode_kendaraan === 'baru') {
            $plat_nomor      = mysqli_real_escape_string($conn, strtoupper(trim($_POST['plat_nomor'] ?? '')));
            $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan'] ?? 'mobil');
            $warna           = mysqli_real_escape_string($conn, trim($_POST['warna'] ?? ''));
            $pemilik         = mysqli_real_escape_string($conn, trim($_POST['pemilik'] ?? ''));

            if ($plat_nomor === '' || $warna === '' || $pemilik === '') {
                $error = "Harap lengkapi semua data kendaraan baru.";
            } else {
                // Cek apakah plat nomor sudah ada di tb_kendaraan
                $cek_plat = mysqli_query($conn, "SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor' LIMIT 1");
                if (mysqli_num_rows($cek_plat) > 0) {
                    $existing = mysqli_fetch_assoc($cek_plat);
                    $id_kendaraan = (int) $existing['id_kendaraan'];
                } else {
                    $ins_k = mysqli_query($conn, "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) 
                                                  VALUES ('$plat_nomor', '$jenis_kendaraan', '$warna', '$pemilik', $id_user)");
                    if ($ins_k) {
                        $id_kendaraan = (int) mysqli_insert_id($conn);
                        catatLog($conn, $id_user, "Menambah kendaraan baru saat check-in: $plat_nomor ($pemilik)");
                    } else {
                        $error = "Gagal menyimpan data kendaraan baru.";
                    }
                }
            }
        } else {
            $id_kendaraan = (int) ($_POST['id_kendaraan'] ?? 0);
            if ($id_kendaraan <= 0) {
                $error = "Silakan pilih kendaraan terdaftar.";
            }
        }

        // Cek apakah kendaraan sedang berstatus 'masuk'
        if ($error === '' && $id_kendaraan > 0) {
            $cek_parkir = mysqli_query($conn, "SELECT id_parkir FROM tb_transaksi WHERE id_kendaraan = $id_kendaraan AND status = 'masuk' LIMIT 1");
            if (mysqli_num_rows($cek_parkir) > 0) {
                $error = "Kendaraan tersebut saat ini masih berstatus sedang parkir!";
            } else {
                $sql_trx = "INSERT INTO tb_transaksi (id_kendaraan, waktu_masuk, waktu_keluar, id_tarif, durasi_jam, biaya_total, status, id_user, id_area) 
                            VALUES ($id_kendaraan, NOW(), NULL, $id_tarif, 0, 0, 'masuk', $id_user, $id_area)";
                if (mysqli_query($conn, $sql_trx)) {
                    $id_parkir_baru = (int) mysqli_insert_id($conn);
                    mysqli_query($conn, "UPDATE tb_area_parkir SET terisi = terisi + 1 WHERE id_area = $id_area");

                    $k_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT plat_nomor FROM tb_kendaraan WHERE id_kendaraan = $id_kendaraan"));
                    catatLog($conn, $id_user, "Transaksi masuk #{$id_parkir_baru}: {$k_info['plat_nomor']} di {$area_cek['nama_area']}");
                    $pesan = "Kendaraan {$k_info['plat_nomor']} berhasil masuk ke area {$area_cek['nama_area']}.";
                } else {
                    $error = "Gagal mencatat transaksi masuk.";
                }
            }
        }
    }
}

// PROSES TRANSAKSI KELUAR
if (isset($_GET['keluar'])) {
    $id_parkir = (int) $_GET['keluar'];
    $id_user   = (int) $_SESSION['id_user'];

    $q_trx = mysqli_query($conn, "SELECT t.*, tr.tarif_per_jam, k.plat_nomor, a.nama_area
                                  FROM tb_transaksi t
                                  JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
                                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                  JOIN tb_area_parkir a ON t.id_area = a.id_area
                                  WHERE t.id_parkir = $id_parkir AND t.status = 'masuk'
                                  LIMIT 1");

    if (mysqli_num_rows($q_trx) === 1) {
        $trx          = mysqli_fetch_assoc($q_trx);
        $waktu_keluar = date('Y-m-d H:i:s');
        $hitung       = hitungBiayaParkir($trx['waktu_masuk'], $waktu_keluar, $trx['tarif_per_jam']);
        $durasi_jam   = (int) $hitung['durasi_jam'];
        $biaya_total  = (float) $hitung['biaya_total'];
        $id_area      = (int) $trx['id_area'];

        $sql_upd = "UPDATE tb_transaksi 
                    SET waktu_keluar = '$waktu_keluar', durasi_jam = $durasi_jam, biaya_total = $biaya_total, status = 'keluar' 
                    WHERE id_parkir = $id_parkir";

        if (mysqli_query($conn, $sql_upd)) {
            mysqli_query($conn, "UPDATE tb_area_parkir SET terisi = GREATEST(terisi - 1, 0) WHERE id_area = $id_area");
            catatLog($conn, $id_user, "Transaksi keluar #{$id_parkir}: {$trx['plat_nomor']} ({$durasi_jam} jam, Rp " . number_format($biaya_total, 0, ',', '.') . ")");
            $pesan    = "Transaksi keluar #{$id_parkir} ({$trx['plat_nomor']}) selesai. Durasi: {$durasi_jam} jam, Total: Rp " . number_format($biaya_total, 0, ',', '.') . ".";
            $struk_id = $id_parkir;
        } else {
            $error = "Gagal memproses transaksi keluar.";
        }
    } else {
        $error = "Transaksi tidak ditemukan atau kendaraan sudah keluar.";
    }
}

// Data dropdown & tabel
$kendaraans = mysqli_query($conn, "SELECT * FROM tb_kendaraan ORDER BY plat_nomor ASC");
$areas      = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE terisi < kapasitas ORDER BY id_area ASC");
$tarifs     = mysqli_query($conn, "SELECT * FROM tb_tarif ORDER BY id_tarif ASC");

$parkir_aktif = mysqli_query($conn, "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.pemilik, a.nama_area, tr.tarif_per_jam
                                     FROM tb_transaksi t
                                     JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                     JOIN tb_area_parkir a ON t.id_area = a.id_area
                                     JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
                                     WHERE t.status = 'masuk'
                                     ORDER BY t.waktu_masuk DESC");

$riwayat_keluar = mysqli_query($conn, "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area
                                       FROM tb_transaksi t
                                       JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                       JOIN tb_area_parkir a ON t.id_area = a.id_area
                                       WHERE t.status = 'keluar'
                                       ORDER BY t.waktu_keluar DESC
                                       LIMIT 20");
?>

<div class="page-header">
    <h2>Transaksi Parkir Masuk & Keluar</h2>
</div>

<?php if ($pesan): ?>
    <div class="alert">
        <span><?= htmlspecialchars($pesan); ?></span>
        <?php if ($struk_id): ?>
            <a href="cetak_struk.php?id=<?= $struk_id; ?>" class="btn btn-primary" target="_blank">Cetak Struk</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card">
    <h4>Input Transaksi Masuk</h4>
    <form method="POST" action="transaksi.php">
        <div class="mode-switch">
            <label class="mode-option">
                <input type="radio" name="mode_kendaraan" value="terdaftar" checked onchange="toggleMode('terdaftar')">
                Pilih Kendaraan Terdaftar
            </label>
            <label class="mode-option">
                <input type="radio" name="mode_kendaraan" value="baru" onchange="toggleMode('baru')">
                Input Kendaraan Baru
            </label>
        </div>

        <div id="box-terdaftar" class="form-grid">
            <div class="form-group">
                <label>Kendaraan Terdaftar</label>
                <select name="id_kendaraan" id="id_kendaraan" class="form-control">
                    <option value="">-- Pilih Plat Nomor --</option>
                    <?php while ($k = mysqli_fetch_assoc($kendaraans)): ?>
                        <option value="<?= $k['id_kendaraan']; ?>">
                            <?= htmlspecialchars($k['plat_nomor']); ?> - <?= ucfirst($k['jenis_kendaraan']); ?> (<?= htmlspecialchars($k['pemilik']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div id="box-baru" class="form-grid" style="display: none;">
            <div class="form-group">
                <label>Plat Nomor</label>
                <input type="text" name="plat_nomor" id="plat_nomor" class="form-control" placeholder="Contoh: B 1234 XYZ">
            </div>
            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" id="jenis_kendaraan" class="form-control">
                    <option value="motor">Motor</option>
                    <option value="mobil" selected>Mobil</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="warna" id="warna" class="form-control" placeholder="Contoh: Hitam">
            </div>
            <div class="form-group">
                <label>Nama Pemilik / Tamu</label>
                <input type="text" name="pemilik" id="pemilik" class="form-control" placeholder="Nama pemilik">
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Area Parkir Tersedia</label>
                <select name="id_area" class="form-control" required>
                    <option value="">-- Pilih Area Parkir --</option>
                    <?php while ($a = mysqli_fetch_assoc($areas)): ?>
                        <option value="<?= $a['id_area']; ?>">
                            <?= htmlspecialchars($a['nama_area']); ?> (Sisa: <?= $a['kapasitas'] - $a['terisi']; ?> slot)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tarif Parkir</label>
                <select name="id_tarif" class="form-control" required>
                    <option value="">-- Pilih Tarif --</option>
                    <?php while ($t = mysqli_fetch_assoc($tarifs)): ?>
                        <option value="<?= $t['id_tarif']; ?>">
                            <?= ucfirst($t['jenis_kendaraan']); ?> - Rp <?= number_format($t['tarif_per_jam'], 0, ',', '.'); ?>/jam
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <button type="submit" name="simpan_masuk" class="btn btn-primary">Simpan Kendaraan Masuk</button>
    </form>
</div>

<div class="card">
    <h4>Kendaraan Sedang Parkir (Proses Keluar)</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Pemilik</th>
                    <th>Area</th>
                    <th>Waktu Masuk</th>
                    <th>Tarif/Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($parkir_aktif) > 0): ?>
                    <?php while ($p = mysqli_fetch_assoc($parkir_aktif)): ?>
                    <tr>
                        <td>#<?= $p['id_parkir']; ?></td>
                        <td><strong><?= htmlspecialchars($p['plat_nomor']); ?></strong></td>
                        <td style="text-transform: capitalize;"><?= htmlspecialchars($p['jenis_kendaraan']); ?></td>
                        <td><?= htmlspecialchars($p['pemilik']); ?></td>
                        <td><?= htmlspecialchars($p['nama_area']); ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($p['waktu_masuk'])); ?></td>
                        <td>Rp <?= number_format($p['tarif_per_jam'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="transaksi.php?keluar=<?= $p['id_parkir']; ?>" class="btn btn-warning" onclick="return confirm('Proses keluar kendaraan <?= htmlspecialchars($p['plat_nomor']); ?>?')">Proses Keluar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: #64748b;">Belum ada kendaraan yang sedang parkir.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h4>Riwayat 20 Transaksi Keluar Terbaru</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Area</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Durasi</th>
                    <th>Total Biaya</th>
                    <th>Struk</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($riwayat_keluar) > 0): ?>
                    <?php while ($r = mysqli_fetch_assoc($riwayat_keluar)): ?>
                    <tr>
                        <td>#<?= $r['id_parkir']; ?></td>
                        <td><strong><?= htmlspecialchars($r['plat_nomor']); ?></strong></td>
                        <td style="text-transform: capitalize;"><?= htmlspecialchars($r['jenis_kendaraan']); ?></td>
                        <td><?= htmlspecialchars($r['nama_area']); ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['waktu_masuk'])); ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['waktu_keluar'])); ?></td>
                        <td><?= (int) $r['durasi_jam']; ?> jam</td>
                        <td><strong>Rp <?= number_format($r['biaya_total'], 0, ',', '.'); ?></strong></td>
                        <td>
                            <a href="cetak_struk.php?id=<?= $r['id_parkir']; ?>" class="btn btn-success" target="_blank">Cetak Struk</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center; color: #64748b;">Belum ada riwayat transaksi selesai.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleMode(mode) {
    var boxTerdaftar = document.getElementById('box-terdaftar');
    var boxBaru      = document.getElementById('box-baru');
    if (mode === 'baru') {
        boxTerdaftar.style.display = 'none';
        boxBaru.style.display      = 'grid';
    } else {
        boxTerdaftar.style.display = 'grid';
        boxBaru.style.display      = 'none';
    }
}
</script>

</div></body></html>
