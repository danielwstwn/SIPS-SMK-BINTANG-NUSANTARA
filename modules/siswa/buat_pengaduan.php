<?php
session_start();
require_once "../../config/database.php";

// proteksi siswa[cite: 18]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../../auth/login.php");
    exit;
}

$page_title = "Buat Pengaduan Baru";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Buat Laporan Baru</h2>
            <p>Sampaikan keluhan, aspirasi, atau temuan Anda dengan detail dan jelas.</p>
        </div>
        <a href="pengaduan.php" class="btn btn-secondary btn-icon-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
    </header>

    <!-- FORM PENGADUAN -->
    <section class="form-section">
        <article class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-body" style="padding: 2rem;">
                
                <form 
                    action="../../process/siswa/pengaduan_process.php" 
                    method="POST" 
                    enctype="multipart/form-data" 
                    id="buatPengaduanForm"
                    class="modern-form"
                >
                    <!-- Judul Pengaduan -->
                    <div class="form-group">
                        <label for="judul_pengaduan">Judul Laporan</label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                id="judul_pengaduan"
                                name="judul_pengaduan" 
                                placeholder="Contoh: Kerusakan Proyektor di Kelas XII TKJ" 
                                required
                            >
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="form-group">
                        <label for="kategori">Kategori Laporan</label>
                        <div class="input-wrapper">
                            <select name="kategori" id="kategori" class="modern-select" required>
                                <option value="" disabled selected>-- Pilih Kategori yang Sesuai --</option>
                                <option value="Akademik">Akademik</option>
                                <option value="Guru">Guru</option>
                                <option value="Fasilitas">Fasilitas Sekolah</option>
                                <option value="Bullying">Perundungan (Bullying)</option>
                                <option value="Disiplin">Pelanggaran Disiplin</option>
                                <option value="Administrasi">Administrasi & TU</option>
                                <option value="Diskriminasi">Diskriminasi</option>
                            </select>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Laporan</label>
                        <div class="input-wrapper">
                            <textarea 
                                name="deskripsi" 
                                id="deskripsi"
                                rows="6" 
                                placeholder="Ceritakan kronologi kejadian atau rincian keluhan Anda secara lengkap..." 
                                style="resize: vertical;"
                                required
                            ></textarea>
                        </div>
                    </div>

                    <!-- Bukti (Opsional) -->
                    <div class="form-group">
                        <label for="bukti">Lampirkan Bukti (Opsional)</label>
                        <div class="input-wrapper">
                            <input 
                                type="file" 
                                name="bukti" 
                                id="bukti"
                                class="custom-file-input"
                                accept=".jpg,.jpeg,.png,.pdf,.webp"
                            >
                        </div>
                        <small class="text-muted fs-sm" style="margin-top: 6px; display: block;">
                            Format yang didukung: JPG, PNG, WEBP, PDF. Ukuran maksimal: 2MB.
                        </small>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-actions" style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary btn-icon-text" id="btnSubmit">
                            <span class="btn-text">Kirim Laporan Sekarang</span>
                            <span class="spinner hidden"></span>
                        </button>
                    </div>

                </form>

            </div>
        </article>
    </section>

</main>

<!-- Vanilla JS untuk Loading State & Form Handling -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('buatPengaduanForm');
        const btnSubmit = document.getElementById('btnSubmit');

        form.addEventListener('submit', () => {
            btnSubmit.classList.add('loading');
            btnSubmit.querySelector('.btn-text').textContent = 'Mengirim Data...';
            btnSubmit.querySelector('.spinner').classList.remove('hidden');
        });
    });
</script>

<?php include "../../components/footer.php"; ?>