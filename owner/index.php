<?php
require_once 'header.php';

$tanggal_awal  = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

// Validasi format tanggal sederhana
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_awal)) {
    $tanggal_awal = date('Y-m-01');
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_akhir)) {
    $tanggal_akhir = date('Y-m-d');
}

$t_awal  = mysqli_real_escape_string($conn, $tanggal_awal);
$t_akhir = mysqli_real_escape_string($conn, $tanggal_akhir);

// Ringkasan total kendaraan & pendapatan pada rentang tanggal
$summary = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_kendaraan, COALESCE(SUM(biaya_total), 0) AS total_pendapatan
                                                   FROM tb_transaksi
                                                   WHERE status = 'keluar'
                                                   AND DATE(waktu_keluar) BETWEEN '$t_awal' AND '$t_akhir'"));

$total_kendaraan  = (int) $summary['total_kendaraan'];
$total_pendapatan = (float) $summary['total_pendapatan'];

// Detail transaksi selesai
$transaksi = mysqli_query($conn, "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.pemilik, a.nama_area, u.nama_lengkap AS nama_petugas
                                  FROM tb_transaksi t
                                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                  JOIN tb_area_parkir a ON t.id_area = a.id_area
                                  LEFT JOIN tb_user u ON t.id_user = u.id_user
                                  WHERE t.status = 'keluar'
                                  AND DATE(t.waktu_keluar) BETWEEN '$t_awal' AND '$t_akhir'
                                  ORDER BY t.waktu_keluar DESC
                                  LIMIT 200");
?>

<div class="print-header">
    <h2>ParkEase Hotel - Laporan Rekapitulasi Parkir</h2>
    <p>Periode: <?= date('d/m/Y', strtotime($tanggal_awal)); ?> s/d <?= date('d/m/Y', strtotime($tanggal_akhir)); ?></p>
</div>

<div class="page-header no-print">
    <h2>Rekapitulasi Transaksi Parkir</h2>
    <button type="button" class="btn btn-gold" onclick="window.print()">Cetak Laporan</button>
</div>

<div class="card no-print">
    <h4>Filter Rentang Tanggal</h4>
    <form method="GET" action="index.php" class="filter-row">
        <div class="form-group">
            <label for="tanggal_awal">Tanggal Awal</label>
            <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control" value="<?= htmlspecialchars($tanggal_awal); ?>" required>
        </div>
        <div class="form-group">
            <label for="tanggal_akhir">Tanggal Akhir</label>
            <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir); ?>" required>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 14px;">
        <span style="font-size: 13px; font-weight: 600; color: #64748b;">Preset Cepat:</span>
        <a href="index.php?tanggal_awal=<?= date('Y-m-d'); ?>&tanggal_akhir=<?= date('Y-m-d'); ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Harian</a>
        <a href="index.php?tanggal_awal=<?= date('Y-m-01'); ?>&tanggal_akhir=<?= date('Y-m-t'); ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Bulanan</a>
        <a href="index.php?tanggal_awal=<?= date('Y-01-01'); ?>&tanggal_akhir=<?= date('Y-12-31'); ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Tahunan</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card navy">
        <div class="stat-label">Total Kendaraan Keluar</div>
        <div class="stat-value"><?= number_format($total_kendaraan); ?></div>
        <div class="stat-sub">Periode <?= date('d/m/Y', strtotime($tanggal_awal)); ?> - <?= date('d/m/Y', strtotime($tanggal_akhir)); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
        <div class="stat-sub">Akumulasi transaksi selesai</div>
    </div>
</div>

<div class="card">
    <h4>Detail Transaksi Parkir Selesai</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Transaksi</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Area</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Durasi</th>
                    <th>Petugas</th>
                    <th>Biaya Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($transaksi) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($transaksi)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>#PK-<?= str_pad($row['id_parkir'], 5, '0', STR_PAD_LEFT); ?></td>
                        <td><strong><?= htmlspecialchars($row['plat_nomor']); ?></strong></td>
                        <td style="text-transform: capitalize;"><?= htmlspecialchars($row['jenis_kendaraan']); ?></td>
                        <td><?= htmlspecialchars($row['nama_area']); ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_masuk'])); ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_keluar'])); ?></td>
                        <td><?= (int) $row['durasi_jam']; ?> jam</td>
                        <td><?= htmlspecialchars($row['nama_petugas'] ?? '-'); ?></td>
                        <td><strong>Rp <?= number_format($row['biaya_total'], 0, ',', '.'); ?></strong></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" style="text-align: center; color: #64748b;">Tidak ada transaksi selesai pada rentang tanggal ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="9" style="text-align: right;">Total Pendapatan (<?= number_format($total_kendaraan); ?> Kendaraan)</td>
                    <td>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

</div></body></html>
