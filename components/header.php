<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($page_title) ? $page_title . " - SPS" : "Sistem Pengaduan Siswa"; ?>
    </title>
    <!-- CSS Global -->
    <link rel="stylesheet" href="/sistem-pengaduan-siswa/assets/css/style.css">
</head>
<body>
    <!-- Komponen Global Toast Notification -->
    <div id="customToast" class="toast-notification"></div>

    <!-- Wrapper utama aplikasi -->
    <div class="app-wrapper">