<?php
session_start();
require_once "../../config/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = mysqli_query($conn, "
    SELECT * FROM pengaduan 
    WHERE id_pengaduan='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<?php include "../../components/header.php"; ?>
<?php include "../../components/navbar.php"; ?>

<main class="container">

    <!-- HEADER HALAMAN -->
    <header class="page-header">
        <h2 class="page-title">Detail Pengaduan</h2>
    </header>

    <?php if ($data) { ?>

    <!-- DETAIL PENGADUAN -->
    <section class="detail-section">

        <article class="card detail-card">

            <div class="card-body">

                <p>
                    <strong>Tanggal:</strong><br>
                    <?= htmlspecialchars($data['tanggal_pengaduan']) ?>
                </p>

                <p>
                    <strong>Judul:</strong><br>
                    <?= htmlspecialchars($data['judul_pengaduan']) ?>
                </p>

                <p>
                    <strong>Kategori:</strong><br>
                    <?= htmlspecialchars($data['kategori']) ?>
                </p>

                <p>
                    <strong>Status:</strong><br>
                    <?= htmlspecialchars($data['status']) ?>
                </p>

                <p>
                    <strong>Deskripsi:</strong><br>
                    <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
                </p>

                <p>
                    <strong>Catatan Admin:</strong><br>
                    <?= nl2br(htmlspecialchars($data['catatan_admin'])) ?>
                </p>

                <div class="bukti-section">

                    <p><strong>Bukti:</strong></p>

                    <?php if (!empty($data['bukti'])) { ?>

                        <img
                            src="../../uploads/bukti_pengaduan/<?= htmlspecialchars($data['bukti']) ?>"
                            alt="Bukti Pengaduan"
                            style="max-width:100%; height:auto;"
                        >

                    <?php } else { ?>
                        <p>Tidak ada bukti</p>
                    <?php } ?>

                </div>

            </div>

        </article>

    </section>

    <?php } else { ?>

        <p>Data pengaduan tidak ditemukan.</p>

    <?php } ?>

</main>

<?php include "../../components/footer.php"; ?>