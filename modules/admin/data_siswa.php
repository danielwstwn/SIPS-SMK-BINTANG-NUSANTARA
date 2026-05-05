<?php
session_start();
require_once "../../config/database.php";

// proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$page_title = "Data Siswa";

// ambil semua data siswa[cite: 11]
$query = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama_lengkap ASC");

if (!$query) {
    die("QUERY ERROR: " . mysqli_error($conn));
}

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Manajemen Data Siswa</h2>
            <p>Kelola data akun, profil, dan akses kredensial siswa terdaftar.</p>
        </div>
    </header>

    <!-- SEARCH + EXPORT TOOLBAR -->
    <section class="toolbar-modern flex-between">
        <form class="filter-form" role="search" onsubmit="return false" style="flex: 1;">
            <div class="search-wrapper">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input
                    type="text"
                    id="searchInput"
                    class="input-search"
                    placeholder="Cari NISN, Nama, Username, Email, Kelas..."
                    onkeyup="searchSiswa()"
                >
            </div>
        </form>

        <a href="../../process/admin/export_excel.php?type=siswa" target="_blank" class="btn btn-success" style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="16" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            Export Excel
        </a>
    </section>

    <!-- TABLE DATA SISWA -->
    <section class="table-card">
        <div class="table-responsive">
            <table class="data-table" id="siswaTable">
                <thead>
                    <tr>
                        <th>Profil Siswa</th>
                        <th>Kontak</th>
                        <th>Akademik</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr class="siswa-row">
                                <!-- Data Pencarian Terselubung (agar pencarian JS tetap bekerja pada semua field) -->
                                <td class="hidden-search-data" style="display:none;">
                                    <span class="nisn"><?= htmlspecialchars($row['nisn']) ?></span>
                                    <span class="username"><?= htmlspecialchars($row['username']) ?></span>
                                </td>

                                <td>
                                    <div class="user-info">
                                        <span class="nama fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></span>
                                        <span class="text-muted fs-sm">NIsn: <?= htmlspecialchars($row['nisn']) ?> | @<?= htmlspecialchars($row['username']) ?></span>
                                    </div>
                                </td>

                                <td>
                                    <div class="user-info">
                                        <span class="email fw-medium"><?= htmlspecialchars($row['email'] ?: '-') ?></span>
                                        <span class="text-muted fs-sm"><?= htmlspecialchars($row['no_hp'] ?: 'Tidak ada no HP') ?></span>
                                    </div>
                                </td>

                                <td>
                                    <div class="user-info">
                                        <span class="kelas fw-bold text-primary"><?= htmlspecialchars($row['kelas'] ?: '-') ?></span>
                                        <span class="jurusan badge-outline" style="margin-top: 4px; display: inline-block; width: fit-content;">
                                            <?= htmlspecialchars($row['jurusan'] ?: '-') ?>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="action-group" style="display: flex; gap: 8px; justify-content: center;">
                                        <!-- Tombol Edit -->
                                        <a href="../../modules/admin/edit_siswa.php?nisn=<?= $row['nisn'] ?>" class="btn-action" title="Edit Profil">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </a>

                                        <!-- Tombol Reset Password -->
                                        <a href="../../process/admin/reset_password.php?nisn=<?= $row['nisn'] ?>" onclick="return confirm('Reset password siswa ini menjadi default?')" class="btn-action btn-action-warning" title="Reset Password">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <a href="../../process/admin/delete_siswa.php?nisn=<?= $row['nisn'] ?>" onclick="return confirm('Peringatan: Menghapus data siswa juga akan menghapus SEMUA riwayat pengaduan mereka. Yakin lanjutkan?')" class="btn-action btn-action-danger" title="Hapus Akun">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr id="emptyDbRow">
                            <td colspan="4">
                                <div class="empty-state">
                                    <span class="empty-icon">👥</span>
                                    <h3>Belum Ada Data Siswa</h3>
                                    <p>Saat ini tidak ada siswa yang terdaftar di dalam sistem.</p>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- State jika data tidak ditemukan saat pencarian -->
            <div id="emptySearchState" class="empty-state hidden">
                <span class="empty-icon">🔍</span>
                <h3>Siswa Tidak Ditemukan</h3>
                <p>Tidak ada data siswa yang cocok dengan kata kunci pencarian Anda.</p>
            </div>
        </div>
    </section>

</main>

<script>
function searchSiswa(){
    const input = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll(".siswa-row");
    const emptySearchState = document.getElementById("emptySearchState");
    const tableHeader = document.querySelector(".data-table thead");
    let hasVisibleRow = false;

    rows.forEach(row => {
        // Mengambil teks dari berbagai elemen dalam baris
        const nisn = row.querySelector(".nisn").innerText.toLowerCase();
        const nama = row.querySelector(".nama").innerText.toLowerCase();
        const username = row.querySelector(".username").innerText.toLowerCase();
        const email = row.querySelector(".email").innerText.toLowerCase();
        const kelas = row.querySelector(".kelas").innerText.toLowerCase();
        const jurusan = row.querySelector(".jurusan").innerText.toLowerCase();

        if(
            nisn.includes(input) ||
            nama.includes(input) ||
            username.includes(input) ||
            email.includes(input) ||
            kelas.includes(input) ||
            jurusan.includes(input)
        ){
            row.style.display = "";
            hasVisibleRow = true;
        } else {
            row.style.display = "none";
        }
    });

    if(rows.length > 0) {
        if (!hasVisibleRow) {
            emptySearchState.classList.remove("hidden");
            tableHeader.style.display = "none";
        } else {
            emptySearchState.classList.add("hidden");
            tableHeader.style.display = "";
        }
    }
}
</script>

<?php include "../../components/footer.php"; ?>