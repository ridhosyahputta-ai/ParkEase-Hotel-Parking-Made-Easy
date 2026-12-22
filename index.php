<?php
require_once 'config.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

switch ($_SESSION['role']) {
    case 'admin':
        header("Location: admin/index.php");
        break;
    case 'petugas':
        header("Location: petugas/index.php");
        break;
    case 'owner':
        header("Location: owner/index.php");
        break;
    default:
        header("Location: auth/logout.php");
        break;
}
exit;
?>