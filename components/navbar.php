<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
?>

<!-- Navbar Modern SaaS -->
<header class="saas-navbar" aria-label="Navigasi Utama">
    <div class="nav-container">
        
        <!-- Bagian Kiri: Logo & Brand -->
        <div class="nav-brand">
            <img src="/sistem-pengaduan-siswa/assets/images/logo.png" alt="Logo Sekolah" class="brand-logo">
            <span class="brand-title">SPS Bina Nusantara</span>
        </div>

        <!-- Tombol Hamburger (Hanya tampil di Mobile) -->
        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Buka Menu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <!-- Bagian Kanan: Menu Navigasi -->
        <nav class="nav-menu-wrapper" id="navMenuWrapper">
            <ul class="nav-menu">
                
                <!-- MENU SISWA -->
                <?php if ($role === 'siswa') { ?>
                    <li><a href="/sistem-pengaduan-siswa/modules/siswa/dashboard.php" class="nav-link">Dashboard</a></li>
                    <li><a href="/sistem-pengaduan-siswa/modules/siswa/buat_pengaduan.php" class="nav-link">Buat Pengaduan</a></li>
                    <li><a href="/sistem-pengaduan-siswa/modules/siswa/pengaduan.php" class="nav-link">Pengaduan Saya</a></li>
                    <li><a href="/sistem-pengaduan-siswa/modules/siswa/profil.php" class="nav-link">Profil</a></li>
                <?php } ?>

                <!-- MENU ADMIN -->
                <?php if ($role === 'admin') { ?>
                    <li><a href="/sistem-pengaduan-siswa/modules/admin/dashboard.php" class="nav-link">Dashboard</a></li>
                    <li><a href="/sistem-pengaduan-siswa/modules/admin/pengaduan.php" class="nav-link">Manajemen Pengaduan</a></li>
                    <li><a href="/sistem-pengaduan-siswa/modules/admin/data_siswa.php" class="nav-link">Data Siswa</a></li>
                    <li><a href="/sistem-pengaduan-siswa/modules/admin/laporan.php" class="nav-link">Laporan</a></li>
                <?php } ?>

                <!-- TOMBOL AUTH -->
                <li class="nav-auth">
                    <?php if ($role) { ?>
                        <a href="/sistem-pengaduan-siswa/process/auth/logout_process.php" class="btn btn-danger btn-sm">Logout</a>
                    <?php } else { ?>
                        <a href="/sistem-pengaduan-siswa/auth/login.php" class="btn btn-primary btn-sm">Login</a>
                    <?php } ?>
                </li>
                
            </ul>
        </nav>
    </div>
</header>