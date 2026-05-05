<?php
// ======================================
// DATABASE CONFIG - PHP 5.6
// SISTEM PENGADUAN SISWA
// ======================================

// Konfigurasi database
$host     = "localhost";
$user     = "root";
$password = "";
$database = "sistem_pengaduan_siswa";

// Koneksi ke MySQL
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset (penting untuk karakter Indonesia)
mysqli_set_charset($conn, "utf8");

// Fungsi helper agar lebih mudah dipakai di file lain
function query($sql)
{
    global $conn;
    return mysqli_query($conn, $sql);
}

// Ambil 1 data
function fetch($result)
{
    return mysqli_fetch_assoc($result);
}

// Redirect helper
function redirect($url)
{
    header("Location: $url");
    exit;
}
?>