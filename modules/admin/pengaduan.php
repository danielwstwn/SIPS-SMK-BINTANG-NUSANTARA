<?php
session_start();
require_once "../../config/database.php";

// proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

// Mengambil data pengaduan beserta nama siswa
$query = mysqli_query($conn, "
    SELECT p.*, s.nama_lengkap 
    FROM pengaduan p 
    JOIN siswa s ON p.nisn = s.nisn
    ORDER BY p.tanggal_pengaduan DESC
");

if (!$query) {
    die("QUERY ERROR: " . mysqli_error($conn));
}

$page_title = "Manajemen Pengaduan";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Manajemen Pengaduan</h2>
            <p>Kelola dan tindak lanjuti seluruh laporan pengaduan dari siswa.</p>
        </div>
    </header>

    <!-- SEARCH & FILTER -->
    <section class="toolbar-modern">
        <form class="filter-form" role="search" onsubmit="return false">
            <div class="search-wrapper">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input
                    type="text"
                    id="searchInput"
                    class="input-search"
                    placeholder="Cari NISN, nama, judul, atau kategori..."
                    onkeyup="filterTable()">
            </div>

            <div class="filter-wrapper">
                <select id="statusFilter" class="modern-select" onchange="filterTable()">
                    <option value="all">Semua Status</option>
                    <option value="menunggu-verifikasi">Menunggu Verifikasi</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
        </form>
    </section>

    <!-- DATA PENGADUAN -->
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
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                            <?php
                            $status_class = strtolower(str_replace(' ', '-', $row['status']));
                            ?>
                            <tr class="pengaduan-row" data-status="<?= $status_class ?>">

                                <!-- Tambahkan atribut data-label di setiap <td> -->
                                <td class="tanggal" data-label="Tanggal">
                                    <?= date('d M Y, H:i', strtotime($row['tanggal_pengaduan'])) ?>
                                </td>

                                <td data-label="Siswa">
                                    <div class="user-info">
                                        <span class="nama fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></span>
                                        <span class="nisn text-muted fs-sm"><?= htmlspecialchars($row['nisn']) ?></span>
                                    </div>
                                </td>

                                <td class="judul fw-medium">
                                    <?= htmlspecialchars($row['judul_pengaduan']) ?>
                                </td>

                                <td class="kategori" data-label="Kategori">
                                    <span class="badge-outline"><?= htmlspecialchars($row['kategori']) ?></span>
                                </td>

                                <td data-label="Status">
                                    <span class="badge badge-<?= $status_class ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>

                                <td class="action-cell text-center" data-label="Aksi">
                                    <a class="btn-action" href="detail_pengaduan.php?id=<?= $row['id_pengaduan'] ?>" title="Tindak Lanjuti">
                                        Lihat Detail &rarr;
                                    </a>
                                </td>

                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr id="emptyDbRow">
                            <td colspan="6">
                                <div class="empty-state">
                                    <span class="empty-icon">📭</span>
                                    <h3>Belum Ada Laporan</h3>
                                    <p>Saat ini tidak ada data pengaduan yang terdaftar di sistem.</p>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- State jika data tidak ditemukan saat pencarian via JS -->
            <div id="emptySearchState" class="empty-state hidden">
                <span class="empty-icon">🔍</span>
                <h3>Data Tidak Ditemukan</h3>
                <p>Tidak ada pengaduan yang cocok dengan kata kunci atau filter status tersebut.</p>
            </div>
        </div>
    </section>

</main>

<script>
    /* ========================
   SEARCH + FILTER TABLE
======================== */
    function filterTable() {
        const search = document.getElementById("searchInput").value.toLowerCase();
        const status = document.getElementById("statusFilter").value;
        const rows = document.querySelectorAll(".pengaduan-row");
        const emptySearchState = document.getElementById("emptySearchState");
        const tableHeader = document.querySelector(".data-table thead");
        let hasVisibleRow = false;

        rows.forEach(function(row) {
            const nisn = row.querySelector(".nisn").innerText.toLowerCase();
            const nama = row.querySelector(".nama").innerText.toLowerCase();
            const judul = row.querySelector(".judul").innerText.toLowerCase();
            const kategori = row.querySelector(".kategori").innerText.toLowerCase();
            const rowStatus = row.dataset.status;

            const cocokSearch = nisn.includes(search) || nama.includes(search) || judul.includes(search) || kategori.includes(search);
            const cocokStatus = status === "all" || rowStatus === status;

            if (cocokSearch && cocokStatus) {
                row.style.display = "";
                hasVisibleRow = true;
            } else {
                row.style.display = "none";
            }
        });

        // Logika untuk menampilkan empty state pencarian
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
</script>

<?php include "../../components/footer.php"; ?>