<?php
require_once '../config.php';
require_once '../functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string($conn, trim($_POST['username']));
$password = $_POST['password'];

$query = "SELECT id_user, nama_lengkap, username, password, role, status_aktif 
          FROM tb_user 
          WHERE username = '$username' 
          LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {
        // Cek apakah user aktif
        if ($user['status_aktif'] != 1) {
            header("Location: login.php?pesan=nonaktif");
            exit;
        }

        // Set Session
        $_SESSION['id_user']      = $user['id_user'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['role']         = $user['role'];

        // Catat ke tb_log_aktivitas
        catatLog($conn, $user['id_user'], "Login ke dalam sistem sebagai " . $user['role']);

        header("Location: ../index.php");
        exit;
    }
}

header("Location: login.php?pesan=gagal");
exit;
?>