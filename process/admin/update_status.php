<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$id_pengaduan = $_POST['id_pengaduan'];
$status = $_POST['status'];
$catatan = $_POST['catatan_admin'];

$id_admin = $_SESSION['id_admin'];

// update pengaduan
mysqli_query($conn, "
    UPDATE pengaduan SET
    status='$status',
    catatan_admin='$catatan',
    id_admin='$id_admin'
    WHERE id_pengaduan='$id_pengaduan'
");

echo "<script>
    alert('Status pengaduan berhasil diperbarui');
    window.location.href='../../modules/admin/pengaduan.php';
</script>";
?>