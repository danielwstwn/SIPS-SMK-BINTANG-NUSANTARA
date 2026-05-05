<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "../../config/database.php";

// Cek role admin[cite: 8]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

/**
 * Helper function untuk hitung data dengan aman[cite: 8]
 */
function countData($conn, $query) {
    $result = mysqli_query($conn, $query);
    if ($result) {
        return mysqli_fetch_row($result)[0];
    }
    return 0;
}

// Mengambil nama admin yang sedang login untuk sapaan
$id_admin = $_SESSION['id_admin'];
$query_admin = mysqli_query($conn, "SELECT nama_admin FROM admin WHERE id_admin = '$id_admin'");
$admin_data = mysqli_fetch_assoc($query_admin);
$nama_admin = $admin_data ? $admin_data['nama_admin'] : 'Administrator';

// =====================
// STATISTIK DASHBOARD[cite: 8]
// =====================
$total = countData($conn, "SELECT COUNT(*) FROM pengaduan");
$menunggu = countData($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='Menunggu Verifikasi'");
$diproses = countData($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='Diproses'");
$selesai = countData($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='Selesai'");
$ditolak = countData($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='Ditolak'");
$total_siswa = countData($conn, "SELECT COUNT(*) FROM siswa");

$page_title = "Dashboard Admin";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER DASHBOARD DENGAN QUICK ACTIONS -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Selamat Datang, <?= htmlspecialchars($nama_admin) ?> 👋</h2>
            <p>Berikut adalah ringkasan statistik data pengaduan dan siswa terdaftar hari ini.</p>
        </div>
        <div class="header-actions" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="pengaduan.php" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Kelola Laporan
            </a>
            <a href="../../process/admin/export_excel.php?type=pengaduan" target="_blank" class="btn btn-success" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Export Excel
            </a>
        </div>
    </header>

    <!-- GRID STATISTIK INTERAKTIF -->
    <section class="dashboard-grid" aria-label="Statistik Pengaduan">

        <!-- Widget 1: Total Pengaduan -->
        <a href="pengaduan.php" class="stat-card stat-primary" style="text-decoration: none; display: flex;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <div class="stat-details">
                <h3>Total Pengaduan</h3>
                <p class="stat-value"><?= $total ?></p>
            </div>
        </a>

        <!-- Widget 2: Menunggu Verifikasi -->
        <a href="pengaduan.php" class="stat-card stat-warning" style="text-decoration: none; display: flex;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="stat-details">
                <h3>Menunggu Verifikasi</h3>
                <p class="stat-value"><?= $menunggu ?></p>
            </div>
        </a>

        <!-- Widget 3: Diproses -->
        <a href="pengaduan.php" class="stat-card stat-info" style="text-decoration: none; display: flex;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div class="stat-details">
                <h3>Sedang Diproses</h3>
                <p class="stat-value"><?= $diproses ?></p>
            </div>
        </a>

        <!-- Widget 4: Selesai -->
        <a href="laporan.php" class="stat-card stat-success" style="text-decoration: none; display: flex;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div class="stat-details">
                <h3>Telah Selesai</h3>
                <p class="stat-value"><?= $selesai ?></p>
            </div>
        </a>

        <!-- Widget 5: Ditolak -->
        <a href="laporan.php" class="stat-card stat-danger" style="text-decoration: none; display: flex;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            </div>
            <div class="stat-details">
                <h3>Pengaduan Ditolak</h3>
                <p class="stat-value"><?= $ditolak ?></p>
            </div>
        </a>

        <!-- Widget 6: Total Siswa -->
        <a href="data_siswa.php" class="stat-card stat-purple" style="text-decoration: none; display: flex;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div class="stat-details">
                <h3>Total Siswa</h3>
                <p class="stat-value"><?= $total_siswa ?></p>
            </div>
        </a>

    </section>

</main>

<?php include "../../components/footer.php"; ?>