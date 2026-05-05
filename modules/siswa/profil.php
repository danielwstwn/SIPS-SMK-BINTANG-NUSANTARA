<?php
session_start();
require_once "../../config/database.php";

// proteksi siswa[cite: 20]
$nisn = isset($_SESSION['nisn']) ? $_SESSION['nisn'] : null;

if (!$nisn) {
    header("Location: ../../auth/login.php");
    exit;
}

// ambil data siswa[cite: 20]
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn'");

if (!$query) {
    die("QUERY ERROR: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data siswa tidak ditemukan");
}

$page_title = "Profil Saya";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER & ACTION BUTTONS -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Profil Saya</h2>
            <p>Informasi detail mengenai akun dan data akademik Anda.</p>
        </div>
        <div class="header-actions" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="ubah_password.php" class="btn btn-secondary btn-icon-text">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                Ubah Password
            </a>
            <a href="edit_profil.php" class="btn btn-primary btn-icon-text">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                Edit Profil
            </a>
        </div>
    </header>

    <!-- DATA PROFIL -->
    <section class="profile-section">
        <article class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-body" style="padding: 2rem;">

                <div class="modern-form">
                    
                    <!-- Area Identitas -->
                    <h4 style="margin-bottom: 1rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Identitas Akun</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nomor Induk Siswa Nasional (NISN)</label>
                            <div class="input-wrapper">
                                <input type="text" value="<?= htmlspecialchars($data['nisn']) ?>" class="input-readonly" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <div class="input-wrapper">
                                <input type="text" value="<?= htmlspecialchars($data['username']) ?>" class="input-readonly" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input type="text" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" class="input-readonly" readonly>
                        </div>
                    </div>

                    <!-- Area Kontak -->
                    <h4 style="margin-top: 1.5rem; margin-bottom: 1rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Informasi Kontak</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <div class="input-wrapper">
                                <input type="text" value="<?= htmlspecialchars($data['email'] ?: 'Belum diatur') ?>" class="input-readonly" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>No. HP / WhatsApp</label>
                            <div class="input-wrapper">
                                <input type="text" value="<?= htmlspecialchars($data['no_hp'] ?: 'Belum diatur') ?>" class="input-readonly" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Area Akademik -->
                    <h4 style="margin-top: 1.5rem; margin-bottom: 1rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Data Akademik</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kelas</label>
                            <div class="input-wrapper">
                                <input type="text" value="<?= htmlspecialchars($data['kelas'] ?: 'Belum diatur') ?>" class="input-readonly" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Jurusan</label>
                            <div class="input-wrapper">
                                <input type="text" value="<?= htmlspecialchars($data['jurusan'] ?: 'Belum diatur') ?>" class="input-readonly" readonly>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </article>
    </section>

</main>

<?php include "../../components/footer.php"; ?>