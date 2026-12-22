<?php
require_once 'header.php';

$total_user      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_user"))['total'];
$total_kendaraan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_kendaraan"))['total'];
$area_summary    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(kapasitas), 0) AS kap, COALESCE(SUM(terisi), 0) AS isi FROM tb_area_parkir"));
$parkir_aktif    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_transaksi WHERE status = 'masuk'"))['total'];
$pendapatan_hari = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(biaya_total), 0) AS total FROM tb_transaksi WHERE status = 'keluar' AND DATE(waktu_keluar) = CURDATE()"))['total'];

$areas = mysqli_query($conn, "SELECT * FROM tb_area_parkir ORDER BY id_area ASC");
$logs  = mysqli_query($conn, "SELECT l.*, u.nama_lengkap, u.role FROM tb_log_aktivitas l LEFT JOIN tb_user u ON l.id_user = u.id_user ORDER BY l.waktu_aktivitas DESC LIMIT 8");
?>

<div class="page-header">
    <h2>Dashboard Administrator</h2>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Pengguna</div>
        <div class="stat-value"><?= number_format($total_user); ?></div>
        <div class="stat-sub">Akun terdaftar di sistem</div>
    </div>
    <div class="stat-card navy">
        <div class="stat-label">Kendaraan Terdaftar</div>
        <div class="stat-value"><?= number_format($total_kendaraan); ?></div>
        <div class="stat-sub">Data kendaraan tamu</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kendaraan Sedang Parkir</div>
        <div class="stat-value"><?= number_format($parkir_aktif); ?></div>
        <div class="stat-sub">Terisi <?= (int) $area_summary['isi']; ?> / <?= (int) $area_summary['kap']; ?> slot</div>
    </div>
    <div class="stat-card navy">
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-value">Rp <?= number_format($pendapatan_hari, 0, ',', '.'); ?></div>
        <div class="stat-sub">Transaksi selesai hari ini</div>
    </div>
</div>

<div class="card">
    <h4>Status Ketersediaan Area Parkir</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Area</th>
                    <th>Kapasitas</th>
                    <th>Terisi</th>
                    <th>Sisa Slot</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($a = mysqli_fetch_assoc($areas)): 
                    $sisa = $a['kapasitas'] - $a['terisi'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($a['nama_area']); ?></strong></td>
                    <td><?= (int) $a['kapasitas']; ?></td>
                    <td><?= (int) $a['terisi']; ?></td>
                    <td>
                        <?php if ($sisa > 0): ?>
                            <span class="badge badge-success"><?= $sisa; ?> Tersedia</span>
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
    <h4>Aktivitas Terbaru Sistem</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($l = mysqli_fetch_assoc($logs)): ?>
                <tr>
                    <td><?= date('d/m/Y H:i:s', strtotime($l['waktu_aktivitas'])); ?></td>
                    <td><strong><?= htmlspecialchars($l['nama_lengkap'] ?? 'System'); ?></strong></td>
                    <td style="text-transform: capitalize;"><?= htmlspecialchars($l['role'] ?? '-'); ?></td>
                    <td><?= htmlspecialchars($l['aktivitas']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div></body></html>
