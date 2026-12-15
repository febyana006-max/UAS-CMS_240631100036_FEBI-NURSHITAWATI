

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Informasi Kegiatan Mahasiswa - SIMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/sima.css?v=6') ?>" rel="stylesheet">

    <style>
        body {
            background-color: #F8F6FC;
        }

        .kegiatan-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            transition: 0.3s;
        }

        .kegiatan-card:hover {
            transform: translateY(-5px);
        }

        .foto-kegiatan {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .judul-kegiatan {
            color: #7865A8;
            font-weight: bold;
        }

        .info-kegiatan {
            color: #555;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .status-kegiatan {
            background-color: #EAE3F5;
            color: #7865A8;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow"
     style="background-color: #7865A8;">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="<?= site_url('pengunjung') ?>">
            SIMA - Informasi Kegiatan Mahasiswa
        </a>

        <a href="<?= site_url('auth/login') ?>"
           class="btn btn-light btn-sm">
            Login Admin
        </a>

    </div>
</nav>

<div class="container py-5">

    <!-- SAMBUTAN -->
    <div class="p-4 mb-5 rounded shadow-sm"
         style="background-color: #EAE3F5;">

        <h2 class="fw-bold" style="color: #7865A8;">
            Selamat Datang di SIMA!
        </h2>

        <p class="mb-0">
            Temukan informasi kegiatan mahasiswa,
            jadwal, lokasi, dan deskripsi kegiatan.
        </p>

    </div>

    <h4 class="fw-bold mb-4" style="color: #7865A8;">
        Daftar Kegiatan Mahasiswa
    </h4>

    <div class="row g-4">

        <?php if (!empty($kegiatan)): ?>

            <?php foreach ($kegiatan as $k): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card kegiatan-card">

                        <!-- FOTO KEGIATAN -->
                        <?php if (!empty($k->foto) &&
                            file_exists(FCPATH . 'assets/uploads/kegiatan/' . $k->foto)): ?>

                            <img
                                src="<?= base_url('assets/uploads/kegiatan/' . $k->foto) ?>"
                                class="foto-kegiatan"
                                alt="Foto <?= html_escape($k->nama_kegiatan) ?>">

                        <?php else: ?>

                            <div class="foto-kegiatan d-flex align-items-center justify-content-center"
                                 style="background-color: #EAE3F5; color: #7865A8;">
                                <span>Foto belum tersedia</span>
                            </div>

                        <?php endif; ?>

                        <!-- INFORMASI KEGIATAN -->
                        <div class="card-body p-4">

                            <h5 class="judul-kegiatan mb-3">
                                <?= html_escape($k->nama_kegiatan) ?>
                            </h5>

                            <p class="info-kegiatan">
                                📅 Tanggal: <?= html_escape($k->tanggal) ?>
                            </p>

                            <p class="info-kegiatan">
                                📍 Lokasi: <?= html_escape($k->lokasi) ?>
                            </p>

                            <p class="info-kegiatan">
                                📝 <?= nl2br(html_escape($k->deskripsi)) ?>
                            </p>

                            <span class="status-kegiatan">
                                <?= html_escape($k->status) ?>
                            </span>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada kegiatan mahasiswa.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

<footer class="text-center text-muted py-4">
    © 2026 SIMA - Sistem Informasi Kegiatan Mahasiswa
</footer>

</body>
</html>
