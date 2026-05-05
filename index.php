<?php
session_start();

// jika belum login → ke login
if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit;
}

// arahkan berdasarkan role
if ($_SESSION['role'] == 'siswa') {
    header("Location: modules/siswa/dashboard.php");
    exit;
}

if ($_SESSION['role'] == 'admin') {
    header("Location: modules/admin/dashboard.php");
    exit;
}

// fallback jika role tidak valid
header("Location: auth/login.php");
exit;
?>