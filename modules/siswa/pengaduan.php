<?php
session_start();
require_once "../../config/database.php";

// proteksi siswa[cite: 17]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../../auth/login.php");
    exit;
}

$nisn = $_SESSION['nisn'];

// Ambil data pengaduan siswa terkait[cite: 17]
$data = mysqli_query($conn, "
    SELECT * FROM pengaduan 
    WHERE nisn='$nisn'
    ORDER BY tanggal_pengaduan DESC
");

$page_title = "Pengaduan Saya";

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Riwayat Pengaduan</h2>
            <p>Daftar seluruh laporan, keluhan, atau aspirasi yang pernah Anda buat.</p>
        </div>
        <div class="header-actions">
            <a href="buat_pengaduan.php" class="btn btn-primary btn-icon-text">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Buat Pengaduan Baru
            </a>
        </div>
    </header>

    <!-- FILTER TOOLBAR -->
    <section class="toolbar-modern" aria-label="Filter pengaduan">
        <form class="filter-form flex-between" role="search" onsubmit="return false">
            
            <div class="search-wrapper">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input 
                    type="text" 
                    id="searchInput" 
                    class="input-search"
                    placeholder="Cari judul atau kategori laporan..."
                    onkeyup="filterPengaduan()"
                >
            </div>

            <div class="filter-wrapper">
                <select id="statusFilter" class="modern-select" onchange="filterPengaduan()">
                    <option value="all">Semua Status Laporan</option>
                    <option value="menunggu-verifikasi">Menunggu Verifikasi</option>
                    <option value="diproses">Sedang Diproses</option>
                    <option value="selesai">Telah Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

        </form>
    </section>

    <!-- LIST PENGADUAN (TICKET BOARD) -->
    <section class="report-grid" id="pengaduanList">

        <?php if (mysqli_num_rows($data) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <?php
                // Format kelas untuk badge status[cite: 17]
                $status_class = strtolower(str_replace(' ', '-', $row['status']));
                ?>

                <article class="card report-card pengaduan-item" data-status="<?= $status_class ?>">
                    <div class="card-body report-card-body">
                        
                        <!-- Card Header: Tanggal & Badge -->
                        <header class="report-header flex-between">
                            <span class="text-muted fs-sm flex-align-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-sm"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <?= date('d M Y', strtotime($row['tanggal_pengaduan'])) ?>
                            </span>
                            <span class="badge badge-<?= $status_class ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </header>

                        <!-- Card Content: Judul & Kategori -->
                        <div class="report-content">
                            <h3 class="judul report-title">
                                <?= htmlspecialchars($row['judul_pengaduan']) ?>
                            </h3>
                            <span class="kategori badge-outline">
                                <?= htmlspecialchars($row['kategori']) ?>
                            </span>
                        </div>

                        <!-- Card Footer: Link Detail -->
                        <footer class="report-footer">
                            <a href="detail_pengaduan.php?id=<?= $row['id_pengaduan'] ?>" class="text-link fw-bold flex-align-center right-align">
                                Lihat Detail
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-sm-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </footer>

                    </div>
                </article>

            <?php } ?>
        <?php } else { ?>
            
            <!-- State Jika Database Kosong -->
            <div class="empty-state-container">
                <div class="empty-state">
                    <span class="empty-icon">📝</span>
                    <h3>Belum Ada Laporan</h3>
                    <p>Anda belum pernah membuat laporan atau pengaduan. Silakan klik tombol "Buat Pengaduan Baru" untuk memulai.</p>
                </div>
            </div>

        <?php } ?>

    </section>

    <!-- State Jika Pencarian JS Tidak Menemukan Hasil -->
    <div id="emptySearchState" class="empty-state-container hidden">
        <div class="empty-state">
            <span class="empty-icon">🔍</span>
            <h3>Laporan Tidak Ditemukan</h3>
            <p>Tidak ada laporan yang cocok dengan kata kunci atau filter status tersebut.</p>
        </div>
    </div>

</main>

<script>
/* =========================
   SEARCH + FILTER STATUS
========================= */
function filterPengaduan(){
    const search = document.getElementById("searchInput").value.toLowerCase();
    const status = document.getElementById("statusFilter").value;
    const items = document.querySelectorAll(".pengaduan-item");
    const emptySearchState = document.getElementById("emptySearchState");
    let hasVisibleItem = false;

    items.forEach(function(item){
        const judul = item.querySelector(".judul").innerText.toLowerCase();
        const kategori = item.querySelector(".kategori").innerText.toLowerCase();
        const itemStatus = item.dataset.status;

        const cocokSearch = judul.includes(search) || kategori.includes(search);
        const cocokStatus = status === "all" || itemStatus === status;

        if (cocokSearch && cocokStatus) {
            item.style.display = "";
            hasVisibleItem = true;
        } else {
            item.style.display = "none";
        }
    });

    // Menampilkan pesan kosong jika tidak ada yang cocok
    if (items.length > 0) {
        if (!hasVisibleItem) {
            emptySearchState.classList.remove("hidden");
        } else {
            emptySearchState.classList.add("hidden");
        }
    }
}
</script>

<?php include "../../components/footer.php"; ?>