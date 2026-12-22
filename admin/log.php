<?php
require_once 'header.php';

$roles = getDaftarRole();
$logs  = mysqli_query($conn, "SELECT l.*, u.nama_lengkap, u.username, u.role 
                              FROM tb_log_aktivitas l 
                              LEFT JOIN tb_user u ON l.id_user = u.id_user 
                              ORDER BY l.waktu_aktivitas DESC 
                              LIMIT 100");
?>

<div class="page-header">
    <h2>Log Aktivitas Sistem</h2>
</div>

<div class="card">
    <h4>Riwayat 100 Aktivitas Terbaru</h4>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu Aktivitas</th>
                    <th>Nama Pengguna</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($l = mysqli_fetch_assoc($logs)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d/m/Y H:i:s', strtotime($l['waktu_aktivitas'])); ?></td>
                    <td><strong><?= htmlspecialchars($l['nama_lengkap'] ?? 'Tidak diketahui'); ?></strong></td>
                    <td><?= htmlspecialchars($l['username'] ?? '-'); ?></td>
                    <td><?= htmlspecialchars($roles[$l['role']] ?? ($l['role'] ?? '-')); ?></td>
                    <td><?= htmlspecialchars($l['aktivitas']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div></body></html>
