<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "../../config/database.php";

// proteksi siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_SESSION['nisn'];

// Ambil Nama Siswa
$query_siswa = mysqli_query($conn, "SELECT nama_lengkap FROM siswa WHERE nisn = '$nisn'");
$siswa_data = mysqli_fetch_assoc($query_siswa);
$nama_siswa = $siswa_data ? $siswa_data['nama_lengkap'] : 'Siswa';

// Optimasi Query
$query = mysqli_query($conn, "
    SELECT 
        COUNT(*) AS total,
        SUM(status='Menunggu Verifikasi') AS menunggu,
        SUM(status='Diproses') AS diproses,
        SUM(status='Selesai') AS selesai,
        SUM(status='Ditolak') AS ditolak
    FROM pengaduan
    WHERE nisn = '$nisn'
");

$data = mysqli_fetch_assoc($query);

$total = $data['total'] ? $data['total'] : 0;
$menunggu = $data['menunggu'] ? $data['menunggu'] : 0;
$diproses = $data['diproses'] ? $data['diproses'] : 0;
$selesai = $data['selesai'] ? $data['selesai'] : 0;
$ditolak = $data['ditolak'] ? $data['ditolak'] : 0;

$page_title = "Dashboard Siswa";
?>

<?php include "../../components/header.php"; ?>
<?php include "../../components/navbar.php"; ?>

<main class="container fade-in-up">

    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Halo, <?= htmlspecialchars($nama_siswa) ?> 👋</h2>
            <p>Pantau status laporan pengaduan Anda di sini.</p>
        </div>
        <div class="header-actions">
            <a href="buat_pengaduan.php" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Buat Pengaduan Baru
            </a>
        </div>
    </header>

    <!-- KITA GUNAKAN SATU GRID UTAMA SEPERTI ADMIN -->
    <section class="dashboard-grid" aria-label="Statistik Pengaduan Saya">

        <!-- Widget 1: Total Pengaduan (Dibuat Membentang Penuh / Full Width) -->
        <a href="pengaduan.php" class="stat-card stat-primary" style="text-decoration: none; grid-column: 1 / -1;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <div class="stat-details">
                <h3>Total Laporan Saya</h3>
                <p class="stat-value"><?= $total ?></p>
            </div>
        </a>

        <!-- Widget 2: Menunggu Verifikasi -->
        <a href="pengaduan.php" class="stat-card stat-warning" style="text-decoration: none;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="stat-details">
                <h3>Menunggu Verifikasi</h3>
                <p class="stat-value"><?= $menunggu ?></p>
            </div>
        </a>

        <!-- Widget 3: Diproses -->
        <a href="pengaduan.php" class="stat-card stat-info" style="text-decoration: none;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div class="stat-details">
                <h3>Sedang Diproses</h3>
                <p class="stat-value"><?= $diproses ?></p>
            </div>
        </a>

        <!-- Widget 4: Selesai -->
        <a href="pengaduan.php" class="stat-card stat-success" style="text-decoration: none;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div class="stat-details">
                <h3>Telah Selesai</h3>
                <p class="stat-value"><?= $selesai ?></p>
            </div>
        </a>

        <!-- Widget 5: Ditolak -->
        <a href="pengaduan.php" class="stat-card stat-danger" style="text-decoration: none;">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            </div>
            <div class="stat-details">
                <h3>Pengaduan Ditolak</h3>
                <p class="stat-value"><?= $ditolak ?></p>
            </div>
        </a>

    </section>

</main>

<?php include "../../components/footer.php"; ?>