<?php
// PROSEDUR: Mencatat setiap aktivitas user ke tb_log_aktivitas
function catatLog($conn, $id_user, $aktivitas) {
    $id_user   = (int) $id_user;
    $aktivitas = mysqli_real_escape_string($conn, $aktivitas);
    $query     = "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) 
                  VALUES ($id_user, '$aktivitas', NOW())";
    mysqli_query($conn, $query);
}

// FUNGSI: Mengambil daftar nama role menggunakan Array
function getDaftarRole() {
    return [
        'admin'   => 'Administrator',
        'petugas' => 'Petugas Parkir',
        'owner'   => 'Pemilik (Owner)'
    ];
}

// FUNGSI: Proteksi halaman berdasarkan role (Middleware sederhana)
function cekAkses($role_diizinkan) {
    if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== $role_diizinkan) {
        header("Location: ../auth/login.php?pesan=akses_ditolak");
        exit;
    }
}

// FUNGSI: Menghitung durasi parkir (minimal 1 jam, pembulatan ke atas) & total biaya
function hitungBiayaParkir($waktu_masuk, $waktu_keluar, $tarif_per_jam) {
    $awal  = strtotime($waktu_masuk);
    $akhir = strtotime($waktu_keluar);
    
    $selisih_detik = $akhir - $awal;
    $durasi_jam    = ceil($selisih_detik / 3600);
    
    if ($durasi_jam < 1) {
        $durasi_jam = 1;
    }
    
    $biaya_total = $durasi_jam * $tarif_per_jam;
    
    return [
        'durasi_jam'  => (int) $durasi_jam,
        'biaya_total' => (float) $biaya_total
    ];
}
?>