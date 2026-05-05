<?php
require_once "../../config/database.php";

$nisn = $_POST['nisn'];
$nama = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

// validasi password
if ($password != $confirm) {
    echo "<script>
        alert('Password tidak sama');
        window.location.href='../../auth/register.php';
    </script>";
    exit;
}

// encrypt password
$password = md5($password);

// cek username / nisn
$cek = mysqli_query($conn, "SELECT * FROM siswa WHERE username='$username' OR nisn='$nisn'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('NISN atau Username sudah digunakan');
        window.location.href='../../auth/register.php';
    </script>";
    exit;
}

// insert data
mysqli_query($conn, "
    INSERT INTO siswa 
    (nisn, nama_lengkap, username, password, email, no_hp, kelas, jurusan)
    VALUES 
    ('$nisn', '$nama', '$username', '$password', '$email', '$no_hp', '$kelas', '$jurusan')
");

echo "<script>
    alert('Registrasi berhasil, silakan login');
    window.location.href='../../auth/login.php';
</script>";
?>