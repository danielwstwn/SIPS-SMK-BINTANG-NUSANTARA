<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_GET['nisn'];

// password default
$password_default = md5("123456");

mysqli_query($conn, "
    UPDATE siswa SET password='$password_default'
    WHERE nisn='$nisn'
");

echo "<script>
    alert('Password berhasil direset menjadi 123456');
    window.location.href='../../modules/admin/data_siswa.php';
</script>";
?>