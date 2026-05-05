<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_GET['nisn'];

// delete siswa (otomatis hapus pengaduan karena CASCADE)
mysqli_query($conn, "DELETE FROM siswa WHERE nisn='$nisn'");

echo "<script>
    alert('Akun siswa berhasil dihapus');
    window.location.href='../../modules/admin/data_siswa.php';
</script>";
?>