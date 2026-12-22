<?php
require_once '../config.php';
require_once '../functions.php';

if (isset($_SESSION['id_user'])) {
    catatLog($conn, $_SESSION['id_user'], "Logout dari sistem");
}

session_unset();
session_destroy();

header("Location: login.php?pesan=logout");
exit;
?>