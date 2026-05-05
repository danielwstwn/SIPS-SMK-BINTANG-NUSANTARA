<?php
session_start();

// proteksi siswa[cite: 21]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../../auth/login.php");
    exit;
}

$page_title = "Ubah Password";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Ubah Password</h2>
            <p>Lindungi akun Anda dengan menggunakan kombinasi password yang kuat.</p>
        </div>
        <a href="profil.php" class="btn btn-secondary btn-icon-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
    </header>

    <!-- FORM UBAH PASSWORD -->
    <section class="form-section">
        
        <!-- Menggunakan class form-wrapper-wide untuk membatasi lebar form agar tidak terlalu panjang -->
        <div class="form-wrapper-wide" style="margin: 0 auto;">
            <article class="card">
                <div class="card-body" style="padding: 2rem;">

                    <form action="../../process/siswa/ubah_password_process.php" method="POST" id="ubahPasswordForm" class="modern-form">

                        <!-- Password Lama -->
                        <div class="form-group">
                            <label for="password_lama">Password Lama</label>
                            <div class="input-wrapper">
                                <input 
                                    type="password" 
                                    id="password_lama"
                                    name="password_lama" 
                                    placeholder="Masukkan password saat ini" 
                                    required
                                >
                                <button type="button" class="btn-icon toggle-password" data-target="password_lama" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Password Baru -->
                        <div class="form-group">
                            <label for="password_baru">Password Baru</label>
                            <div class="input-wrapper">
                                <input 
                                    type="password" 
                                    id="password_baru"
                                    name="password_baru" 
                                    placeholder="Minimal 6 karakter" 
                                    required
                                >
                                <button type="button" class="btn-icon toggle-password" data-target="password_baru" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="form-group">
                            <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                            <div class="input-wrapper">
                                <input 
                                    type="password" 
                                    id="konfirmasi_password"
                                    name="konfirmasi_password" 
                                    placeholder="Ulangi password baru" 
                                    required
                                >
                                <button type="button" class="btn-icon toggle-password" data-target="konfirmasi_password" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn btn-primary btn-icon-text" id="btnSubmit">
                                <span class="btn-text">Simpan Password</span>
                                <span class="spinner hidden"></span>
                            </button>
                        </div>

                    </form>

                </div>
            </article>
        </div>

    </section>

</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('ubahPasswordForm');
        const btnSubmit = document.getElementById('btnSubmit');
        const toggleButtons = document.querySelectorAll('.toggle-password');
        const passwordBaru = document.getElementById('password_baru');
        const konfirmasiPassword = document.getElementById('konfirmasi_password');

        // 1. Logika untuk Show/Hide Password pada semua input
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const inputField = document.getElementById(targetId);
                const eyeIcon = this.querySelector('.eye-icon');
                
                const isPassword = inputField.getAttribute('type') === 'password';
                inputField.setAttribute('type', isPassword ? 'text' : 'password');
                
                // Ubah SVG ikon mata
                if (isPassword) {
                    eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
                } else {
                    eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                }
            });
        });

        // 2. Validasi Form & Loading State sebelum Submit
        form.addEventListener('submit', (e) => {
            // Mencegah request jika password baru & konfirmasi tidak cocok
            if (passwordBaru.value !== konfirmasiPassword.value) {
                e.preventDefault();
                // Memanggil fungsi Toast Notification global dari footer
                if(typeof window.showGlobalToast === 'function') {
                    window.showGlobalToast('Konfirmasi password tidak cocok dengan password baru.', 'error');
                } else {
                    alert('Konfirmasi password tidak cocok dengan password baru.');
                }
                konfirmasiPassword.focus();
                return;
            }

            // Memulai efek loading jika validasi berhasil
            btnSubmit.classList.add('loading');
            btnSubmit.querySelector('.btn-text').textContent = 'Memproses...';
            btnSubmit.querySelector('.spinner').classList.remove('hidden');
        });
    });
</script>

<?php include "../../components/footer.php"; ?>