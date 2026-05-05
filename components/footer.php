</div>
<!-- /app-wrapper ditutup di sini -->

<!-- Footer Modern -->
<footer class="saas-footer">
    <div class="footer-container">
        <p>&copy; <?php echo date("Y"); ?> <strong>SMK Bina Nusantara</strong>. All Rights Reserved.</p>
        <p class="footer-subtext">
            Sistem Pengaduan Siswa<br>
            Created by <strong>Daniel Wahyu Setiawan</strong>
        </p>
    </div>
</footer>

<!-- GLOBAL SCRIPT -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Interaksi Mobile Menu Toggle
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const navMenu = document.getElementById('navMenuWrapper');

        if (mobileBtn && navMenu) {
            mobileBtn.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });
        }
    });

    // 2. Fungsi Toast Notification Global (bisa dipanggil dari modul manapun)
    window.showGlobalToast = function(message, type = 'info') {
        const toast = document.getElementById('customToast');
        if (toast) {
            toast.textContent = message;
            // Bersihkan class sebelumnya, lalu tambahkan yang baru
            toast.className = `toast-notification show ${type}`;

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3500);
        }
    };
    const currentUrl = window.location.href;
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (currentUrl.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });
</script>
</body>

</html>