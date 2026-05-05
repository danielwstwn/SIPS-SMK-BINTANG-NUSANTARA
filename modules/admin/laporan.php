<?php
session_start();
require_once "../../config/database.php";

// Proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$page_title = "Laporan Pengaduan";

// Ambil semua data pengaduan[cite: 15]
$query = mysqli_query($conn, "
    SELECT p.*, s.nama_lengkap 
    FROM pengaduan p 
    JOIN siswa s ON p.nisn = s.nisn
    ORDER BY p.tanggal_pengaduan DESC
");

if (!$query) {
    die("QUERY ERROR: " . mysqli_error($conn));
}

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Laporan Pengaduan</h2>
            <p>Rekapitulasi, filter, dan cetak data seluruh pengaduan siswa.</p>
        </div>
    </header>

    <!-- FILTER & SEARCH TOOLBAR -->
    <section class="toolbar-modern">
        <form class="filter-form" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;" onsubmit="return false;">
            
            <!-- Pencarian Teks -->
            <div class="search-wrapper" style="flex: 1; min-width: 250px;">
                <label for="searchInput" class="fs-sm fw-bold text-muted" style="margin-bottom: 6px; display: block;">Pencarian</label>
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="top: 36px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input 
                    type="text" 
                    id="searchInput" 
                    class="input-search" 
                    placeholder="Cari NISN, Nama, Judul..."
                >
            </div>

            <!-- Filter Status -->
            <div class="filter-wrapper" style="min-width: 180px;">
                <label for="statusFilter" class="fs-sm fw-bold text-muted" style="margin-bottom: 6px; display: block;">Status Laporan</label>
                <select id="statusFilter" class="modern-select">
                    <option value="all">Semua Status</option>
                    <option value="menunggu-verifikasi">Menunggu Verifikasi</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <!-- Filter Tanggal Mulai -->
            <div class="filter-wrapper">
                <label for="startDate" class="fs-sm fw-bold text-muted" style="margin-bottom: 6px; display: block;">Dari Tanggal</label>
                <input type="date" id="startDate" class="input-search" style="padding-left: 1rem; width: auto;">
            </div>

            <!-- Filter Tanggal Akhir -->
            <div class="filter-wrapper">
                <label for="endDate" class="fs-sm fw-bold text-muted" style="margin-bottom: 6px; display: block;">Sampai Tanggal</label>
                <input type="date" id="endDate" class="input-search" style="padding-left: 1rem; width: auto;">
            </div>

            <!-- Tombol Export Excel -->
            <div class="filter-wrapper">
                <a href="/sistem-pengaduan-siswa/process/admin/export_excel.php?type=pengaduan" target="_blank" class="btn btn-success" style="display: flex; align-items: center; gap: 8px; height: 42px; padding: 0 1.25rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="16" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    Export Excel
                </a>
            </div>

        </form>
    </section>

    <!-- TABEL LAPORAN -->
    <section class="table-card">
        <div class="table-responsive">
            <table class="data-table" id="pengaduanTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Judul Laporan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($query) > 0) { ?>
                    
                    <?php while ($row = mysqli_fetch_assoc($query)) { 
                        // Persiapan format status untuk badge dan JS data-status
                        $status_class = strtolower(str_replace(' ', '-', $row['status']));
                        
                        // Ekstrak tanggal mentah (YYYY-MM-DD) khusus untuk filter JS
                        $raw_date = date('Y-m-d', strtotime($row['tanggal_pengaduan']));
                    ?>

                    <tr class="laporan-row" data-status="<?= $status_class ?>" data-date="<?= $raw_date ?>">

                        <td class="tanggal">
                            <?= date('d M Y, H:i', strtotime($row['tanggal_pengaduan'])) ?>
                        </td>

                        <td>
                            <div class="user-info">
                                <span class="nama fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></span>
                                <span class="nisn text-muted fs-sm"><?= htmlspecialchars($row['nisn']) ?></span>
                            </div>
                        </td>

                        <td class="judul fw-medium">
                            <?= htmlspecialchars($row['judul_pengaduan']) ?>
                        </td>

                        <td class="kategori">
                            <span class="badge-outline"><?= htmlspecialchars($row['kategori']) ?></span>
                        </td>

                        <td>
                            <span class="badge badge-<?= $status_class ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>

                    </tr>

                    <?php } ?>

                <?php } else { ?>
                    <!-- State Database Kosong -->
                    <tr id="emptyDbRow">
                        <td colspan="5">
                            <div class="empty-state">
                                <span class="empty-icon">📂</span>
                                <h3>Belum Ada Laporan</h3>
                                <p>Saat ini tidak ada data laporan yang masuk ke dalam sistem.</p>
                            </div>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>

            <!-- State Pencarian Tidak Ditemukan -->
            <div id="emptySearchState" class="empty-state hidden">
                <span class="empty-icon">🔍</span>
                <h3>Laporan Tidak Ditemukan</h3>
                <p>Tidak ada laporan yang cocok dengan filter teks, status, maupun rentang tanggal yang Anda pilih.</p>
            </div>

        </div>
    </section>

</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById("searchInput");
        const statusFilter = document.getElementById("statusFilter");
        const startDate = document.getElementById("startDate");
        const endDate = document.getElementById("endDate");

        // Deteksi perubahan pada semua elemen input/select secara live[cite: 15]
        const filterElements = [searchInput, statusFilter, startDate, endDate];
        filterElements.forEach(el => el.addEventListener("input", filterTable));

        function filterTable() {
            const searchVal = searchInput.value.toLowerCase();
            const statusVal = statusFilter.value;
            const startVal = startDate.value; // Format: YYYY-MM-DD
            const endVal = endDate.value;     // Format: YYYY-MM-DD
            
            const rows = document.querySelectorAll(".laporan-row");
            const emptySearchState = document.getElementById("emptySearchState");
            const tableHeader = document.querySelector(".data-table thead");
            let hasVisibleRow = false;

            rows.forEach(row => {
                const textContext = row.innerText.toLowerCase();
                const rowStatus = row.dataset.status;
                const rowDate = row.dataset.date; // Ekstrak raw date dari attribute

                // 1. Cek Text Search
                const matchSearch = textContext.includes(searchVal);
                
                // 2. Cek Dropdown Status
                const matchStatus = (statusVal === "all" || rowStatus === statusVal);
                
                // 3. Cek Rentang Tanggal (Perbandingan string ISO langsung)
                let matchDate = true;
                if (startVal && rowDate < startVal) matchDate = false;
                if (endVal && rowDate > endVal) matchDate = false;

                // Terapkan visibility baris jika semua kondisi cocok
                if (matchSearch && matchStatus && matchDate) {
                    row.style.display = "";
                    hasVisibleRow = true;
                } else {
                    row.style.display = "none";
                }
            });

            // Toggle Empty State JS
            if (rows.length > 0) {
                if (!hasVisibleRow) {
                    emptySearchState.classList.remove("hidden");
                    tableHeader.style.display = "none";
                } else {
                    emptySearchState.classList.add("hidden");
                    tableHeader.style.display = "";
                }
            }
        }
    });
</script>

<?php include "../../components/footer.php"; ?>