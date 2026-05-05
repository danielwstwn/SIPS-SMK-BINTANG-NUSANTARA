<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['nisn'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_SESSION['nisn'];

// ==========================
// INPUT AMAN
// ==========================
$judul = mysqli_real_escape_string($conn, $_POST['judul_pengaduan']);
$kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

// ==========================
// UPLOAD FILE
// ==========================
$nama_baru = null;

if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === 0) {

    $file_name = $_FILES['bukti']['name'];
    $tmp_name  = $_FILES['bukti']['tmp_name'];
    $size      = $_FILES['bukti']['size'];

    // cek file kosong
    if ($size <= 0) {
        echo "<script>
            alert('File kosong atau gagal upload');
            window.location.href='../../modules/siswa/buat_pengaduan.php';
        </script>";
        exit;
    }

    // ambil ekstensi
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // whitelist format
    $allowed_ext = array('jpg','jpeg','png','pdf','webp');

    if (!in_array($ext, $allowed_ext)) {
        echo "<script>
            alert('Format file tidak valid. Hanya JPG, JPEG, PNG, PDF, WEBP');
            window.location.href='../../modules/siswa/buat_pengaduan.php';
        </script>";
        exit;
    }

    // validasi ukuran (2MB)
    if ($size > 2 * 1024 * 1024) {
        echo "<script>
            alert('Ukuran file maksimal 2MB');
            window.location.href='../../modules/siswa/buat_pengaduan.php';
        </script>";
        exit;
    }

    // nama file aman (anti bentrok + karakter aneh)
    $nama_baru = uniqid('bukti_', true) . '.' . $ext;

    $folder = "../../uploads/bukti_pengaduan/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (!move_uploaded_file($tmp_name, $folder . $nama_baru)) {
        echo "<script>
            alert('Upload gagal saat memindahkan file');
            window.location.href='../../modules/siswa/buat_pengaduan.php';
        </script>";
        exit;
    }
}

// ==========================
// INSERT DATABASE
// ==========================
$query = mysqli_query($conn, "
    INSERT INTO pengaduan 
    (nisn, judul_pengaduan, kategori, deskripsi, bukti)
    VALUES 
    ('$nisn', '$judul', '$kategori', '$deskripsi', '$nama_baru')
");

if ($query) {
    echo "<script>
        alert('Pengaduan berhasil dikirim');
        window.location.href='../../modules/siswa/pengaduan.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal mengirim pengaduan');
        window.location.href='../../modules/siswa/buat_pengaduan.php';
    </script>";
}
?>