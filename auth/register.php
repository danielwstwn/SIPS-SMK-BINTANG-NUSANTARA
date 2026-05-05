<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Pengaduan Siswa</title>
    <link rel="stylesheet" href="/sistem-pengaduan-siswa/assets/css/style.css">
</head>
<body class="auth-body">

    <!-- Komponen Toast Notification -->
    <div id="customToast" class="toast-notification"></div>

    <main class="auth-wrapper register-wrapper">
        <!-- Panel Kiri: Informasi / Branding -->
        <section class="auth-banner fade-in-left">
            <div class="banner-content">
                <img src="/sistem-pengaduan-siswa/assets/images/logo.png" alt="Logo SMK Bintang Nusantara" class="banner-logo">
                <h1>SMK BINTANG NUSANTARA</h1>
                <p>Bergabunglah dengan portal pengaduan resmi kami. Suara Anda berkontribusi besar dalam menciptakan lingkungan pendidikan yang positif dan mendukung.</p>
                
                <div class="banner-features">
                    <div class="feature-item">
                        <span class="icon">📝</span>
                        <span>Proses Registrasi Mudah</span>
                    </div>
                    <div class="feature-item">
                        <span class="icon">🛡️</span>
                        <span>Data Terenkripsi & Aman</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Panel Kanan: Form Register -->
        <section class="auth-form-container fade-in-right">
            <div class="form-wrapper form-wrapper-wide">
                <header class="form-header">
                    <h2>Buat Akun Baru 🚀</h2>
                    <p>Lengkapi data diri Anda di bawah ini dengan benar.</p>
                </header>

                <form action="/sistem-pengaduan-siswa/process/auth/register_process.php" method="POST" id="registerForm" class="modern-form">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nisn">NISN</label>
                            <div class="input-wrapper">
                                <input type="text" id="nisn" name="nisn" placeholder="Nomor Induk Siswa Nasional" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <div class="input-wrapper">
                                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Sesuai kartu identitas" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <div class="input-wrapper">
                                <input type="text" id="username" name="username" placeholder="Pilih username unik" required autocomplete="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-wrapper">
                                <input type="email" id="email" name="email" placeholder="contoh@email.com">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-wrapper">
                                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                                <button type="button" class="btn-icon toggle-password" data-target="password" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Konfirmasi Password</label>
                            <div class="input-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required autocomplete="new-password">
                                <button type="button" class="btn-icon toggle-password" data-target="confirm_password" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <div class="input-wrapper">
                                <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <div class="input-wrapper">
                                <input type="text" id="kelas" name="kelas" placeholder="Contoh: X, XI, XII">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <div class="input-wrapper">
                            <select id="jurusan" name="jurusan" required class="modern-select">
                                <option value="" disabled selected>-- Pilih Jurusan Anda --</option>
                                <option value="Akuntansi dan Keuangan Lembaga">Akuntansi dan Keuangan Lembaga</option>
                                <option value="Otomatisasi dan Tata Kelola Perkantoran">Otomatisasi dan Tata Kelola Perkantoran</option>
                                <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                                <option value="Multimedia">Multimedia</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="btnSubmit">
                        <span class="btn-text">Daftar Akun</span>
                        <span class="spinner hidden"></span>
                    </button>

                </form>

                <footer class="form-footer">
                    <p>Sudah punya akun? <a href="login.php" class="text-link fw-bold">Login di sini</a></p>
                </footer>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const registerForm = document.getElementById('registerForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const toggleButtons = document.querySelectorAll('.toggle-password');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');

            // 1. Fitur Toggle Show/Hide Multi-Password
            toggleButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const inputField = document.getElementById(targetId);
                    const eyeIcon = this.querySelector('.eye-icon');
                    const isPassword = inputField.getAttribute('type') === 'password';
                    
                    inputField.setAttribute('type', isPassword ? 'text' : 'password');
                    
                    if (isPassword) {
                        eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
                    } else {
                        eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                    }
                });
            });

            // 2. Custom Toast Notification
            const showToast = (message, type = 'error') => {
                const toast = document.getElementById('customToast');
                toast.textContent = message;
                toast.className = `toast-notification show ${type}`;
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 4000);
            };

            // 3. Validasi Form & Loading State
            registerForm.addEventListener('submit', (e) => {
                // Mencegah submit jika password tidak cocok
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    showToast('Konfirmasi password tidak cocok dengan password baru.', 'error');
                    confirmPassword.focus();
                    return;
                }

                // Jika validasi sukses, jalankan loading spinner
                btnSubmit.classList.add('loading');
                btnSubmit.querySelector('.btn-text').textContent = 'Memproses Pendaftaran...';
                btnSubmit.querySelector('.spinner').classList.remove('hidden');
            });
        });
    </script>
</body>
</html>