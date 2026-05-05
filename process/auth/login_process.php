<?php
session_start();
require_once "../../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

// hash sederhana (PHP 5.6 style - bisa upgrade nanti)
$password = md5($password);

/*
    CEK LOGIN SISWA
*/
$query_siswa = mysqli_query($conn, "
    SELECT * FROM siswa 
    WHERE username='$username' AND password='$password'
");

$siswa = mysqli_fetch_assoc($query_siswa);

/*
    CEK LOGIN ADMIN
*/
$query_admin = mysqli_query($conn, "
    SELECT * FROM admin 
    WHERE username='$username' AND password='$password'
");

$admin = mysqli_fetch_assoc($query_admin);

// ============================
// LOGIN SISWA
// ============================
if ($siswa) {

    $_SESSION['nisn'] = $siswa['nisn'];
    $_SESSION['role'] = 'siswa';

    header("Location: ../../modules/siswa/dashboard.php");
    exit;
}

// ============================
// LOGIN ADMIN
// ============================
else if ($admin) {

    $_SESSION['id_admin'] = $admin['id_admin'];
    $_SESSION['role'] = 'admin';

    header("Location: ../../modules/admin/dashboard.php");
    exit;
}

// ============================
// GAGAL LOGIN
// ============================
else {
    echo "<script>
        alert('Username atau password salah');
        window.location.href='../../auth/login.php';
    </script>";
}
?>