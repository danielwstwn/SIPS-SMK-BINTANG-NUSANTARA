<?php
session_start();
require_once "../../config/database.php";

$nisn = isset($_SESSION['nisn']) ? $_SESSION['nisn'] : null;

if (!$nisn) {
    header("Location: ../../auth/login.php");
    exit;
}

// ambil data siswa[cite: 19]
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn'");
$data = mysqli_fetch_assoc($query);

$page_title = "Edit Profil";
?>

<?php include "../../components/header.php"; ?>
<?php include "../../components/navbar.php"; ?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Edit Profil</h2>
            <p>Perbarui informasi kontak dan nama lengkap Anda.</p>
        </div>
        <a href="profil.php" class="btn btn-secondary btn-icon-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
    </header>

    <!-- FORM EDIT PROFIL -->
    <section class="form-section">
        <article class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-body" style="padding: 2rem;">

                <form action="../../process/siswa/edit_profil_process.php" method="POST" id="editProfilForm" class="modern-form">

                    <!-- Menyimpan NISN untuk proses update database[cite: 19] -->
                    <input type="hidden" name="nisn" value="<?= htmlspecialchars($data['nisn']) ?>">

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                id="nama_lengkap"
                                name="nama_lengkap"
                                value="<?= htmlspecialchars($data['nama_lengkap']) ?>" 
                                required
                            >
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Akses</label>
                            <div class="input-wrapper">
                                <input 
                                    type="email" 
                                    id="email"
                                    name="email"
                                    value="<?= htmlspecialchars($data['email']) ?>"
                                    placeholder="contoh@email.com"
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No. HP / WhatsApp</label>
                            <div class="input-wrapper">
                                <input 
                                    type="text" 
                                    id="no_hp"
                                    name="no_hp"
                                    value="<?= htmlspecialchars($data['no_hp']) ?>"
                                    placeholder="Contoh: 08123456789"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary btn-icon-text" id="btnSubmit">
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
        const form = document.getElementById('editProfilForm');
        const btnSubmit = document.getElementById('btnSubmit');

        form.addEventListener('submit', () => {
            btnSubmit.classList.add('loading');
            btnSubmit.querySelector('.btn-text').textContent = 'Menyimpan...';
            btnSubmit.querySelector('.spinner').classList.remove('hidden');
        });
    });
</script>

<?php include "../../components/footer.php"; ?>