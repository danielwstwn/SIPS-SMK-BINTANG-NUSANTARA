<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['nisn'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_POST['nisn'];
$nama = $_POST['nama_lengkap'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];

// update data
mysqli_query($conn, "
    UPDATE siswa SET
    nama_lengkap='$nama',
    email='$email',
    no_hp='$no_hp'
    WHERE nisn='$nisn'
");

echo "<script>
    alert('Profil berhasil diperbarui');
    window.location.href='../../modules/siswa/profil.php';
</script>";
?>