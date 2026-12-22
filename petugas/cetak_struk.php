<?php
require_once '../config.php';
require_once '../functions.php';
cekAkses('petugas');

$id_parkir = (int) ($_GET['id'] ?? 0);
$query     = mysqli_query($conn, "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.warna, k.pemilik, 
                                         a.nama_area, tr.tarif_per_jam, u.nama_lengkap AS nama_petugas
                                  FROM tb_transaksi t
                                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                  JOIN tb_area_parkir a ON t.id_area = a.id_area
                                  JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
                                  LEFT JOIN tb_user u ON t.id_user = u.id_user
                                  WHERE t.id_parkir = $id_parkir AND t.status = 'keluar'
                                  LIMIT 1");

if (mysqli_num_rows($query) !== 1) {
    echo "<script>alert('Data struk tidak ditemukan atau transaksi belum selesai.'); window.location.href='transaksi.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir #<?= $data['id_parkir']; ?> - ParkEase Hotel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Courier New', Courier, monospace;
        }
        body {
            background-color: #e2e8f0;
            padding: 24px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .receipt {
            width: 80mm;
            max-width: 100%;
            background-color: #ffffff;
            padding: 16px 14px;
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #0f172a;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .header h2 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .header p {
            font-size: 11px;
            margin-top: 2px;
        }
        .row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 6px;
            gap: 8px;
        }
        .row .label {
            color: #475569;
        }
        .row .value {
            font-weight: 700;
            text-align: right;
        }
        .divider {
            border-top: 1px dashed #94a3b8;
            margin: 10px 0;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            font-weight: 700;
            padding: 6px 0;
            border-top: 2px dashed #0f172a;
            border-bottom: 2px dashed #0f172a;
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 12px;
            line-height: 1.5;
        }
        .actions {
            margin-top: 18px;
            display: flex;
            gap: 10px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .btn-print {
            background-color: #0f172a;
            color: #ffffff;
        }
        .btn-back {
            background-color: #64748b;
            color: #ffffff;
        }
        @media print {
            @page {
                size: 80mm auto;
                margin: 2mm;
            }
            body {
                background-color: #ffffff;
                padding: 0;
            }
            .receipt {
                box-shadow: none;
                width: 100%;
                padding: 6px;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt">
    <div class="header">
        <h2>ParkEase Hotel</h2>
        <p>Hospitality Smart Parking</p>
        <p>Struk Bukti Pembayaran Parkir</p>
    </div>

    <div class="row">
        <span class="label">No. Transaksi</span>
        <span class="value">#PK-<?= str_pad($data['id_parkir'], 5, '0', STR_PAD_LEFT); ?></span>
    </div>
    <div class="row">
        <span class="label">Plat Nomor</span>
        <span class="value"><?= htmlspecialchars($data['plat_nomor']); ?></span>
    </div>
    <div class="row">
        <span class="label">Jenis Kendaraan</span>
        <span class="value" style="text-transform: capitalize;"><?= htmlspecialchars($data['jenis_kendaraan']); ?></span>
    </div>
    <div class="row">
        <span class="label">Area Parkir</span>
        <span class="value"><?= htmlspecialchars($data['nama_area']); ?></span>
    </div>

    <div class="divider"></div>

    <div class="row">
        <span class="label">Waktu Masuk</span>
        <span class="value"><?= date('d/m/Y H:i', strtotime($data['waktu_masuk'])); ?></span>
    </div>
    <div class="row">
        <span class="label">Waktu Keluar</span>
        <span class="value"><?= date('d/m/Y H:i', strtotime($data['waktu_keluar'])); ?></span>
    </div>
    <div class="row">
        <span class="label">Durasi</span>
        <span class="value"><?= (int) $data['durasi_jam']; ?> Jam</span>
    </div>
    <div class="row">
        <span class="label">Tarif / Jam</span>
        <span class="value">Rp <?= number_format($data['tarif_per_jam'], 0, ',', '.'); ?></span>
    </div>

    <div class="total-row">
        <span>TOTAL BIAYA</span>
        <span>Rp <?= number_format($data['biaya_total'], 0, ',', '.'); ?></span>
    </div>

    <div class="row">
        <span class="label">Petugas</span>
        <span class="value"><?= htmlspecialchars($data['nama_petugas'] ?? '-'); ?></span>
    </div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda</p>
        <p>Simpan struk ini sebagai bukti sah</p>
    </div>
</div>

<div class="actions">
    <button class="btn btn-print" onclick="window.print()">Cetak Struk</button>
    <a href="transaksi.php" class="btn btn-back">Kembali</a>
</div>

</body>
</html>
