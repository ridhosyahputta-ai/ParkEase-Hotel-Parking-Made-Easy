<?php
require_once 'header.php';

$area_summary = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(kapasitas), 0) AS total_kapasitas, COALESCE(SUM(terisi), 0) AS total_terisi FROM tb_area_parkir"));
$total_kap    = (int) $area_summary['total_kapasitas'];
$total_isi    = (int) $area_summary['total_terisi'];
$slot_tersedia = max($total_kap - $total_isi, 0);

$parkir_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_transaksi WHERE status = 'masuk'"))['total'];

$areas = mysqli_query($conn, "SELECT * FROM tb_area_parkir ORDER BY id_area ASC");
$kendaraan_parkir = mysqli_query($conn, "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.warna, k.pemilik, a.nama_area, tr.tarif_per_jam
                                         FROM tb_transaksi t
                                         JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                         JOIN tb_area_parkir a ON t.id_area = a.id_area
                                         JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
                                         WHERE t.status = 'masuk'
                                         ORDER BY t.waktu_masuk DESC");
?>

<div class="page-header">
    <h2>Dashboard Petugas Parkir</h2>
    <a href="transaksi.php" class="btn btn-gold">+ Input Transaksi Parkir</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Slot Tersedia</div>
        <div class="stat-value"><?= number_format($slot_tersedia); ?></div>
        <div class="stat-sub">Dari total <?= number_format($total_kap); ?> kapasitas</div>
    </div>
    <div class="stat-card navy">
        <div class="stat-label">Slot Terisi</div>
        <div class="stat-value"><?= number_format($total_isi); ?></div>
        <div class="stat-sub">Area parkir sedang digunakan</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kendaraan Sedang Parkir</div>
        <div class="stat-value"><?= number_format($parkir_aktif); ?></div>
        <div class="stat-sub">Transaksi berstatus masuk</div>
    </div>
</div>

<div class="card">
    <h4>Ringkasan Slot Area Parkir Tersedia</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Area</th>
                    <th>Kapasitas</th>
                    <th>Terisi</th>
                    <th>Sisa Slot</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($a = mysqli_fetch_assoc($areas)): 
                    $sisa = (int) $a['kapasitas'] - (int) $a['terisi'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($a['nama_area']); ?></strong></td>
                    <td><?= (int) $a['kapasitas']; ?></td>
                    <td><?= (int) $a['terisi']; ?></td>
                    <td><strong><?= max($sisa, 0); ?></strong></td>
                    <td>
                        <?php if ($sisa > 0): ?>
                            <span class="badge badge-success">Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Penuh</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h4>Daftar Kendaraan Sedang Parkir</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Plat Nomor</th>
                    <th>Jenis & Warna</th>
                    <th>Pemilik</th>
                    <th>Area Parkir</th>
                    <th>Waktu Masuk</th>
                    <th>Tarif/Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($kendaraan_parkir) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($kendaraan_parkir)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($row['plat_nomor']); ?></strong></td>
                        <td style="text-transform: capitalize;"><?= htmlspecialchars($row['jenis_kendaraan']); ?> (<?= htmlspecialchars($row['warna']); ?>)</td>
                        <td><?= htmlspecialchars($row['pemilik']); ?></td>
                        <td><?= htmlspecialchars($row['nama_area']); ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_masuk'])); ?></td>
                        <td>Rp <?= number_format($row['tarif_per_jam'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="transaksi.php?keluar=<?= $row['id_parkir']; ?>" class="btn btn-warning" onclick="return confirm('Proses kendaraan <?= htmlspecialchars($row['plat_nomor']); ?> keluar?')">Proses Keluar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: #64748b;">Tidak ada kendaraan yang sedang parkir saat ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div></body></html>
