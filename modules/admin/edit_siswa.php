<?php
session_start();
require_once "../../config/database.php";

// proteksi admin[cite: 12]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

// validasi NISN[cite: 12]
$nisn = isset($_GET['nisn']) ? $_GET['nisn'] : '';

if (empty($nisn)) {
    die("NISN tidak ditemukan di URL");
}

// prepared statement[cite: 12]
$stmt = mysqli_prepare($conn, "SELECT * FROM siswa WHERE nisn = ?");
mysqli_stmt_bind_param($stmt, "s", $nisn);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("DATA SISWA TIDAK DITEMUKAN");
}

$page_title = "Edit Data Siswa";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Edit Data Siswa</h2>
            <p>Perbarui informasi profil, kontak, dan data akademik siswa.</p>
        </div>
        <a href="data_siswa.php" class="btn btn-secondary" style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
    </header>

    <section class="form-section">
        <article class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-body">
                <form action="../../process/admin/edit_siswa.php" method="POST" id="editForm" class="modern-form">

                    <!-- Baris 1: NISN & Username -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nisn">Nomor Induk Siswa Nasional (NISN)</label>
                            <div class="input-wrapper">
                                <input type="text" id="nisn" name="nisn" value="<?= htmlspecialchars($data['nisn']) ?>" readonly class="input-readonly">
                            </div>
                            <small class="text-muted fs-sm" style="margin-top: 4px; display: block;">NISN bersifat permanen dan tidak dapat diubah.</small>
                        </div>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <div class="input-wrapper">
                                <input type="text" id="username" name="username" value="<?= htmlspecialchars($data['username']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2: Nama & Email -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <div class="input-wrapper">
                                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Akses</label>
                            <div class="input-wrapper">
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Baris 3: HP & Kelas -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="no_hp">Nomor HP / WhatsApp</label>
                            <div class="input-wrapper">
                                <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <div class="input-wrapper">
                                <input type="text" id="kelas" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Baris 4: Jurusan -->
                    <div class="form-group">
                        <label for="jurusan">Jurusan Akademik</label>
                        <div class="input-wrapper">
                            <select name="jurusan" id="jurusan" class="modern-select">
                                <option value="Akuntansi dan Keuangan Lembaga" <?= $data['jurusan']=="Akuntansi dan Keuangan Lembaga" ? "selected" : "" ?>>Akuntansi dan Keuangan Lembaga</option>
                                <option value="Otomatisasi dan Tata Kelola Perkantoran" <?= $data['jurusan']=="Otomatisasi dan Tata Kelola Perkantoran" ? "selected" : "" ?>>Otomatisasi dan Tata Kelola Perkantoran</option>
                                <option value="Teknik Komputer dan Jaringan" <?= $data['jurusan']=="Teknik Komputer dan Jaringan" ? "selected" : "" ?>>Teknik Komputer dan Jaringan</option>
                                <option value="Multimedia" <?= $data['jurusan']=="Multimedia" ? "selected" : "" ?>>Multimedia</option>
                            </select>
                        </div>
                    </div>

                    <!-- Area Tombol -->
                    <div class="form-actions" style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary" id="btnSubmit" style="display: flex; align-items: center; gap: 8px;">
                            <span class="btn-text">Simpan Perubahan</span>
                            <span class="spinner hidden"></span>
                        </button>
                    </div>

                </form>
            </div>
        </article>
    </section>

</main>

<!-- Vanilla JS untuk Loading State -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const editForm = document.getElementById('editForm');
        const btnSubmit = document.getElementById('btnSubmit');

        editForm.addEventListener('submit', () => {
            btnSubmit.classList.add('loading');
            btnSubmit.querySelector('.btn-text').textContent = 'Menyimpan...';
            btnSubmit.querySelector('.spinner').classList.remove('hidden');
        });
    });
</script>

<?php include "../../components/footer.php"; ?>