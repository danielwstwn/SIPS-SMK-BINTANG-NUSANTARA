<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['nisn'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_SESSION['nisn'];

$lama = md5($_POST['password_lama']);
$baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi_password'];

// cek password baru
if ($baru != $konfirmasi) {
    echo "<script>
        alert('Password baru tidak sama');
        window.location.href='../../modules/siswa/ubah_password.php';
    </script>";
    exit;
}

// cek password lama
$cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn' AND password='$lama'");

if (mysqli_num_rows($cek) == 0) {
    echo "<script>
        alert('Password lama salah');
        window.location.href='../../modules/siswa/ubah_password.php';
    </script>";
    exit;
}

// update password
$baru_hash = md5($baru);

mysqli_query($conn, "
    UPDATE siswa SET password='$baru_hash'
    WHERE nisn='$nisn'
");

echo "<script>
    alert('Password berhasil diubah');
    window.location.href='../../modules/siswa/profil.php';
</script>";
?>