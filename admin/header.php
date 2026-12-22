<?php
require_once '../config.php';
require_once '../functions.php';
cekAkses('admin');

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - ParkEase Hotel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
        }
        .navbar {
            background-color: #0f172a;
            border-bottom: 3px solid #d97706;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 0;
            text-decoration: none;
        }
        .brand-title {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .brand-role {
            background-color: #d97706;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 18px 14px;
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease;
        }
        .nav-links a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }
        .nav-links a.active {
            color: #fbbf24;
            border-bottom-color: #fbbf24;
            font-weight: 600;
        }
        .nav-user {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
        }
        .nav-user span {
            color: #e2e8f0;
            font-size: 13px;
        }
        .btn-logout {
            background-color: #dc2626;
            color: #ffffff;
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .btn-logout:hover {
            background-color: #b91c1c;
        }
        .container {
            max-width: 1200px;
            margin: 28px auto;
            padding: 0 24px;
        }
        .page-header {
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header h2 {
            color: #0f172a;
            font-size: 24px;
            font-weight: 700;
            border-left: 4px solid #d97706;
            padding-left: 12px;
        }
        .alert {
            background-color: #f0fdf4;
            color: #166534;
            border-left: 4px solid #16a34a;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-danger {
            background-color: #fef2f2;
            color: #991b1b;
            border-left-color: #dc2626;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 20px 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
            border-top: 4px solid #d97706;
        }
        .stat-card.navy {
            border-top-color: #0f172a;
        }
        .stat-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }
        .stat-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }
        .card {
            background: #ffffff;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }
        .card h4 {
            color: #0f172a;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            color: #0f172a;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .form-control:focus {
            outline: none;
            background-color: #ffffff;
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15);
        }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background-color: #0f172a;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #1e293b;
        }
        .btn-secondary {
            background-color: #64748b;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background-color: #475569;
        }
        .btn-warning {
            background-color: #d97706;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 12px;
        }
        .btn-warning:hover {
            background-color: #b45309;
        }
        .btn-danger {
            background-color: #dc2626;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 12px;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        thead th {
            background-color: #0f172a;
            color: #ffffff;
            text-align: left;
            padding: 12px 14px;
            font-weight: 600;
            font-size: 13px;
        }
        tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        tbody tr:hover {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 999px;
        }
        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <span class="brand-title">ParkEase Hotel</span>
        <span class="brand-role">Admin</span>
    </a>
    <div class="nav-links">
        <a href="index.php" class="<?= $current_page === 'index.php' ? 'active' : ''; ?>">Dashboard</a>
        <a href="user.php" class="<?= $current_page === 'user.php' ? 'active' : ''; ?>">User</a>
        <a href="tarif.php" class="<?= $current_page === 'tarif.php' ? 'active' : ''; ?>">Tarif</a>
        <a href="area.php" class="<?= $current_page === 'area.php' ? 'active' : ''; ?>">Area Parkir</a>
        <a href="kendaraan.php" class="<?= $current_page === 'kendaraan.php' ? 'active' : ''; ?>">Kendaraan</a>
        <a href="log.php" class="<?= $current_page === 'log.php' ? 'active' : ''; ?>">Log Aktivitas</a>
    </div>
    <div class="nav-user">
        <span>Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin'); ?></strong></span>
        <a href="../auth/logout.php" class="btn-logout" onclick="return confirm('Keluar dari sistem?')">Logout</a>
    </div>
</nav>

<?php require_once '../assets/logout_transition.php'; ?>

<div class="container">
