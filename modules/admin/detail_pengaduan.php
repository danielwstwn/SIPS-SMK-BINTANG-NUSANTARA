<?php
session_start();
require_once "../../config/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// query detail pengaduan beserta data pelapor[cite: 14]
$query = mysqli_query($conn, "
    SELECT p.*, s.nama_lengkap, s.nisn, s.kelas, s.jurusan, s.no_hp, s.email
    FROM pengaduan p
    JOIN siswa s ON p.nisn = s.nisn
    WHERE p.id_pengaduan = '$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pengaduan tidak ditemukan.");
}

$page_title = "Detail Pengaduan";

// Menyiapkan format status untuk CSS Badge[cite: 14]
$status_class = strtolower(str_replace(' ', '-', $data['status']));

include "../../components/header.php";
include "../../components/navbar.php";
?>

<main class="container fade-in-up">

    <!-- HEADER HALAMAN -->
    <header class="dashboard-header flex-between">
        <div>
            <h2 class="page-title">Detail Laporan</h2>
            <p>Tinjau rincian laporan dan perbarui status penanganan.</p>
        </div>
        <a href="pengaduan.php" class="btn btn-secondary" style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
    </header>

    <!-- LAYOUT GRID ASIMETRIS -->
    <div class="detail-layout">

        <!-- KOLOM KIRI: Data Pengaduan -->
        <section class="main-detail">
            <article class="card">
                <div class="card-body">
                    
                    <!-- Header Pengaduan -->
                    <div class="detail-header flex-between" style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                        <div>
                            <h3 style="font-size: 1.5rem; color: var(--text-dark); margin-bottom: 0.5rem;">
                                <?= htmlspecialchars($data['judul_pengaduan']) ?>
                            </h3>
                            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                                <span class="text-muted fs-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px; margin-right: 4px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <?= date('d M Y, H:i', strtotime($data['tanggal_pengaduan'])) ?>
                                </span>
                                <span class="badge-outline"><?= htmlspecialchars($data['kategori']) ?></span>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-<?= $status_class ?> fs-sm" style="padding: 0.5rem 1rem;">
                                <?= htmlspecialchars($data['status']) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Info Pelapor (Callout Box) -->
                    <div class="info-callout">
                        <h4 style="font-size: 0.9rem; margin-bottom: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Informasi Pelapor</h4>
                        <div class="flex-between" style="align-items: flex-start;">
                            <div>
                                <p class="fw-bold" style="color: var(--text-dark); margin-bottom: 0.2rem;"><?= htmlspecialchars($data['nama_lengkap']) ?></p>
                                <p class="text-muted fs-sm">NISN: <?= htmlspecialchars($data['nisn']) ?></p>
                            </div>
                            <div style="text-align: right;">
                                <p class="fw-medium text-primary" style="margin-bottom: 0.2rem;"><?= htmlspecialchars($data['kelas']) ?> - <?= htmlspecialchars($data['jurusan']) ?></p>
                                <p class="text-muted fs-sm"><?= htmlspecialchars($data['no_hp'] ?: 'No HP tidak tersedia') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="detail-description" style="margin: 2rem 0;">
                        <h4 style="font-size: 1rem; margin-bottom: 1rem; color: var(--text-dark);">Deskripsi Laporan</h4>
                        <div style="line-height: 1.7; color: #4b5563; background: #f9fafb; padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
                        </div>
                    </div>

                    <!-- Bukti Lampiran -->
                    <div class="detail-evidence">
                        <h4 style="font-size: 1rem; margin-bottom: 1rem; color: var(--text-dark);">Bukti Lampiran</h4>
                        <?php if (!empty($data['bukti'])) { ?>
                            <div class="evidence-wrapper" onclick="openModal('<?= htmlspecialchars($data['bukti']) ?>')">
                                <img src="../../uploads/bukti_pengaduan/<?= htmlspecialchars($data['bukti']) ?>" alt="Bukti Pengaduan" class="evidence-image">
                                <div class="evidence-overlay">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg>
                                    <span>Klik untuk perbesar</span>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="empty-state" style="padding: 2rem; border: 2px dashed var(--border-color); border-radius: var(--radius-md);">
                                <span class="empty-icon" style="font-size: 2rem; margin-bottom: 0.5rem;">📄</span>
                                <p class="text-muted">Siswa tidak melampirkan file bukti.</p>
                            </div>
                        <?php } ?>
                    </div>

                </div>
            </article>
        </section>

        <!-- KOLOM KANAN: Kontrol Admin Sidebar -->
        <aside class="sidebar-detail">
            <article class="card" style="position: sticky; top: 100px;">
                <div class="card-body">
                    <h3 style="font-size: 1.15rem; color: var(--text-dark); margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                        Tindak Lanjut Admin
                    </h3>

                    <form action="../../process/admin/update_status.php" method="POST" id="updateStatusForm" class="modern-form">
                        
                        <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan'] ?>">

                        <div class="form-group">
                            <label>Ubah Status</label>
                            <div class="input-wrapper">
                                <select name="status" required class="modern-select">
                                    <option <?= $data['status']=="Menunggu Verifikasi" ? "selected" : "" ?>>Menunggu Verifikasi</option>
                                    <option <?= $data['status']=="Diproses" ? "selected" : "" ?>>Diproses</option>
                                    <option <?= $data['status']=="Selesai" ? "selected" : "" ?>>Selesai</option>
                                    <option <?= $data['status']=="Ditolak" ? "selected" : "" ?>>Ditolak</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Catatan / Tanggapan Admin</label>
                            <div class="input-wrapper">
                                <textarea name="catatan_admin" rows="6" placeholder="Tuliskan tanggapan atau alasan penolakan di sini..." style="resize: vertical;"><?= htmlspecialchars($data['catatan_admin']) ?></textarea>
                            </div>
                            <small class="text-muted fs-sm" style="margin-top: 4px;">Catatan ini dapat dilihat oleh pelapor.</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" id="btnSubmitStatus" style="margin-top: 1rem;">
                            <span class="btn-text">Simpan Pembaruan</span>
                            <span class="spinner hidden"></span>
                        </button>
                    </form>

                </div>
            </article>
        </aside>

    </div>
</main>

<!-- Custom Modal untuk Bukti Gambar (Lightbox) -->
<div id="imageModal" class="custom-modal">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <img id="modalImage" src="" alt="Bukti Fullscreen">
    </div>
</div>

<script>
    // 1. Loading State Form
    document.addEventListener('DOMContentLoaded', () => {
        const updateForm = document.getElementById('updateStatusForm');
        const btnSubmit = document.getElementById('btnSubmitStatus');

        updateForm.addEventListener('submit', () => {
            btnSubmit.classList.add('loading');
            btnSubmit.querySelector('.btn-text').textContent = 'Memperbarui...';
            btnSubmit.querySelector('.spinner').classList.remove('hidden');
        });
    });

    // 2. Custom Lightbox Modal Logic
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');

    function openModal(imgName) {
        modalImg.src = '../../uploads/bukti_pengaduan/' + imgName;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden'; // cegah scroll background
    }

    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
        setTimeout(() => { modalImg.src = ''; }, 300); // clear src setelah animasi selesai
    }

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape" && modal.classList.contains('active')) {
            closeModal();
        }
    });
</script>

<?php include "../../components/footer.php"; ?>