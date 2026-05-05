<?php
session_start();
require_once "../../config/database.php";

// proteksi admin
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// pastikan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../modules/admin/data_siswa.php");
    exit;
}

// ambil data
$nisn = $_POST['nisn'];
$nama = $_POST['nama_lengkap'];
$username = $_POST['username'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

// validasi minimal
if ($nisn == '' || $nama == '' || $username == '') {
    die("DATA WAJIB TIDAK BOLEH KOSONG");
}

// update query
$sql = "
UPDATE siswa SET
    nama_lengkap='$nama',
    username='$username',
    email='$email',
    no_hp='$no_hp',
    kelas='$kelas',
    jurusan='$jurusan'
WHERE nisn='$nisn'
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("UPDATE ERROR: " . mysqli_error($conn));
}

echo "<script>
alert('Data siswa berhasil diperbarui');
window.location.href='../../modules/admin/data_siswa.php';
</script>";
exit;
?>