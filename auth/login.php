<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengaduan Siswa</title>
    <link rel="stylesheet" href="/sistem-pengaduan-siswa/assets/css/style.css">
</head>
<body class="auth-body">

    <div id="customToast" class="toast-notification"></div>

    <main class="auth-wrapper">
        <section class="auth-banner fade-in-left">
            <div class="banner-content">
                <img src="/sistem-pengaduan-siswa/assets/images/logo.png" alt="Logo SMK Bintang Nusantara" class="banner-logo">
                <h1>SMK BINTANG NUSANTARA</h1>
                <p>Sistem Pengaduan Siswa merupakan sarana resmi bagi siswa untuk menyampaikan keluhan, aspirasi, maupun laporan secara aman, tertib, dan bertanggung jawab demi menciptakan lingkungan sekolah yang lebih baik.</p>
                
                <div class="banner-features">
                    <div class="feature-item">
                        <span class="icon">🔒</span>
                        <span>Privasi Terjamin Aman</span>
                    </div>
                    <div class="feature-item">
                        <span class="icon">⚡</span>
                        <span>Penanganan Cepat & Tepat</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="auth-form-container fade-in-right">
            <div class="form-wrapper">
                <header class="form-header">
                    <h2>Selamat Datang Kembali 👋</h2>
                    <p>Silakan masuk ke akun Anda untuk melanjutkan.</p>
                </header>

                <form action="/sistem-pengaduan-siswa/process/auth/login_process.php" method="POST" id="loginForm" class="modern-form">
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-wrapper">
                            <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required autocomplete="current-password">
                            <button type="button" id="togglePassword" class="btn-icon" aria-label="Tampilkan password">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-actions">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember">
                            <span class="checkmark"></span>
                            Ingat Saya
                        </label>
                        <a href="javascript:void(0)" id="lupaPasswordBtn" class="text-link">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="btnSubmit">
                        <span class="btn-text">Masuk Sekarang</span>
                        <span class="spinner hidden"></span>
                    </button>

                </form>

                <footer class="form-footer">
                    <p>Belum punya akun? <a href="register.php" class="text-link fw-bold">Daftar di sini</a></p>
                </footer>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const loginForm = document.getElementById('loginForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const lupaPasswordBtn = document.getElementById('lupaPasswordBtn');

            // 1. Fitur Toggle Password (Show/Hide)
            togglePassword.addEventListener('click', () => {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                
                if (isPassword) {
                    eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
                } else {
                    eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                }
            });

            // 2. Loading State pada Tombol Submit
            loginForm.addEventListener('submit', () => {
                btnSubmit.classList.add('loading');
                btnSubmit.querySelector('.btn-text').textContent = 'Memproses...';
                btnSubmit.querySelector('.spinner').classList.remove('hidden');
                // Tombol di-disable untuk mencegah double submit (bisa diaktifkan jika menggunakan AJAX)
                // btnSubmit.disabled = true; 
            });

            // 3. Custom Toast Notification (Menggantikan Alert Bawaan)
            const showToast = (message, type = 'info') => {
                const toast = document.getElementById('customToast');
                toast.textContent = message;
                toast.className = `toast-notification show ${type}`;
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3500);
            };

            lupaPasswordBtn.addEventListener('click', () => {
                showToast('Jika lupa password, silakan hubungi Admin di Ruang Tata Usaha.', 'info');
            });
        });
    </script>
</body>
</html>