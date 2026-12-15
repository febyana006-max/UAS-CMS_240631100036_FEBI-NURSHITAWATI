<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard SIMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="<?= base_url('assets/css/sima.css?v=3') ?>" rel="stylesheet">
</head>

<body>

<!-- SIDEBAR -->
<div class="sima-sidebar">

    <div class="sima-brand">
        SI<span>MA</span>
    </div>

    <div class="sima-menu-title">MENU UTAMA</div>

    <a href="<?= site_url('home') ?>" class="active">
        🏠 &nbsp; Dashboard
    </a>

    <a href="<?= site_url('kegiatan') ?>">
        📅 &nbsp; Data Kegiatan
    </a>

    <div class="sima-menu-title">INFORMASI</div>

    <a href="<?= site_url('home') ?>">
        ℹ️ &nbsp; Tentang Aplikasi
    </a>

</div>

<!-- MAIN CONTENT -->
<div class="sima-main">

    <div class="sima-topbar d-flex justify-content-between align-items-center">

    <h5 class="fw-bold mb-0">Dashboard</h5>

    <div class="d-flex align-items-center gap-3">

        <span>Selamat Datang di SIMA 💜</span>

       <a href="<?= site_url('pengunjung') ?>"
   class="btn btn-sm"
   style="background-color: #EAE3F5; color: #7865A8;">
    Lihat Pengunjung
        </a>

        <a href="<?= site_url('auth/logout') ?>"
        class="btn btn-sm"
        style="background-color: #7865A8; color: white;">
            Logout
        </a>
    </div>

</div>
    <!-- WELCOME -->
    <div class="sima-welcome">

        <h2>Selamat Datang!</h2>

        <p class="mb-0">
            Sistem Informasi Kegiatan Mahasiswa.
            Kelola informasi kegiatan mahasiswa dengan mudah,
            praktis, dan terorganisir.
        </p>

    </div>

    <!-- STATISTIK -->
    <div class="row g-4">

        <div class="col-md-6">

            <div class="sima-stat">

                <p class="mb-2">📅 Total Kegiatan</p>

                <h2><?= $total_kegiatan ?> Kegiatan</h2>

                <p class="mb-3">
                    Jumlah seluruh kegiatan yang terdaftar.
                </p>

                <a href="<?= site_url('kegiatan') ?>" class="sima-button">
                    Lihat Data Kegiatan
                </a>

            </div>

        </div>

        <div class="col-md-6">

            <div class="sima-stat">

                <p class="mb-2">💜 Sistem Informasi</p>

                <h2>SIMA</h2>

                <p class="mb-0">
                    Sistem Informasi Kegiatan Mahasiswa
                    berbasis website.
                </p>

            </div>

        </div>

    </div>

    <div class="sima-footer">
        © 2026 SIMA - Sistem Informasi Kegiatan Mahasiswa
    </div>

</div>

</body>
</html>
